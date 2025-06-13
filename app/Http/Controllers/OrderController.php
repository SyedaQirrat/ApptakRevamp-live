<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AffiliateController;
use App\Services\OrderService;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Address;
use App\Models\Product;
use App\Models\Division;
use App\Models\ProductStock;
use App\Models\OrderDetail;
use App\Models\CouponUsage;
use App\Models\Coupon;
use App\Models\User;
use App\Models\CombinedOrder;
use App\Models\SmsTemplate;
use Auth;
use Illuminate\Support\Facades\DB;
use Mail;
use App\Mail\InvoiceEmailManager;
use App\Models\City;
use App\Models\Country;
use App\Models\DepoModel;
use App\Models\State;
use App\Utility\NotificationUtility;
use CoreComponentRepository;
use App\Utility\SmsUtility;
use Illuminate\Support\Facades\Route;

class OrderController extends Controller
{

    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_all_orders|view_inhouse_orders|view_pharmacy_orders|view_seller_orders|view_pickup_point_orders'])->only('all_orders');
        $this->middleware(['permission:view_order_details'])->only('show');
        $this->middleware(['permission:delete_order'])->only('destroy');
    }

    // All Orders
    public function all_orders(Request $request)
    {
       // // CoreComponentRepository::instantiateShopRepository();

        $date            = $request->date;
        $sort_search     = null;
        $delivery_status = null;
        $payment_status  = '';

        $orders = Order::orderBy('id', 'desc');
        $admin_user_id = User::where('user_type', 'admin')->first()->id;
        if (
            Route::currentRouteName() == 'inhouse_orders.index' &&
            Auth::user()->can('view_inhouse_orders')
        ) {
            $orders = $orders->where('orders.seller_id', '=', $admin_user_id);
        } else if (
            Route::currentRouteName() == 'seller_orders.index' &&
            Auth::user()->can('view_seller_orders')
        ) {
            $orders = $orders->where('orders.seller_id', '!=', $admin_user_id);
        } else if (
            Route::currentRouteName() == 'pick_up_point.index' &&
            Auth::user()->can('view_pickup_point_orders')
        ) {
            $orders->where('shipping_type', 'pickup_point')->orderBy('code', 'desc');
            if (
                Auth::user()->user_type == 'staff' &&
                Auth::user()->staff->pick_up_point != null
            ) {
                $orders->where('shipping_type', 'pickup_point')
                    ->where('pickup_point_id', Auth::user()->staff->pick_up_point->id);
            }
        } else if (
            Route::currentRouteName() == 'all_orders.index' &&
            Auth::user()->can('view_all_orders')
        ) {
        }else if (
            Route::currentRouteName() == 'pharmacy.index' &&
            Auth::user()->can('view_pharmacy_orders')
        ) {
        } else {
            abort(403);
        }

        if ($request->search) {
            $sort_search = $request->search;
            $orders = $orders->where('code', 'like', '%' . $sort_search . '%');
        }
        if ($request->payment_status != null) {
            $orders = $orders->where('payment_status', $request->payment_status);
            $payment_status = $request->payment_status;
        }
        if ($request->delivery_status != null) {
            $orders = $orders->where('delivery_status', $request->delivery_status);
            $delivery_status = $request->delivery_status;
        }
        if ($date != null) {
            $orders = $orders->where('created_at', '>=', date('Y-m-d', strtotime(explode(" to ", $date)[0])) . '  00:00:00')
                ->where('created_at', '<=', date('Y-m-d', strtotime(explode(" to ", $date)[1])) . '  23:59:59');
        }
        if( Route::currentRouteName() == 'pharmacy.index'){
            $orders = $orders->where('type', '0');
        }
        $orders = $orders->paginate(15);
        return view('backend.sales.index', compact('orders', 'sort_search', 'payment_status', 'delivery_status', 'date'));
    }

    //Master Orders 
    public function master_orders(Request $request)
    {
        // CoreComponentRepository::instantiateShopRepository();

        $date            = $request->date;
        $sort_search     = null;
        $delivery_status = null;
        $payment_status  = '';

        $orders = CombinedOrder::with('orders')->orderBy('id', 'desc');
 

        if ($request->search) {
            $sort_search = $request->search;
            $orders = $orders->where(function($query) use ($sort_search) {
                $query->where('id', $sort_search)
                      ->orWhere('id', 'like', '000%' . $sort_search);
            });
        }
        
        
        $orders = $orders->paginate(15);
        return view('backend.sales.master_index', compact('orders', 'sort_search', 'payment_status', 'delivery_status', 'date'));
    }

    public function show($id)
    {
        $order = Order::findOrFail(decrypt($id));        
        if(count($order->orderDetails) < 1){
            flash(translate('No product found in this order'))->error();
            return redirect()->back();
        }
        $order_shipping_address = json_decode($order->shipping_address);
        $delivery_boys = User::where('city', $order_shipping_address->city)
            ->where('user_type', 'delivery_boy')
            ->get();

        $order->viewed = 1;
        $order->save();
        return view('backend.sales.show', compact('order', 'delivery_boys'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            $orderService = new \App\Services\OrderService;

            $user = auth()->user();

            if (!$orderService->checkMinimumOrderAmount($user)) {
                // If the minimum order amount constraint is not met, handle accordingly.
                flash(translate('Your cart is empty'))->warning();
                return redirect()->route('home');
            }

            $cartItems = $orderService->getUserCartItems($user);

            if ($cartItems->isEmpty()) {
                // Handle the situation when the cart is empty.
                flash(translate('Your cart is empty'))->warning();
                return redirect()->route('home');
            }

            // if(!$orderService->checkBrandCappingConstraint($user)){            
            //     return redirect()->back();
            // }

            $shippingAddress = $orderService->prepareShippingAddress($cartItems, $user);
            $combined_order = $orderService->createCombinedOrder($user, $shippingAddress);
            $seller_products = $orderService->groupProductsBySeller($cartItems);

            foreach ($seller_products as $owner_id => $seller_product) {
                $seller_productsnew = $orderService->groupProductsByType($seller_product, $owner_id);
                foreach($seller_productsnew as $seller_productnew){
                    $result = $orderService->createIndividualOrder($request, $combined_order, $seller_productnew, false, $user, $owner_id);
                    if($result['status'] == false){
                        flash($result['message'])->warning();
                        return redirect()->route('cart')->send();
                    }
                }
            }

            self::post_order_on_mnp($combined_order,$cartItems,$shippingAddress,$request);

            Cart::where('user_id', $user->id)->delete();

            $request->session()->put('combined_order_id', $combined_order->id);
        }
        catch(\Exception $e){
            flash(translate('Something went wrong. Please try again later. '.$e->getMessage()))->error();
            return redirect()->back();
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store_old(Request $request)
    {
        $carts = Cart::where('user_id', Auth::user()->id)->get();
        if ($carts->isEmpty()) {
            flash(translate('Your cart is empty'))->warning();
            return redirect()->route('home');
        }
        $address         = Address::where('id', $carts[0]['address_id'])->first();
        $shippingAddress = [];
        if ($address != null) {
            $shippingAddress['name']        = Auth::user()->name;
            $shippingAddress['email']       = Auth::user()->email;
            $shippingAddress['address']     = $address->address;
            $shippingAddress['country']     = $address->country->name;
            $shippingAddress['state']       = $address->state->name;
            $shippingAddress['city']        = $address->city->name;
            $shippingAddress['postal_code'] = $address->postal_code;
            $shippingAddress['phone']       = $address->phone;
            if ($address->latitude || $address->longitude) {
                $shippingAddress['lat_lang'] = $address->latitude . ',' . $address->longitude;
            }
        }

        $combined_order = new CombinedOrder;
        $combined_order->user_id = Auth::user()->id;
        $combined_order->shipping_address = json_encode($shippingAddress);
        $combined_order->save();

        $seller_products = array();
        foreach ($carts as $cartItem) {
            $product_ids = array();
            if (isset($seller_products[$cartItem->owner_id])) {
                    $product_ids = $seller_products[$cartItem->owner_id];
            }
            array_push($product_ids, $cartItem);
            $seller_products[$cartItem->owner_id] = $product_ids;
        }

        foreach ($seller_products as $owner_id => $seller_product) {
            $order = new Order;
            $order->combined_order_id = $combined_order->id;
            $order->user_id = Auth::user()->id;
            $order->shipping_address = $combined_order->shipping_address;
            $order->additional_info = $request->additional_info;
            $order->payment_type = $request->payment_option;
            $order->delivery_viewed = '0';
            $order->payment_status_viewed = '0';
            $order->code = date('Ymd-His') . rand(10, 99);
            $order->date = strtotime('now');
            $order->save();

            $subtotal = 0;
            $tax = 0;
            $shipping = 0;
            $coupon_discount = 0;

            //Order Details Storing
            foreach ($seller_product as $cartItem) {
                $product          = Product::find($cartItem['product_id']);
                $subtotal        += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
                $tax             +=  cart_product_tax($cartItem, $product, false) * $cartItem['quantity'];
                $coupon_discount += $cartItem['discount'];
                $product_variation = $cartItem['variation'];
                $product_stock = $product->stocks->where('variant', $product_variation)->first();
                if ($product->digital != 1 && $cartItem['quantity'] > ($product_stock->qty + get_vendor_quantity($product))) {
                    flash(translate('The requested quantity is not available for ') . $product->getTranslation('name'))->warning();
                    $order->delete();
                    return redirect()->route('cart')->send();
                }
                $order_detail = new OrderDetail;
                $order_detail->order_id              = $order->id;
                $order_detail->seller_id             = $owner_id;
                $order_detail->product_id            = $product->id;
                $order_detail->variation             = $product_variation;
                $order_detail->price                 = cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
                $order_detail->tax                   = cart_product_tax($cartItem, $product, false) * $cartItem['quantity'];
                $order_detail->shipping_type         = $cartItem['shipping_type'];
                $order_detail->product_referral_code = $cartItem['product_referral_code'];
                $order_detail->shipping_cost         = $cartItem['shipping_cost'];
                $order_detail->file_id               = $cartItem['file_id'];

                $shipping += $order_detail->shipping_cost;
                //End of storing shipping cost
                $order_detail->quantity = $cartItem['quantity'];
                if (addon_is_activated('club_point')) {
                    $order_detail->earn_point = $product->earn_point;
                }
                if(!is_null($cartItem['file_id'])){
                    $order->type              = 'prescription';
                    $order_detail->status     = 'pending';
                }
                $order_detail->save();
                $product->num_of_sale += $cartItem['quantity'];
                $product->save();

                $order->seller_id = $owner_id;
                //======== Added By Kiron ==========
                $order->shipping_type = $cartItem['shipping_type'];
                if ($cartItem['shipping_type'] == 'pickup_point') {
                    $order->pickup_point_id = $cartItem['pickup_point'];
                }
                if ($cartItem['shipping_type'] == 'carrier') {
                    $order->carrier_id = $cartItem['carrier_id'];
                }

                if ($product->added_by == 'seller' && $product->user->seller != null) {
                    $seller = $product->user->seller;
                    $seller->num_of_sale += $cartItem['quantity'];
                    $seller->save();
                }

                if (addon_is_activated('affiliate_system')) {
                    if ($order_detail->product_referral_code) {
                        $referred_by_user = User::where('referral_code', $order_detail->product_referral_code)->first();

                        $affiliateController = new AffiliateController;
                        $affiliateController->processAffiliateStats($referred_by_user->id, 0, $order_detail->quantity, 0, 0);
                    }
                }
            }

            $order->grand_total = $subtotal + $tax + $shipping;

            if ($seller_product[0]->coupon_code != null) {
                $order->coupon_discount = $coupon_discount;
                $order->grand_total -= $coupon_discount;

                $coupon_usage = new CouponUsage;
                $coupon_usage->user_id = Auth::user()->id;
                $coupon_usage->coupon_id = Coupon::where('code', $seller_product[0]->coupon_code)->first()->id;
                $coupon_usage->save();
            }

            $combined_order->grand_total += $order->grand_total;

            $order->save();
        }

        $combined_order->save();

        $request->session()->put('combined_order_id', $combined_order->id);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    // public function edit($id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if($order != null){
            if($request->update_type == 'add-item'){
                $subtotal = 0;
                $tax = 0;
                $shipping = 0;
                $coupon_discount = 0;
                $order_details = $order->orderDetails;
                $product = Product::find($request->product_id);
                $product_info = ['variation' => $request->variant, 'shipping_type' => 'home_delivery'];
                $newItem = true;
                if(count($order_details) == 0){
                    $newItem = true;   
                }
                else{
                    foreach($order_details as $key => $order_detail){
                        if($order_detail->product_id == $request->product_id){
                            if($order_detail->variation == $request->variant){
                                $product_stock = ProductStock::where('product_id', $request->product_id)->where('variant', $request->variant)->first();
                                if ($product->digital != 1 && 1 > ($product_stock->qty + get_vendor_quantity($product))) {
                                    return ['status' => false, 'message' => translate('The requested quantity is not available for ') . $product->getTranslation('name')];
                                }
                                else{
                                    if($product->digital != 1){
                                        $product_stock->qty -= 1;
                                        $product_stock->save();
                                    }
                                }
                                $order_detail->quantity += 1;        
                                $order_detail->price = cart_product_price($product_info, $product, false, false) * $order_detail->quantity;
                                $order_detail->tax = cart_product_tax($product_info, $product, false) * $order_detail->quantity;                      
                                $order_detail->save();
                                $product->num_of_sale += 1;
                                $product->save();
                                $newItem = false;
                                break;
                            }
                        }
                    }
                    if($newItem){                        
                        $order_detail                        = new OrderDetail;
                        $order_detail->order_id              = $order->id;
                        $order_detail->seller_id             = $product->user_id;
                        $order_detail->product_id            = $product->id;
                        $order_detail->variation             = $request->variant;
                        $order_detail->quantity              = $request->quantity;
                        $order_detail->price                 = cart_product_price($product_info, $product, false, false) * $request->quantity;
                        $order_detail->tax                   = cart_product_tax($product_info, $product, false) * $request->quantity;
                        $order_detail->shipping_type         = $product_info['shipping_type'];
                        $order_detail->product_referral_code = null;
                        $order_detail->shipping_cost         = getShippingCost($order->orderDetails,0);
                        $order_detail->file_id               = null;
                        $order_detail->save();
                        
                        $product->num_of_sale += $request->quantity;
                        $product->save();
                    }
                }

                $order->refresh();
                \Log::info('Order Detail Count after Addition : '.count($order->orderDetails));

                foreach($order->orderDetails as $key => $order_detail){
                    $subtotal += $order_detail->price;
                    $tax += $order_detail->tax;

                    $order_detail->shipping_cost = getShippingCost($order->orderDetails, $key);
                    $order_detail->save();

                    $shipping += $order_detail->shipping_cost;
                }

                $orderService = new \App\Services\OrderService;
                $bankcharges = $orderService->getbankcharges($request, $subtotal);
                $order->grand_total = $subtotal + $tax + $shipping + $bankcharges;
                $order->bank_charges = $bankcharges;
                $order->save();

                $combined_total = 0;
                $combined_bank_charges = 0;

                $combinedOrder = $order->combined_order;
                if($combinedOrder != null){
                    foreach($combinedOrder->orders as $cmborder){
                        $combined_total += $cmborder->grand_total;                 
                        $combined_bank_charges += $cmborder->bank_charges;                 
                    }
                
                    $combinedOrder->grand_total = $combined_total;
                    $combinedOrder->bank_charges = $combined_bank_charges;
                    $combinedOrder->save();
                }
                
                return ['status' => true];
            }
            else if($request->update_type == 'update-qty'){
                $subtotal = 0;
                $tax = 0;
                $shipping = 0;
                $coupon_discount = 0;
                $order_details = $order->orderDetails;
                $product = Product::find($request->product_id);
                $product_info = ['variation' => $request->variant, 'shipping_type' => 'home_delivery'];
                foreach($order_details as $key => $order_detail){
                    if($order_detail->product_id == $request->product_id){
                        if($order_detail->variation == $request->variant){
                            $product_stock = ProductStock::where('product_id', $request->product_id)->where('variant', $request->variant)->first();
                            if ($product->digital != 1 && 1 > ($product_stock->qty + get_vendor_quantity($product))) {
                                return ['status' => false, 'message' => translate('The requested quantity is not available for ') . $product->getTranslation('name')];
                            }
                            else{
                                if($product->digital != 1){
                                    if($request->quantity_type == 'plus'){
                                        $product_stock->qty -= 1;
                                    }
                                    else if($request->quantity_type == 'minus'){
                                        $product_stock->qty += 1;
                                    }
                                    $product_stock->save();
                                }
                            }
                            if($request->quantity_type == 'plus'){
                                $order_detail->quantity += 1;        
                                $product->num_of_sale += 1;
                            }
                            else if($request->quantity_type == 'minus'){
                                $order_detail->quantity -= 1;        
                                $product->num_of_sale -= 1;
                            }
                            $order_detail->price = cart_product_price($product_info, $product, false, false) * $order_detail->quantity;
                            $order_detail->tax = cart_product_tax($product_info, $product, false) * $order_detail->quantity;
                            $order_detail->save();
                            $product->save();
                            break;
                        }
                    }
                }

                $order->refresh();
                
                foreach($order->orderDetails as $key => $order_detail){
                    $subtotal += $order_detail->price;
                    $tax += $order_detail->tax;

                    $order_detail->shipping_cost = getShippingCost($order->orderDetails, $key);
                    $order_detail->save();

                    $shipping += $order_detail->shipping_cost;
                }

                $orderService = new \App\Services\OrderService;
                $bankcharges = $orderService->getbankcharges($request, $subtotal);
                $order->grand_total = $subtotal + $tax + $shipping + $bankcharges;
                $order->bank_charges = $bankcharges;
                $order->save();

                $combined_total = 0;
                $combined_bank_charges = 0;

                $combinedOrder = $order->combined_order;
                if($combinedOrder != null){
                    foreach($combinedOrder->orders as $cmborder){
                        $combined_total += $cmborder->grand_total;                 
                        $combined_bank_charges += $cmborder->bank_charges;                 
                    }
                
                    $combinedOrder->grand_total = $combined_total;
                    $combinedOrder->bank_charges = $combined_bank_charges;
                    $combinedOrder->save();
                }
                return ['status' => true];
            }
            else if($request->update_type == 'del-item'){
                $subtotal = 0;
                $tax = 0;
                $shipping = 0;
                $coupon_discount = 0;
                $order_details = $order->orderDetails;
                $product = Product::find($request->product_id);
                $product_info = ['variation' => $request->variant, 'shipping_type' => 'home_delivery'];
                if(count($order_details) == 1){
                    return ['status' => false, 'msg' => 'Atleast one product must be included in order'];
                }
                foreach($order_details as $key => $order_detail){
                    if($order_detail->product_id == $request->product_id){
                        if($order_detail->variation == $request->variant){                            
                            $product_stock = ProductStock::where('product_id', $request->product_id)->where('variant', $request->variant)->first();
                            if($product->digital != 1){
                                $product_stock->qty += $order_detail->quantity;
                                $product_stock->save();
                            }
                            $product->num_of_sale -= $order_detail->quantity;
                            $product->save();                            
                            $order_detail->delete();
                            break;
                        }
                    }
                }

                $order->refresh();
                
                foreach($order->orderDetails as $key => $order_detail){
                    $subtotal += $order_detail->price;
                    $tax += $order_detail->tax;

                    $order_detail->shipping_cost = getShippingCost($order->orderDetails, $key);
                    $order_detail->save();

                    $shipping += $order_detail->shipping_cost;
                }

                $orderService = new \App\Services\OrderService;
                $bankcharges = $orderService->getbankcharges($request, $subtotal);
                $order->grand_total = $subtotal + $tax + $shipping + $bankcharges;
                $order->bank_charges = $bankcharges;
                $order->save();

                $combined_total = 0;
                $combined_bank_charges = 0;

                $combinedOrder = $order->combined_order;
                if($combinedOrder != null){
                    foreach($combinedOrder->orders as $cmborder){
                        $combined_total += $cmborder->grand_total;                 
                        $combined_bank_charges += $cmborder->bank_charges;                 
                    }
                
                    $combinedOrder->grand_total = $combined_total;
                    $combinedOrder->bank_charges = $combined_bank_charges;
                    $combinedOrder->save();
                }
                
                return ['status' => true];

            }
            else if($request->update_type ==  'edit-address'){
                $combinedOrder = $order->combined_order;
                if($combinedOrder != null){
                    $shippingAddress['name']        = $request->name;
                    $shippingAddress['email']       = $request->email;
                    $shippingAddress['address']     = $request->address;
                    $shippingAddress['country']     = Country::where('id',$request->country_id)->first()->name;
                    $shippingAddress['state']       = State::where('id',$request->state_id)->first()->name;;
                    $shippingAddress['city']        = City::where('id',$request->city_id)->first()->name;
                    $shippingAddress['postal_code'] = $request->postal_code;
                    $shippingAddress['phone']       = '+'.$request->country_code.$request->phone;
                    $depot =  DepoModel::where('area', $request->depo_id)->first();
                    if($depot){
                        $shippingAddress['depo_id']  = $depot->pickuppoint_id;
                        $shippingAddress['depo']  = $depot->pickuppoint_name_ldesc;
                        $shippingAddress['delivery_center']  = $depot->pickuppoint_name_sdesc;
                    }
                    if ($request->latitude || $request->longitude) {
                        $shippingAddress['lat_lang'] = $request->latitude . ',' . $request->longitude;
                    }
                    $combinedOrder->shipping_address = json_encode($shippingAddress);
                    $combinedOrder->save();
                    $order->shipping_address = $combinedOrder->shipping_address;
                    $order->save();
                    $order->refresh();
                    return ['status' => true];
                }
            }
            else if($request->update_type ==  'edit-add-info'){
                $order->additional_info = $request->additional_info;
                $order->save();
                $order->refresh();
                return ['status' => true];
            }
            else if($request->update_type == 'add-prescription'){
                $file_id = (new AizUploadController)->customUpload($request->doc);
                $order_details = $order->orderDetails;
                foreach($order_details as $key => $order_detail){
                    $order_detail->file_id = $file_id;
                    $order_detail->save();
                    // if($order_detail->product_id == $request->product_id){
                    //     if($order_detail->variation == $request->variant){
                    //         $order_detail->file_id = $file_id;
                    //         $order_detail->save();
                    //         break;
                    //     }
                    // }
                }                
                flash("Prescription Added Succeefully")->success();
                return back();
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        if ($order != null) {
            foreach ($order->orderDetails as $key => $orderDetail) {
                try {

                    $product_stock = ProductStock::where('product_id', $orderDetail->product_id)->where('variant', $orderDetail->variation)->first();
                    if ($product_stock != null) {
                        $product_stock->qty += $orderDetail->quantity;
                        $product_stock->save();
                    }
                } catch (\Exception $e) {
                }

                $orderDetail->delete();
            }
            $order->delete();
            flash(translate('Order has been deleted successfully'))->success();
        } else {
            flash(translate('Something went wrong'))->error();
        }
        return back();
    }

    public function bulk_order_delete(Request $request)
    {
        if ($request->id) {
            foreach ($request->id as $order_id) {
                $this->destroy($order_id);
            }
        }

        return 1;
    }

    public function order_details(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->save();
        return view('seller.order_details_seller', compact('order'));
    }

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

        if (Auth::user()->user_type == 'seller') {
            foreach ($order->orderDetails->where('seller_id', Auth::user()->id) as $key => $orderDetail) {
                $orderDetail->delivery_status = $request->status;
                $orderDetail->save();

                if ($request->status == 'cancelled') {
                    $variant = $orderDetail->variation;
                    if ($orderDetail->variation == null) {
                        $variant = '';
                    }

                    $product_stock = ProductStock::where('product_id', $orderDetail->product_id)
                        ->where('variant', $variant)
                        ->first();

                    if ($product_stock != null) {
                        $product_stock->qty += $orderDetail->quantity;
                        $product_stock->save();
                    }
                }
            }
        } else {
            foreach ($order->orderDetails as $key => $orderDetail) {

                $orderDetail->delivery_status = $request->status;
                $orderDetail->save();

                if ($request->status == 'cancelled') {
                    $variant = $orderDetail->variation;
                    if ($orderDetail->variation == null) {
                        $variant = '';
                    }

                    $product_stock = ProductStock::where('product_id', $orderDetail->product_id)
                        ->where('variant', $variant)
                        ->first();

                    if ($product_stock != null) {
                        $product_stock->qty += $orderDetail->quantity;
                        $product_stock->save();
                    }
                }

                if (addon_is_activated('affiliate_system')) {
                    if (($request->status == 'delivered' || $request->status == 'cancelled') &&
                        $orderDetail->product_referral_code
                    ) {

                        $no_of_delivered = 0;
                        $no_of_canceled = 0;

                        if ($request->status == 'delivered') {
                            $no_of_delivered = $orderDetail->quantity;
                        }
                        if ($request->status == 'cancelled') {
                            $no_of_canceled = $orderDetail->quantity;
                        }

                        $referred_by_user = User::where('referral_code', $orderDetail->product_referral_code)->first();

                        $affiliateController = new AffiliateController;
                        $affiliateController->processAffiliateStats($referred_by_user->id, 0, 0, $no_of_delivered, $no_of_canceled);
                    }
                }
            }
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

    public function update_tracking_code(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->tracking_code = $request->tracking_code;
        $order->save();

        return 1;
    }

    public function update_payment_status(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->payment_status_viewed = '0';
        $order->save();

        if (Auth::user()->user_type == 'seller') {
            foreach ($order->orderDetails->where('seller_id', Auth::user()->id) as $key => $orderDetail) {
                $orderDetail->payment_status = $request->status;
                $orderDetail->save();
            }
        } else {
            foreach ($order->orderDetails as $key => $orderDetail) {
                $orderDetail->payment_status = $request->status;
                $orderDetail->save();
            }
        }

        $status = 'paid';
        foreach ($order->orderDetails as $key => $orderDetail) {
            if ($orderDetail->payment_status != 'paid') {
                $status = 'unpaid';
            }
        }
        $order->payment_status = $status;
        $order->save();


        if (
            $order->payment_status == 'paid' &&
            $order->commission_calculated == 0
        ) {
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

    public function assign_delivery_boy(Request $request)
    {
        if (addon_is_activated('delivery_boy')) {

            $order = Order::findOrFail($request->order_id);
            $order->assign_delivery_boy = $request->delivery_boy;
            $order->delivery_history_date = date("Y-m-d H:i:s");
            $order->save();

            $delivery_history = \App\Models\DeliveryHistory::where('order_id', $order->id)
                ->where('delivery_status', $order->delivery_status)
                ->first();

            if (empty($delivery_history)) {
                $delivery_history = new \App\Models\DeliveryHistory;

                $delivery_history->order_id = $order->id;
                $delivery_history->delivery_status = $order->delivery_status;
                $delivery_history->payment_type = $order->payment_type;
            }
            $delivery_history->delivery_boy_id = $request->delivery_boy;

            $delivery_history->save();

            if (env('MAIL_USERNAME') != null && get_setting('delivery_boy_mail_notification') == '1') {
                $array['view'] = 'emails.invoice';
                $array['subject'] = translate('You are assigned to delivery an order. Order code') . ' - ' . $order->code;
                $array['from'] = env('MAIL_FROM_ADDRESS');
                $array['order'] = $order;

                try {
                    Mail::to($order->delivery_boy->email)->queue(new InvoiceEmailManager($array));
                } catch (\Exception $e) {
                }
            }

            if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'assign_delivery_boy')->first()->status == 1) {
                try {
                    SmsUtility::assign_delivery_boy($order->delivery_boy->phone, $order->code);
                } catch (\Exception $e) {
                }
            }
        }
        return 1;
    }

    public function updateOrderStatus(Request $request):\Illuminate\Http\JsonResponse
    {
        if(!is_null($request->order_id) && !is_null($request->status)){
          $orderDetail = OrderDetail::find($request->order_id);
          $res = 0;
          if($orderDetail){
              try {
                  DB::transaction(function () use ($request, $orderDetail, &$res) {
                      $res = OrderService::updateStatus($orderDetail, $request);
                      return $res;
                  });
                  return response()->json(['status' => 1, 'message' => 'Status updated!', 'count' => $res, 'url' => url('admin/all_orders')]);
              }catch (\Exception $e){
                  return response()->json(['status' => 0, 'message' => $e->getMessage()]);
              }
          }
            return response()->json(['status' => 0, 'message' => 'Order not found!']);
        }
        return response()->json(['status' => 0, 'message' => 'Some error found!']);
    }

    public function post_order_on_mnp($combined_order = null,$cartItems = [],$shipping_address = null,$request = null){
        try{
            \Log::error('Start Posting Order to MNP');
            $jwtToken = get_token_post_mnp();
            \Log::error('MNP Token:'. $jwtToken);
            if($jwtToken != null){
                $address = '';
                $mnp_depo = '';
                
                $addressDetail = Address::where('id', $cartItems->first()->address_id)->first();
                if ($shipping_address != null) {
                    $address = $shipping_address['address'].', '.$shipping_address['city'].', '.$shipping_address['state'].', '.$shipping_address['country'];
                    $mnp_depo = $shipping_address['depo_id'];
                }
                
                $order_products = [];
                
                $sub_total = 0.0;
                $tax = 0.0;
                $shipping = 0.0;
                $net_total = 0.0;
                foreach ($cartItems as $item) {
                    $product = Product::find($item['product_id']);
                    $product_stock = ProductStock::where('product_id',$item['product_id'])->where('variant',$item['variation'])->first();
                    $product_qty = (int) ($item['quantity'] ?? '1');
                    $product_unit_price = cart_product_price($item, $product, false, false);
                    $product_price = $product_unit_price * $product_qty;
                    $product_unit_discount = cart_product_discount($item, $product);
                    $product_discount = $product_unit_discount * $product_qty;
                    $sub_total += $product_price;
                    $tax += cart_product_tax($item, $product, false) * $product_qty;
                    $shipping += $item['shipping_cost'];
                    $order_products[] = [
                        "sku"=> $product_stock->sku,
                        "prodID"=> $product_stock->sku,
                        "prodName"=> $product->name,
                        "buName"=> "",
                        "pspPrice"=> $product_unit_price,
                        "units"=> $product_qty,
                        "freeUnits"=> 0,
                        "amount"=> $product_price,
                        "discount"=> $product_discount,
                        "priceOn"=> "",
                        "discountPer"=> $product_unit_discount,
                        "prodGroupID"=> ""
                    ];
                }

                // $user = Auth::user();
                // $carts = Cart::where('user_id', $user->id)->get();
                // $prodIds = $carts->pluck('product_id');
                // $prodDivIds = Product::whereIn('id',$prodIds)->pluck('division_id');
                // $divCharges = Division::whereIn('id',$prodDivIds)->pluck('delivery_charges')->toArray();
                // if(count($divCharges) > 1){
                //     $shipping = max($divCharges);
                // }
                // else{
                //     $shipping = $divCharges[0];
                // }

                $net_total = $sub_total + $tax + $shipping;

                $payload = [
                    "distributor"=> strval($mnp_depo),
                    "orderNumber"=> strval($combined_order->id),
                    "orderDate"=> $combined_order->created_at->format('Y-m-d\TH:i:s'),
                    "orderTrackingNo"=> "",
                    "callID"=> 0,
                    "patientID"=> "",
                    "patientName"=> $shipping_address['name'],
                    "primaryMobileNumber"=> $shipping_address['phone'],
                    "secondaryMobileNumber"=> "",
                    "cnicNo"=> "",
                    "emailID"=> $shipping_address['email'],
                    "address"=> $address,
                    "areaID"=> $mnp_depo,
                    "provinceID"=> $addressDetail->state->id,
                    "cityID"=> $addressDetail->city->id,
                    "cityName"=> $shipping_address['city'],
                    "pspTerritoryName"=> "",
                    "territoryName"=> "",
                    "netAmount"=> $net_total,
                    "status"=> 0,
                    "orderNature"=> "",
                    "doctorID"=> 0,
                    "doctorName"=> "",
                    "pspRef"=> "",
                    "clinicName"=> "",
                    "division"=> "",
                    "userEntry"=> strval($combined_order->user_id),
                    "comments"=> "",
                    "pspTerritoryID"=> "",
                    "requiredBy"=> "2024-10-11T13:09:00",
                    "programCode"=> "",
                    "prescription_tag"=> "N",
                    "delivery_charges"=> 0,
                    "orderDetails"=> $order_products,
                ];
                
                $jsonData = json_encode($payload, JSON_UNESCAPED_UNICODE);
                
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://mnpapps-dev-pspapi.azurewebsites.net/api/Orders/PushOrder',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => $jsonData,
                    CURLOPT_HTTPHEADER => array(
                        'Authorization: Bearer '. $jwtToken,
                        'Accept: application/json',
                        'Content-Type: application/json'
                    ),
                ));
                $response = curl_exec($curl);
                curl_close($curl);
                
                $apiResponse = json_decode($response, true);
                if (isset($apiResponse['responseCode']) && $apiResponse['responseCode'] == 100) {
                    $mnpId = $apiResponse['responseData'];
                    $combined_order->update([                        
                        'mnp_id' => $mnpId,
                    ]);
                }

                $combined_order->update([                        
                    "mnp_payload" => $jsonData,
                    "mnp_response" => $apiResponse,
                ]);
            }
            \Log::error('End Posting Order to MNP');
        }
        catch(\Exception $e){
            \Log::error('Error in post_order_on_mnp: '. $e->getMessage());
            return $e->getMessage();
        }
    
    }

    public function push_order_on_mnp($order_code){
        try{
            $order = Order::where('code',$order_code)->first();
            if($order != null){
                \Log::error('Start Posting Order to MNP');
                $jwtToken = get_token_post_mnp();
                \Log::error('MNP Token:'. $jwtToken);

                $shipping_address = json_decode($order->combined_order->shipping_address);
                $order_details  = $order->orderDetails;
                
                if($jwtToken != null){
                    $address = '';
                    $mnp_depo = '';
                    $addressDetail = Address::where([
                        ['address', '=', $shipping_address['address']],
                        ['user_id', '=', $order->user_id]
                    ])->first();
                    if ($shipping_address != null) {
                        $address = $shipping_address['address'].', '.$shipping_address['city'].', '.$shipping_address['state'].', '.$shipping_address['country'];
                        $mnp_depo = $addressDetail->area_id ?? $shipping_address['depo_id'];
                    }
                    
                    $order_products = [];
                    
                    $sub_total = 0.0;
                    $tax = 0.0;
                    $shipping = 0.0;
                    $net_total = 0.0;
                    foreach ($order_details as $item) {
                        $product_stock = ProductStock::where('product_id',$item->product_id)->where('variant',$item->variation)->first();
                        $product_qty = (int) ($item->quantity ?? '1');
                        $product_unit_price = (float) ($item->price ?? '0.0');
                        $product_price = $product_unit_price * $product_qty;
                        $product_unit_discount = cart_product_discount($item, $item->product);
                        $product_discount = $product_unit_discount * $product_qty;
                        $product_tax = (float) ($item->tax ?? '0.0');
                        $sub_total += $product_price;
                        $tax += $product_tax * $product_qty;
                        $shipping += (float) $item->shipping_cost;
                        $order_products[] = [
                            "sku"=> $product_stock->sku,
                            "prodID"=> $product_stock->sku,
                            "prodName"=> $item->product->name,
                            "buName"=> "",
                            "pspPrice"=> $product_unit_price,
                            "units"=> $product_qty,
                            "freeUnits"=> 0,
                            "amount"=> $product_price,
                            "discount"=> $product_discount,
                            "priceOn"=> "",
                            "discountPer"=> $product_unit_discount,
                            "prodGroupID"=> ""
                        ];
                    }

                    // $user = Auth::user();
                    // $carts = Cart::where('user_id', $user->id)->get();
                    // $prodIds = $carts->pluck('product_id');
                    // $prodDivIds = Product::whereIn('id',$prodIds)->pluck('division_id');
                    // $divCharges = Division::whereIn('id',$prodDivIds)->pluck('delivery_charges')->toArray();
                    // if(count($divCharges) > 1){
                    //     $shipping = max($divCharges);
                    // }
                    // else{
                    //     $shipping = $divCharges[0];
                    // }

                    $net_total = $sub_total + $tax + $shipping;

                    $payload = [
                        "distributor"=> strval($mnp_depo),
                        "orderNumber"=> strval($order->combined_order->id),
                        "orderDate"=> $order->combined_order->created_at->format('Y-m-d\TH:i:s'),
                        "orderTrackingNo"=> "",
                        "callID"=> 0,
                        "patientID"=> "",
                        "patientName"=> $shipping_address['name'],
                        "primaryMobileNumber"=> $shipping_address['phone'],
                        "secondaryMobileNumber"=> "",
                        "cnicNo"=> "",
                        "emailID"=> $shipping_address['email'],
                        "address"=> $address,
                        "areaID"=> $mnp_depo,
                        "provinceID"=> $addressDetail->state->id,
                        "cityID"=> $addressDetail->city->id,
                        "cityName"=> $shipping_address['city'],
                        "pspTerritoryName"=> "",
                        "territoryName"=> "",
                        "netAmount"=> $net_total,
                        "status"=> 0,
                        "orderNature"=> "",
                        "doctorID"=> 0,
                        "doctorName"=> "",
                        "pspRef"=> "",
                        "clinicName"=> "",
                        "division"=> "",
                        "userEntry"=> strval($order->combined_order->user_id),
                        "comments"=> "",
                        "pspTerritoryID"=> "",
                        "requiredBy"=> "2024-10-11T13:09:00",
                        "programCode"=> "",
                        "prescription_tag"=> "N",
                        "delivery_charges"=> 0,
                        "orderDetails"=> $order_products,
                    ];
                    
                    $jsonData = json_encode($payload, JSON_UNESCAPED_UNICODE);
                    
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://mnpapps-dev-pspapi.azurewebsites.net/api/Orders/PushOrder',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $jsonData,
                        CURLOPT_HTTPHEADER => array(
                            'Authorization: Bearer '. $jwtToken,
                            'Accept: application/json',
                            'Content-Type: application/json'
                        ),
                    ));
                    $response = curl_exec($curl);
                    curl_close($curl);
                    
                    $apiResponse = json_decode($response, true);
                    if (isset($apiResponse['responseCode']) && $apiResponse['responseCode'] == 100) {
                        $mnpId = $apiResponse['responseData'];
                        $order->combined_order->update([                        
                            'mnp_id' => $mnpId,
                        ]);
                    }

                    $order->combined_order->update([                        
                        "mnp_payload" => $jsonData,
                        "mnp_response" => $apiResponse,
                    ]);
                }
                \Log::error('End Posting Order to MNP');
            }
        }
        catch (\Exception $e){
            \Log::error('Error in post_order_on_mnp: '. $e->getMessage());
            return $e->getMessage();
        }
    }

}
