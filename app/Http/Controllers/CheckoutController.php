<?php

namespace App\Http\Controllers;

use App\Utility\PayfastUtility;
use App\Mail\GuestAccountOpeningMailManager;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Address;
use App\Models\Carrier;
use App\Models\CombinedOrder;
use App\Models\Product;
use App\Models\Conversion;
use App\Models\Division;
use App\Models\User;
use App\Services\OrderService;
use App\Utility\PayhereUtility;
use Illuminate\Support\Facades\Validator;
use App\Utility\NotificationUtility;
use Session;
use Auth;
use Hash;
use Mail;

class CheckoutController extends Controller
{

    public function __construct()
    {
        //
    }

    //check the selected payment gateway and redirect to that controller accordingly
    public function checkout(Request $request)
    {
        // if guest checkout, create user
        if(auth()->user() == null){
            $guest_user = $this->createUser($request->session()->get('guest_shipping_info'));
            if(gettype($guest_user) == "object"){
                $errors = $guest_user;
                flash(translate('Validation issue for guest info'))->warning();
                return redirect()->back()->withErrors($errors);
            }

            if($guest_user == 0){
                flash(translate('Please try again later.'))->warning();
                return back();
            }
        }

        if ($request->payment_option == null) {
            flash(translate('There is no payment option is selected.'))->warning();
            return back();
        }
        $user = auth()->user();
        $carts = Cart::where('user_id', $user->id)->get();

        // Minumum order amount check
        if(get_setting('minimum_order_amount_check') == 1){
            $subtotal = 0;
            foreach ($carts as $key => $cartItem){
                $product = Product::find($cartItem['product_id']);
                $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
            }
            if ($subtotal < get_setting('minimum_order_amount')) {
                flash(translate('You order amount is less then the minimum order amount'))->warning();
                return redirect()->route('home');
            }
        }

        $orderService = new \App\Services\OrderService;
        $checkResult = $orderService->checkBrandCappingConstraint($user);
        if(!$checkResult['status']){            
            return redirect()->back();
        }

        // Minumum order amount check end
        (new OrderController)->store($request);

        $request->session()->put('payment_type', 'cart_payment');

        $data['combined_order_id'] = $request->session()->get('combined_order_id');
        $data['payment_method'] = $request->payment_option;
        $request->session()->put('payment_data', $data);

        if ($request->session()->get('combined_order_id') != null) {
            
            Conversion::create([
                'user_id' => $user->id,
                'order_id' => $request->session()->get('combined_order_id'),
            ]);
            
            // If block for Online payment, wallet and cash on delivery. Else block for Offline payment
            $decorator = __NAMESPACE__ . '\\Payment\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', $request->payment_option))) . "Controller";
            if (class_exists($decorator)) {
                return (new $decorator)->pay($request);
            }
            else {
                $combined_order = CombinedOrder::findOrFail($request->session()->get('combined_order_id'));
                $manual_payment_data = array(
                    'name'   => $request->payment_option,
                    'amount' => $combined_order->grand_total,
                    'trx_id' => $request->trx_id,
                    'photo'  => $request->photo
                );
                foreach ($combined_order->orders as $order) {
                    $order->manual_payment = 1;
                    $order->manual_payment_data = json_encode($manual_payment_data);
                    $order->save();
                }
                flash(translate('Your order has been placed successfully. Please submit payment information from purchase history'))->success();
                return redirect()->route('order_confirmed');
            }
        }
    }

    public function createUser($guest_shipping_info)
    {
        $validator = Validator::make($guest_shipping_info, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users|max:255',
            'phone' => 'required|max:13',
            'address' => 'required|max:255',
            'country_id' => 'required|Integer',
            'state_id' => 'required|Integer',
            'city_id' => 'required|Integer'
        ]);

        if ($validator->fails()) {
            return $validator->errors();
        }

        $success = 1;
        $password = substr(hash('sha512', rand()), 0, 8);
        $isEmailVerificationEnabled = get_setting('email_verification');        

        // User Create
        $user = new User();
        $user->name = $guest_shipping_info['name'];
        $user->email = $guest_shipping_info['email'];
        $user->phone = addon_is_activated('otp_system') ? '+'.$guest_shipping_info['country_code'].$guest_shipping_info['phone'] : null;
        $user->password = Hash::make($password);
        $user->email_verified_at = $isEmailVerificationEnabled != 1 ? date('Y-m-d H:m:s') : null;
        $user->save();

        // Guest Account Opening and verification(if activated) eamil send
        $array['email'] = $user->email;
        $array['password'] = $password;
        $array['subject'] = translate('Account Opening Email');
        $array['from'] = env('MAIL_FROM_ADDRESS');


        try {
            Mail::to($user->email)->queue(new GuestAccountOpeningMailManager($array));
        } 
        catch (\Exception $e) {    
            $user->delete();
            $success = 0;
            \Log::error('Some error occur while emailing guest user: '.$e->getMessage());      
        }

        if($success == 0){
            return $success;
        }

        //sending email verification Notification
        if($isEmailVerificationEnabled == 1){        
            $user->sendEmailVerificationNotification();
        }

        // User Address Create
        $address = new Address;
        $address->user_id       = $user->id;
        $address->address       = $guest_shipping_info['address'];
        $address->country_id    = $guest_shipping_info['country_id'];
        $address->state_id      = $guest_shipping_info['state_id'];
        $address->city_id       = $guest_shipping_info['city_id'];
        $address->postal_code   = $guest_shipping_info['postal_code'];
        $address->phone         = $guest_shipping_info['phone'];
        $address->longitude     = isset($guest_shipping_info['longitude']) ? $guest_shipping_info['longitude'] : null;
        $address->latitude      = isset($guest_shipping_info['latitude']) ? $guest_shipping_info['latitude'] : null;
        $address->save();

        $carts = Cart::where('temp_user_id', session('temp_user_id'))->get();
        $carts->toQuery()->update([
            'user_id' => $user->id,
            'temp_user_id' => null
        ]);
        $carts->toQuery()->update(['address_id' => $address->id]);

        auth()->login($user);

        Session::forget('temp_user_id');
        Session::forget('guest_shipping_info');
        
        return $success;
    }

    //redirects to this method after a successfull checkout
    public function checkout_done($combined_order_id, $payment)
    {
        $combined_order = CombinedOrder::findOrFail($combined_order_id);

        foreach ($combined_order->orders as $key => $order) {
            $order = Order::findOrFail($order->id);
            $order->payment_status = 'paid';
            $order->payment_details = $payment;
            $order->save();

            calculateCommissionAffilationClubPoint($order);
        }
        Session::put('combined_order_id', $combined_order_id);
        return redirect()->route('order_confirmed');
    }

    public function get_shipping_info(Request $request)
    {
        // $carts = Cart::where('user_id', Auth::user()->id)->with('product')->get();
        if (auth()->user() != null) {
            $user_id = Auth::user()->id;
            $carts = Cart::with('product')->where('user_id', $user_id)->get();
        }
        else {
            $temp_user_id = $request->session()->get('temp_user_id');
            $carts = ($temp_user_id != null) ? Cart::with('product')->where('temp_user_id', $temp_user_id)->get() : [];
        }
        foreach ($carts as $cart){
            if($cart->product->prescription_needed && is_null($cart->file_id)){
                flash(translate('please upload prescription for '.$cart->product->name))->error();
                return redirect(route('cart'));
            }
        }
        if ($carts && count($carts) > 0) {
            $categories = Category::all();
            return view('frontend.shipping_info', compact('categories', 'carts'));
        }
        flash(translate('Your cart is empty'))->success();
        return back();
    }

    public function verifyCart(Request $request){
        // $carts = Cart::where('user_id', Auth::user()->id)->with('product')->get();
        if (auth()->user() != null) {
            $user_id = Auth::user()->id;
            $carts = Cart::with('product')->where('user_id', $user_id)->get();
        }
        else {
            $temp_user_id = $request->session()->get('temp_user_id');
            $carts = ($temp_user_id != null) ? Cart::with('product')->where('temp_user_id', $temp_user_id)->get() : [];
        }
        foreach ($carts as $cart){
            if($cart->product->prescription_needed && is_null($cart->file_id)){
                if(!isset($request->aiz_files[$cart->product_id])){
                    flash(translate('please upload prescription for '.$cart->product->name))->error();
                    return redirect(route('cart'));
                }
            }
        }
        foreach ($carts as $cart){
            if($cart->product->prescription_needed && is_null($cart->file_id)){
                $request->request->remove('aiz_file');
                $request->request->add(['aiz_file' => $request->aiz_files[$cart->product_id]]);
                $file_id = (new AizUploadController)->customUpload($request->aiz_file);
                $cart->file_id = $file_id;
                $cart->save();
            }
        }
        return redirect(route('checkout.shipping_info'));
    }

    public function store_shipping_info(Request $request)
    {
        $auth_user = auth()->user();
        $temp_user_id = $request->session()->has('temp_user_id') ? $request->session()->get('temp_user_id') : null;

        if($auth_user == null && get_setting('guest_checkout_activation') == 0){
            return redirect()->route('user.login');
        }
        
        if($auth_user != null){
            if($request->address_id == null){
                flash(translate("Please add shipping address"))->warning();
                return redirect()->route('checkout.shipping_info');
            }

            $carts = Cart::with('product')->where('user_id', $auth_user->id)->get();
            if($carts->isEmpty()) {
                flash(translate('Your cart is empty'))->warning();
                return redirect()->route('home');
            }
            foreach ($carts as $key => $cartItem) {
                if($cartItem->product->delivery != null && $cartItem->product->delivery != '1122'){
                    $shipping_info = Address::where('id', $request->address_id)->first();
                    if($cartItem->product->delivery ==  '1118' && in_array($shipping_info->city_id,['1','1117','1630','1886'])){
                        flash(translate('Your cart contains some items that cannot shipped in your provided city'))->warning();
                        return back();
                    }
                    else if($cartItem->product->delivery !=  '1118'){
                        $cities = explode(',',$cartItem->product->delivery);
                        if(!in_array($shipping_info->city_id,$cities)){
                            flash(translate('Your cart contains some items that cannot shipped in your provided city'))->warning();
                            return back();
                        }
                    }
                }
                $cartItem->address_id = $request->address_id;
                $cartItem->save();
            }
        }
        else{
            if(get_setting('guest_checkout_activation') == 1){
                // if($request->name == null || $request->email == null || $request->address == null ||
                //     $request->country_id == null || $request->state_id == null || $request->city_id == null ||
                //         $request->postal_code == null || $request->phone == null) {
                //     flash(translate("Please add shipping address"))->warning();
                //     return redirect()->route('checkout.shipping_info');
                // }
                
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users|max:255',
                    'phone' => 'required|max:10',
                    'address' => 'required|max:255',
                    'country_id' => 'required|Integer',
                    'state_id' => 'required|Integer',
                    'city_id' => 'required|Integer'
                ]);
        
                if ($validator->fails()) {
                    return redirect()->back()
                        ->withErrors($validator)
                        ->withInput();
                }

                $shipping_info['name'] = $request->name;
                $shipping_info['email'] = $request->email;
                $shipping_info['address'] = $request->address;
                $shipping_info['country_id'] = $request->country_id;
                $shipping_info['state_id'] = $request->state_id;
                $shipping_info['city_id'] = $request->city_id;
                $shipping_info['postal_code'] = $request->postal_code;
                $shipping_info['phone'] = '+'.$request->country_code.$request->phone;
                $shipping_info['longitude'] = $request->longitude;
                $shipping_info['latitude'] = $request->latitude;
                $request->session()->put('guest_shipping_info', $shipping_info);
            }
            $carts = ($temp_user_id != null) ? Cart::where('temp_user_id', $temp_user_id)->get() : [];
        }

        $carrier_list = array();
        if(get_setting('shipping_type') == 'carrier_wise_shipping'){
            $zone = \App\Models\Country::where('id',$carts[0]['address']['country_id'])->first()->zone_id;

            $carrier_query = Carrier::query();
            $carrier_query->whereIn('id',function ($query) use ($zone) {
                $query->select('carrier_id')->from('carrier_range_prices')
                ->where('zone_id', $zone);
            })->orWhere('free_shipping', 1);
            $carrier_list = $carrier_query->get();
        }
        return redirect()->route('checkout.store_delivery_info');
        // return view('frontend.delivery_info', compact('carts','carrier_list'));
    }

    public function store_delivery_info(Request $request)
    {
        $authUser = auth()->user();
        $tempUser = $request->session()->has('temp_user_id') ? $request->session()->get('temp_user_id') : null;
        $carts = auth()->user() != null ?
                Cart::where('user_id', $authUser->id)->get() :
                ($tempUser != null ? Cart::where('temp_user_id', $request->session()->get('temp_user_id'))->get() : null);

        if ($carts->isEmpty()) {
            flash(translate('Your cart is empty'))->warning();
            return redirect()->route('home');
        }

        $shipping_info = $authUser != null ? Address::where('id', $carts[0]['address_id'])->first() : null;
        $total = 0;
        $tax = 0;
        $shipping = 0;
        $subtotal = 0;

        if ($carts && count($carts) > 0) {
            foreach ($carts as $key => $cartItem) {
                $product = Product::find($cartItem['product_id']);
                $tax += cart_product_tax($cartItem, $product,false) * $cartItem['quantity'];
                $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];

                if(get_setting('shipping_type') != 'carrier_wise_shipping' || $request['shipping_type_' . $product->user_id] == 'pickup_point'){
                    if ($request['shipping_type_' . $product->user_id] == 'pickup_point') {
                        $cartItem['shipping_type'] = 'pickup_point';
                        $cartItem['pickup_point'] = $request['pickup_point_id_' . $product->user_id];
                    } else {
                        $cartItem['shipping_type'] = 'home_delivery';
                    }
                    $cartItem['shipping_cost'] = 0;
                    if ($cartItem['shipping_type'] == 'home_delivery') {
                        $cartItem['shipping_cost'] = getShippingCost($carts, $key);
                    }
                }
                else if(get_setting('shipping_type') == 'division_wise_shipping'){
                    $cartItem['shipping_cost'] = 0;
                    $cartItem['shipping_cost'] = getShippingCost($carts, $key);
                }
                else{
                    $cartItem['shipping_type'] = 'carrier';
                    $cartItem['carrier_id'] = $request['carrier_id_' . $product->user_id];
                    $cartItem['shipping_cost'] = getShippingCost($carts, $key, $cartItem['carrier_id']);
                }

                $shipping += $cartItem['shipping_cost'];
                $cartItem->save();
            }

            $total = $subtotal + $tax + $shipping;

            return view('frontend.payment_select', compact('carts', 'shipping_info', 'total'));

        } else {
            flash(translate('Your Cart was empty'))->warning();
            return redirect()->route('home');
        }
    }

    public function apply_coupon_code(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)->first();
        $response_message = array();

        if ($coupon != null) {
            if (strtotime(date('d-m-Y')) >= $coupon->start_date && strtotime(date('d-m-Y')) <= $coupon->end_date) {
                if (CouponUsage::where('user_id', Auth::user()->id)->where('coupon_id', $coupon->id)->first() == null) {
                    $coupon_details = json_decode($coupon->details);

                    $carts = Cart::where('user_id', Auth::user()->id)
                                    ->where('owner_id', $coupon->user_id)
                                    ->get();

                    $coupon_discount = 0;

                    if ($coupon->type == 'cart_base') {
                        $subtotal = 0;
                        $tax = 0;
                        $shipping = 0;
                        foreach ($carts as $key => $cartItem) {
                            $product = Product::find($cartItem['product_id']);
                            $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
                            $tax += cart_product_tax($cartItem, $product,false) * $cartItem['quantity'];
                            // $shipping += $cartItem['shipping_cost'];
                        }
                        $prodIds = $carts->pluck('product_id');
                        $prodDivIds = Product::whereIn('id',$prodIds)->pluck('division_id');
                        $divCharges = Division::whereIn('id',$prodDivIds)->pluck('delivery_charges')->toArray();
                        if(count($divCharges) > 1){
                            $shipping = max($divCharges);
                        }
                        else{
                            $shipping = $divCharges[0];
                        }

                        $sum = $subtotal + $tax + $shipping;
                        if ($sum >= $coupon_details->min_buy) {
                            if ($coupon->discount_type == 'percent') {
                                $coupon_discount = ($sum * $coupon->discount) / 100;
                                if ($coupon_discount > $coupon_details->max_discount) {
                                    $coupon_discount = $coupon_details->max_discount;
                                }
                            } elseif ($coupon->discount_type == 'amount') {
                                $coupon_discount = $coupon->discount;
                            }

                        }
                    } elseif ($coupon->type == 'product_base') {
                        foreach ($carts as $key => $cartItem) {
                            $product = Product::find($cartItem['product_id']);
                            foreach ($coupon_details as $key => $coupon_detail) {
                                if ($coupon_detail->product_id == $cartItem['product_id']) {
                                    if ($coupon->discount_type == 'percent') {
                                        $coupon_discount += (cart_product_price($cartItem, $product, false, false) * $coupon->discount / 100) * $cartItem['quantity'];
                                    } elseif ($coupon->discount_type == 'amount') {
                                        $coupon_discount += $coupon->discount * $cartItem['quantity'];
                                    }
                                }
                            }
                        }
                    }

                    if($coupon_discount > 0){
                        Cart::where('user_id', Auth::user()->id)
                            ->where('owner_id', $coupon->user_id)
                            ->update(
                                [
                                    'discount' => $coupon_discount / count($carts),
                                    'coupon_code' => $request->code,
                                    'coupon_applied' => 1
                                ]
                            );
                        $response_message['response'] = 'success';
                        $response_message['message'] = translate('Coupon has been applied');
                    }
                    else{
                        $response_message['response'] = 'warning';
                        $response_message['message'] = translate('This coupon is not applicable to your cart products!');
                    }

                } else {
                    $response_message['response'] = 'warning';
                    $response_message['message'] = translate('You already used this coupon!');
                }
            } else {
                $response_message['response'] = 'warning';
                $response_message['message'] = translate('Coupon expired!');
            }
        } else {
            $response_message['response'] = 'danger';
            $response_message['message'] = translate('Invalid coupon!');
        }

        $carts = Cart::where('user_id', Auth::user()->id)
                ->get();
        $shipping_info = Address::where('id', $carts[0]['address_id'])->first();

        $returnHTML = view('frontend.partials.cart_summary', compact('coupon', 'carts', 'shipping_info'))->render();
        return response()->json(array('response_message' => $response_message, 'html'=>$returnHTML));
    }

    public function remove_coupon_code(Request $request)
    {
        Cart::where('user_id', Auth::user()->id)
                ->update(
                        [
                            'discount' => 0.00,
                            'coupon_code' => '',
                            'coupon_applied' => 0
                        ]
        );

        $coupon = Coupon::where('code', $request->code)->first();
        $carts = Cart::where('user_id', Auth::user()->id)
                ->get();

        $shipping_info = Address::where('id', $carts[0]['address_id'])->first();

        return view('frontend.partials.cart_summary', compact('coupon', 'carts', 'shipping_info'));
    }

    public function apply_club_point(Request $request) {
        if (addon_is_activated('club_point')){

            $point = $request->point;

            if(Auth::user()->point_balance >= $point) {
                $request->session()->put('club_point', $point);
                flash(translate('Point has been redeemed'))->success();
            }
            else {
                flash(translate('Invalid point!'))->warning();
            }
        }
        return back();
    }

    public function remove_club_point(Request $request) {
        $request->session()->forget('club_point');
        return back();
    }

    public function order_confirmed()
    {
        ini_set('memory_limit', '512M');
        $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
        // Cart::where('user_id', $combined_order->user_id)->delete();
        foreach($combined_order->orders as $key => $order){
            if($key == 0){
                $neworderbj = clone $order;
            }else{
                $neworderbj->grand_total += $order->grand_total;
                $neworderbj->orderdetail = $order->orderDetails;
            }   
        }
        // try{
        //     NotificationUtility::sendOrderPlacedNotification($combined_order);
        // }
        // catch(\Exception $e){
        //     \Log::class::error('Error sending notification: '.$e->getMessage());
        // }
        return view('frontend.order_confirmed', compact('combined_order'));
    }

    public function guestCustomerInfoCheck(Request $request){
        if(addon_is_activated('otp_system')){
            $user = User::where('email', $request->email)->first();   
            if($user == null){
                $user = User::where('phone', '+'.$request->phone)->first();
            }
        }
        else{
            $user = User::where('email', $request->email)->first();
        }
        return ($user != null) ? true : false;
    }


    public function qrorderconfirmed($combinedid)
    {
        try {
            
            // Attempt to decrypt the combinedid
            $decryptedId = Crypt::decrypt($combinedid);
            $combined_order = CombinedOrder::findOrFail($decryptedId);
            // Cart::where('user_id', $combined_order->user_id)->delete();
            foreach($combined_order->orders as $key => $order){
                if($key == 0){
                    $neworderbj = clone $order;
                }else{
                    $neworderbj = clone $order;
    
                    $neworderbj->grand_total += $order->grand_total;
                    $neworderbj->orderdetail = $order->orderDetails;
                }   
            }
            // NotificationUtility::sendOrderPlacedNotification($combined_order);
            return view('frontend.qr_ordercombine', compact('combined_order'));
            // Return the decrypted ID for debugging purposes
        } catch (DecryptException $e) {
            // If decryption fails, return an error message
            return response()->json(['error' => 'Failed to decrypt combinedid', 'exception' => $e->getMessage()], 400);
        }
    }
    
}
