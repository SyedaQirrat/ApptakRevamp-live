<?php

namespace App\Http\Controllers\Seller;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStockAdjustment;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\SmsTemplate;
use App\Models\User;
use App\Models\Vendor\VendorBid;
use App\Services\OrderService;
use App\Utility\NotificationUtility;
use App\Utility\SmsUtility;
use Illuminate\Http\Request;
use Auth;
use DB;
use Exception;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource to seller.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $payment_status = null;
        $delivery_status = null;
        $sort_search = null;
        $orders = DB::table('orders')
            ->orderBy('id', 'desc')
            ->where('seller_id', Auth::user()->id)
            ->select('orders.id')
            ->distinct();

        if ($request->payment_status != null) {
            $orders = $orders->where('payment_status', $request->payment_status);
            $payment_status = $request->payment_status;
        }
        if ($request->delivery_status != null) {
            $orders = $orders->where('delivery_status', $request->delivery_status);
            $delivery_status = $request->delivery_status;
        }
        if ($request->has('search')) {
            $sort_search = $request->search;
            $orders = $orders->where('code', 'like', '%' . $sort_search . '%');
        }

        $orders = $orders->paginate(15);

        foreach ($orders as $key => $value) {
            $order = Order::find($value->id);
            $order->viewed = 1;
            $order->save();
        }

        return view('seller.orders.index', compact('orders', 'payment_status', 'delivery_status', 'sort_search'));
    }

    public function show($id)
    {
        $order = Order::findOrFail(decrypt($id));
        $order_shipping_address = json_decode($order->shipping_address);
        $delivery_boys = [];
        if(isset($order_shipping_address->city)){
            $delivery_boys = User::where('city', $order_shipping_address->city)
                ->where('user_type', 'delivery_boy')
                ->get();
        }

        $order->viewed = 1;
        $order->save();
        return view('seller.orders.show', compact('order', 'delivery_boys'));
    }

    // Update Delivery Status
    public function update_delivery_status(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->delivery_viewed = '0';
        $order->delivery_status = $request->status;
        $order->save();

        if ($request->status == 'cancelled' && $order->payment_type == 'wallet') {
            $user = User::where('id', $order->user_id)->first();
            $user->balance += $order->grand_total;
            $user->save();
        }

        
        foreach ($order->orderDetails->where('seller_id', Auth::user()->id) as $key => $orderDetail) {
            $orderDetail->delivery_status = $request->status;
            $orderDetail->save();
        }

        if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'delivery_status_change')->first()->status == 1) {
            try {
                SmsUtility::delivery_status_change(json_decode($order->shipping_address)->phone, $order);
            } catch (\Exception $e) {

            }
        }

        //sends Notifications to user
        NotificationUtility::sendNotification($order, $request->status);
        if (get_setting('google_firebase') == 1 && $order->user->device_token != null) {
            $request->device_token = $order->user->device_token;
            $request->title = "Order updated !";
            $status = str_replace("_", "", $order->delivery_status);
            $request->text = " Your order {$order->code} has been {$status}";

            $request->type = "order";
            $request->id = $order->id;
            $request->user_id = $order->user->id;

            NotificationUtility::sendFirebaseNotification($request);
        }


        if (addon_is_activated('delivery_boy')) {
            if (Auth::user()->user_type == 'delivery_boy') {
                $deliveryBoyController = new DeliveryBoyController;
                $deliveryBoyController->store_delivery_history($order);
            }
        }

        return 1;
    }

    // Update Payment Status
    public function update_payment_status(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->payment_status_viewed = '0';
        $order->save();

        foreach ($order->orderDetails->where('seller_id', Auth::user()->id) as $key => $orderDetail) {
            $orderDetail->payment_status = $request->status;
            $orderDetail->save();
        }
        
        $status = 'paid';
        foreach ($order->orderDetails as $key => $orderDetail) {
            if ($orderDetail->payment_status != 'paid') {
                $status = 'unpaid';
            }
        }
        $order->payment_status = $status;
        $order->save();


        if ($order->payment_status == 'paid' && $order->commission_calculated == 0) {
            calculateCommissionAffilationClubPoint($order);
        }

        //sends Notifications to user
        NotificationUtility::sendNotification($order, $request->status);
        if (get_setting('google_firebase') == 1 && $order->user->device_token != null) {
            $request->device_token = $order->user->device_token;
            $request->title = "Order updated !";
            $status = str_replace("_", "", $order->payment_status);
            $request->text = " Your order {$order->code} has been {$status}";

            $request->type = "order";
            $request->id = $order->id;
            $request->user_id = $order->user->id;

            NotificationUtility::sendFirebaseNotification($request);
        }


        if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'payment_status_change')->first()->status == 1) {
            try {
                SmsUtility::payment_status_change(json_decode($order->shipping_address)->phone, $order);
            } catch (\Exception $e) {

            }
        }
        return 1;
    }

    public function updateOrderStatus(Request $request):\Illuminate\Http\JsonResponse
    {
        if(!is_null($request->order_id) && !is_null($request->status)){
            $orderDetail = OrderDetail::where(['id' => $request->order_id, 'seller_id' => Auth::id()])->first();
            $res         = 0;
            if($orderDetail){
                try {
                    DB::transaction(function () use ($request, $orderDetail, &$res) {
                        $res = OrderService::updateStatus($orderDetail, $request);
                        return $res;
                    });
                    return response()->json(['status' => 1, 'message' => 'Status updated!', 'count' => $res, 'url' => url('seller/orders')]);
                }catch (\Exception $e){
                    return response()->json(['status' => 0, 'message' => $e->getMessage()]);
                }
            }
            return response()->json(['status' => 0, 'message' => 'Order not found!']);
        }
        return response()->json(['status' => 0, 'message' => 'Some error found!']);
    }

    public function fulfillOrderProduct(Request $request)
    {
        ini_set('memory_limit', '-1');
        $request->validate([
            'product_id' => 'required',
            'order_id' => 'required',
        ]);

        try{
            DB::beginTransaction();
            
            $product = Product::find($request->product_id);

            $order_detail = OrderDetail::query();
            $product_variation = $request->variation;
            if($product_variation != null){
                $order_detail->where('variation', $product_variation);
            }
            $order_detail->where('order_id', $request->order_id);
            $order_detail->where('seller_id', auth()->id());
            $order_detail->where('product_id', $product->id);
            $order_detail = $order_detail->first();

            // just trying to generate a unique ID
            $uid = uniqid().$request->product_id.$request->order_id.$order_detail->id;

            if($order_detail){
                $order_detail->stock_adjustment_uid = $uid;
                $order_detail->save();
            }

            $qty_ordered = $order_detail->quantity ?? 0;
            $seller_qty = (int)@$request->qty['seller'];
            
            $fulfilled_qty = 0;
            if($seller_qty > 0){
                $fulfilled_qty = $seller_qty;
                $product_stock = $product->stocks->where('variant', $product_variation)->first();
                $product_stock->qty = $product_stock->qty - $seller_qty;
                $product_stock->save();
                OrderStockAdjustment::create([
                    'product_id' => $product->id,
                    'variation' => $product_variation,
                    'order_id' => $request->order_id,
                    'seller_id' => $product->user_id,
                    'stock_out' => $seller_qty,
                    'uid' => $uid,
                ]);
            }

            foreach($request->qty['vendor_bids'] as $bid_id => $qty){
                $vendorBid = VendorBid::find($bid_id);
                if($vendorBid){
                    if($qty > 0){
                        $fulfilled_qty += $qty;
                        $vendorBid->sold_quantity = (int)$vendorBid->sold_quantity + (int)$qty;
                        $vendorBid->save();
                        OrderStockAdjustment::create([
                            'product_id' => $product->id,
                            'variation' => $product_variation,
                            'order_id' => $request->order_id,
                            'seller_id' => $product->user_id,
                            'vendor_bid_id' => $vendorBid->id,
                            'vendor_id' => $vendorBid->vendor_id,
                            'stock_out' => (int)$qty,
                            'uid' => $uid,
                        ]);
                    }
                }
            }

            if($order_detail){
                $order_detail->fulfilled_qty = $fulfilled_qty;
                // completely fulfilled
                if($qty_ordered == $fulfilled_qty){
                    $order_detail->is_fulfilled = true;
                }

                $order_detail->save();
            }

            DB::commit();

            return response()->json([
                'status' => true,
            ]);

        }catch(Exception $e){
            info(print_r($e,1));

            DB::rollBack();

            return response()->json([
                'status' => false,
            ]);
        }
    }

    public function undoFulfillOrderProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'order_id' => 'required',
            'uid' => 'required',
        ]);

        try{
            DB::beginTransaction();
            
            $product = Product::find($request->product_id);

            $order_detail = OrderDetail::query();
            $product_variation = $request->variation;
            if($product_variation != null){
                $order_detail->where('variation', $product_variation);
            }
            $order_detail->where('order_id', $request->order_id);
            $order_detail->where('seller_id', auth()->id());
            $order_detail->where('product_id', $product->id);
            $order_detail = $order_detail->first();

            $seller_qty = (int)@$request->qty['seller'];
            $fulfillments = get_stock_adjustments_by_orderdetail($order_detail, $request->uid);
            foreach ($fulfillments as $fulfillment) {
                // vendor stock
                if($fulfillment->vendor_id){
                    $vendor_bid = VendorBid::find($fulfillment->vendor_bid_id);
                    if($vendor_bid){
                        $vendor_bid->sold_quantity = (int)$vendor_bid->sold_quantity - (int)$fulfillment->stock_out;
                        $vendor_bid->save();
                        OrderStockAdjustment::create([
                            'product_id' => $product->id,
                            'variation' => $order_detail->variation,
                            'order_id' => $request->order_id,
                            'seller_id' => $product->user_id,
                            'vendor_bid_id' => $vendor_bid->id,
                            'vendor_id' => $vendor_bid->vendor_id,
                            'stock_in' => (int)$fulfillment->stock_out,
                        ]);
                    }
                }
                // seller stock
                else{
                    $product_stock = $product->stocks->where('variant', $product_variation)->first();
                    $product_stock->qty = $product_stock->qty + (int)$fulfillment->stock_out;
                    $product_stock->save();
                    OrderStockAdjustment::create([
                        'product_id' => $product->id,
                        'variation' => $order_detail->variation,
                        'order_id' => $request->order_id,
                        'seller_id' => $product->user_id,
                        'stock_in' => (int)$fulfillment->stock_out,
                    ]);
                }
            }

            if($order_detail){
                $order_detail->is_fulfilled = false;
                $order_detail->save();
            }

            DB::commit();

            return response()->json([
                'status' => true,
            ]);

        }catch(Exception $e){
            info(print_r($e,1));
            DB::rollBack();

            return response()->json([
                'status' => false,
            ]);
        }
    }

    public function removeproduct(Request $request){
           $orderdetails = OrderDetail::where('order_id' , $request->orderid)->where('product_id', $request->productID)->first();
           if($orderdetails){
            $orderdetails->cancel_reason = $request->selectedValue;
            $orderdetails->cancel_option = $request->inputValue;
            $orderdetails->save();
           $order = Order::where('id', $request->orderid)->first();
           $order->grand_total = $order->grand_total - (($orderdetails->price * $orderdetails->quantity) + $orderdetails->delivery_charges);
           $order->save();
           $orderdetails->delete();
           return true;
           }
    }

}
