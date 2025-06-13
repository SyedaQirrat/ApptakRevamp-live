<?php
namespace App\Services;

use App\Models\Upload;
use Illuminate\Http\Request;

use App\Models\ProductStock;
use App\Models\SmsTemplate;
use App\Utility\NotificationUtility;
use App\Utility\SmsUtility;
use App\Models\DepoModel;
use Carbon\Carbon;
use App\Models\{Cart, Product, Order, OrderDetail, CombinedOrder, Address, Coupon, CouponUsage, User};
use Auth;

class OrderService{

    public function handle_delivery_status(Request $request)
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

        foreach ($order->orderDetails as $key => $orderDetail) {

            $orderDetail->delivery_status = $request->status;
            $orderDetail->save();

            if ($request->status == 'cancelled') {
                product_restock($orderDetail);
            }

            if (addon_is_activated('affiliate_system') && auth()->user()->user_type == 'admin') {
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
            if (auth()->user()->user_type == 'delivery_boy') {
                $deliveryBoyController = new DeliveryBoyController;
                $deliveryBoyController->store_delivery_history($order);
            }
        }
    }

    public function handle_payment_status(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->payment_status_viewed = '0';
        $order->save();

        if (auth()->user()->user_type == 'seller') {
            foreach ($order->orderDetails->where('seller_id', auth()->user()->id) as $key => $orderDetail) {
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

    public static function updateStatus($orderDetail, $request):int
    {
            if($request->status == 'rejected'){
                if($orderDetail->order->payment_type == 'wallet'){
                    $user = User::where('id', $orderDetail->order->user_id)->first();
                    $user->balance += $orderDetail->price;
                    $user->save();
                }
                $variant = $orderDetail->variation;
                if ($variant == null) {
                    $variant = '';
                }
                $product_stock = ProductStock::where('product_id', $orderDetail->product_id)
                    ->where('variant', $variant)
                    ->first();
                if ($product_stock != null) {
                    $product_stock->qty += $orderDetail->quantity;
                    $product_stock->save();
                }
                $orderDetail->status = 'rejected';
                $orderDetail->save();
                $upload = Upload::findOrFail($orderDetail->file_id);
                unlink(public_path() . '/' . $upload->file_name);
                $upload->delete();
                $orderDetail->order->grand_total -= ($orderDetail->price + $orderDetail->tax + $orderDetail->shipping_cost);
                $orderDetail->order->save();
                $orderDetail->delete();
                if(count($orderDetail->order->orderDetails) < 1){
                    $orderDetail->order->delete();
                    return 0;
                }
            }
            else{
                $orderDetail->status = 'approved';
                $orderDetail->save();
            }
            return count($orderDetail->order->orderDetails);
    }

    // Check if the minimum order amount constraint is met
    public function checkMinimumOrderAmount(User $user) {
        $subtotal = 0;
        foreach (Cart::where('user_id', $user->id)->get() as $key => $cartItem){
            $product   = Product::find($cartItem['product_id']);
            $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
        }
        if ($subtotal < get_setting('minimum_order_amount')) {
            return false;
        }

        return true;
    }

    // Check if Brand Capping constraint is met
    public function checkBrandCappingConstraint($user) {
        try{
            $message = "";
            \Log::info("Checking if Brand Capping constraint is met");        
            $status = true;
            $cartProducts = Cart::where('user_id', $user->id)
                                ->whereHas('product.brand', function ($query) {
                                    $query->where('enable_capping', 1);
                                })
                                ->with('product.brand')
                                ->get();
            
            \Log::info("Products");
            \Log::info(json_encode($cartProducts));                    

            foreach ($cartProducts as $cartProduct) {
                \Log::info("Enter Loop");        
                \Log::info("Brand Info");
                \Log::info(json_encode($cartProduct->product->brand));
                $brand = $cartProduct->product->brand;
                
                if (!$brand || !$brand->capping_start_date || !$brand->capping_end_date) {
                    \Log::info("Inside Continue Check");
                    continue;
                }

                \Log::info("Outside Continue Check");

                $startDate = Carbon::parse($brand->capping_start_date)->startOfDay();
                $endDate = Carbon::parse($brand->capping_end_date)->endOfDay();

                $oldOrderItemQty = OrderDetail::whereHas('order', function ($query) use ($user, $startDate, $endDate) {
                                        $query->where('user_id', $user->id)
                                            ->whereBetween('created_at', [$startDate, $endDate])
                                            ->whereNotIn('delivery_status', ['cancelled', 'returned']);
                                    })
                                    ->whereHas('product', function ($query) use ($brand) {
                                        $query->where('brand_id', $brand->id);
                                    })
                                    ->sum("quantity");

                \Log::info("Old Order QTY");
                \Log::info($oldOrderItemQty);
                
                \Log::info("Current Item QTY");
                \Log::info($cartProduct->quantity);
                
                \Log::info("Capping QTY");
                \Log::info($brand->capping_quantity);

                if(($oldOrderItemQty + $cartProduct->quantity) > $brand->capping_quantity) {
                    flash(translate('Your cart has an item ('.$cartProduct->product->name.') that capping limit has been reached'))->warning();
                    $message = translate('Your cart has an item ('.$cartProduct->product->name.') that capping limit has been reached');
                    $status = false;
                    break;
                }
                
            }
            $result = ['status' => $status, 'message' => $message];
            return $result;
        }   
        catch (\Exception $e) {
            \Log::error('Error in checking Brand Capping Constraint: '. $e->getMessage());
            return ['status' => false, 'message' => 'Error in checking Brand Capping Constraint: '. $e->getMessage()];
        }
    }

    // Get all cart items of the user
    public function getUserCartItems(User $user) {
        return Cart::where('user_id', $user->id)->get();
    }

    // Prepare the shipping address details
    public function prepareShippingAddress($cartItems, User $user) {
        $address = Address::where('id', $cartItems->first()->address_id)->first();
        $shippingAddress = [];
        if ($address != null) {
            $shippingAddress['name']        = $user->name;
            $shippingAddress['email']       = $user->email;
            $shippingAddress['address']     = $address->address;
            $shippingAddress['country']     = $address->country->name;
            $shippingAddress['state']       = $address->state->name;
            $shippingAddress['city']        = $address->city->name;
            $shippingAddress['postal_code'] = $address->postal_code;
            $shippingAddress['phone']       = $address->phone;
            $depot = null;
            if(isset($address->area_id) && $address->area_id != ''){
              $depot =  DepoModel::where('area', $address->area_id)->first();
            }
            if(!$depot){
                $depot =  DepoModel::where('city_id', $address->city_id)->first();
            }

            if($depot){
                $shippingAddress['depo_id']  = $depot->pickuppoint_id;
                $shippingAddress['depo']  = $depot->pickuppoint_name_ldesc;
                $shippingAddress['delivery_center']  = $depot->pickuppoint_name_sdesc;
            }

            if ($address->latitude || $address->longitude) {
                $shippingAddress['lat_lang'] = $address->latitude . ',' . $address->longitude;
            }
        }
        return $shippingAddress;
    }


    // Create a combined order for all items in the cart
    public function createCombinedOrder(User $user, $shippingAddress) {
        $combined_order = new CombinedOrder;
        $combined_order->user_id = $user->id;
        $combined_order->shipping_address = json_encode($shippingAddress);
        $combined_order->save();

        return $combined_order;
    }

    // Group the products in the cart by seller
    public function groupProductsBySeller($cartItems) {
        $seller_products = array();
        foreach ($cartItems as $cartItem) {
            $product_ids = array();
            $product = Product::find($cartItem['product_id']);
            if (isset($seller_products[$product->user_id])) {
                $product_ids = $seller_products[$product->user_id];
            }
            array_push($product_ids, $cartItem);
            $seller_products[$product->user_id] = $product_ids;
        }

        return $seller_products;
    }
    
    // Group the products in the cart by division
    public function groupProductsByDivision($cartItems) {
        $division_products = array();
        foreach ($cartItems as $cartItem) {
            $product_ids = array();
            $product = Product::find($cartItem['product_id']);
            if (isset($division_products[$product->division_id])) {
                $product_ids = $division_products[$product->division_id];
            }
            array_push($product_ids, $cartItem);
            $division_products[$product->division_id] = $product_ids;
        }
        return $division_products;
    }

    public function groupProductsByType($products, $owner_id){
        $seller_products = array();
        foreach ($products as $cartItem) {
            $product_ids = array();
            $product_for_prescription = array();
            $telecom_product = array();
            $product = Product::find($cartItem['product_id']);
            if (isset($seller_products[$product->user_id])) {
                $product_ids = $seller_products[$product->user_id];
            }
            if(isset($product->prescription_needed) && $product->prescription_needed == 1){
                array_push($product_for_prescription, $cartItem);
                $seller_products['prescription_needed'] = $product_for_prescription;
            }else{
                if(isset($product->category->id) && $product->category->id == 163){
                    array_push($telecom_product, $cartItem);
                    $seller_products['telecom_product'] = $telecom_product;
                }else{
                    array_push($product_ids, $cartItem);
                    $seller_products[$product->user_id] = $product_ids;
                }
            }
        }
        return $seller_products;
    }

    public function groupProductsByDepo($products){
        $address = Address::where('id', $products->first()->address_id)->first();
        $depo_products = array();
        foreach ($products as $cartItem) {
            $product_ids = array();
            $product = Product::find($cartItem['product_id']);
            $selectedDepo = null;
            $depos = $product->depos;
            foreach ($depos as $depo){
                if($depo->city_id == $address->city_id){
                    $selectedDepo = $depo;
                    break;
                }                
            }
            if($selectedDepo != null){
                if (isset($depo_products[$selectedDepo->id])) {
                    $product_ids = $depo_products[$selectedDepo->id];
                }
                array_push($product_ids, $cartItem);
                $depo_products[$selectedDepo->id] = $product_ids;
            }
        }
        return $depo_products;
    }

    // Create an individual order
    public function createIndividualOrder(Request $request, CombinedOrder $combinedOrder, $seller_product, $set_paid, User $user, $owner_id) {

        // create new order instance
        $order = $this->createNewOrder($combinedOrder, $request);

        $subtotal = 0;
        $tax = 0;
        $shipping = 0;
        $coupon_discount = 0;

        // store order details
        foreach ($seller_product as $cartItem) {
            $product          = Product::find($cartItem['product_id']);
            $subtotal        += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
            $tax             +=  cart_product_tax($cartItem, $product, false) * $cartItem['quantity'];
            $coupon_discount += $cartItem['discount'];
            $product_variation = $cartItem['variation'];
            // $product_stock = $product->stocks->where('variant', $product_variation)->first();
            $product_stock = ProductStock::where('product_id', $cartItem['product_id'])->where('variant', $product_variation)->first();
            if ($product->digital != 1 && $cartItem['quantity'] > ($product_stock->qty + get_vendor_quantity($product))) {
                $order->delete();
                return ['status' => false, 'message' => translate('The requested quantity is not available for ') . $product->getTranslation('name')];
            }
            else{
                if($product->digital != 1){
                    $product_stock->qty -= $cartItem['quantity'];
                    $product_stock->save();
                }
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

        $bankcharges = $this->getbankcharges($request, $subtotal);

        $order->grand_total = $subtotal + $tax + $shipping + $bankcharges;
        $order->bank_charges = $bankcharges;

        if ($seller_product[0]->coupon_code != null) {
            $order->coupon_discount = $coupon_discount;
            $order->grand_total -= $coupon_discount;

            $coupon_usage = new CouponUsage();
            $coupon_usage->user_id = Auth::user()->id;
            $coupon_usage->coupon_id = Coupon::where('code', $seller_product[0]->coupon_code)->first()->id;
            $coupon_usage->save();
        }

        $combinedOrder->grand_total += $order->grand_total;
        $combinedOrder->bank_charges += $order->bank_charges;

        $order->save();

        return ['status' => true, 'order' => $order, 'message' => translate('Process Completed!')];
    }

    // send notifications for the order placement
    public function sendOrderPlacedNotification(Request $request, Order $order)
    {
        if (
            $request->payment_type == 'cash_on_delivery'
            || $request->payment_type == 'wallet'
            || strpos($request->payment_type, "manual_payment_") !== false // if payment type like  manual_payment_1 or  manual_payment_25 etc
        ) {
            NotificationUtility::sendOrderPlacedNotification($order);
        }
    }

    // Return a successful order response
    public function returnSuccessfulOrderResponse(CombinedOrder $combined_order) {
        return array('status' => 1, 'message' => translate('Your order has been placed successfully'), 'combined_order_id' => $combined_order->id);
    }

    public function createNewOrder($combinedOrder, $request)
    {
        $order = new Order;
        $order->combined_order_id = $combinedOrder->id;
        $order->user_id = Auth::user()->id;
        $order->shipping_address = $combinedOrder->shipping_address;
        $order->additional_info = $request->additional_info;
        $order->payment_type = $request->payment_option;
        $order->delivery_viewed = '0';
        $order->payment_status_viewed = '0';
        $order->code = date('Ymd-His') . rand(10, 99);
        $order->date = strtotime('now');
        $order->save();

        return $order;
    }

    public function getbankcharges($request, $subtotal = 0){
        if(isset($request->payment_option) && $request->payment_option == 'bank_transfer' && $subtotal != 0){
            return $subtotal / 10;
        }else{
            return 0;
        }
    }
}
