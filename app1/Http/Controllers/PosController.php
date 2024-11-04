<?php

namespace App\Http\Controllers;

use App\Models\FlashDeal;
use App\Models\FlashDealProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\OTPVerificationController;
use App\Http\Controllers\ClubPointController;
use App\Http\Controllers\AffiliateController;
use App\Models\OtpConfiguration;
use App\Models\BusinessSetting;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Order;
use App\Models\Color;
use App\Models\User;
use App\Models\Address;
use Session;
use Auth;
use DB;
use PDF;
use Mail;
use App\Mail\InvoiceEmailManager;
use App\Http\Resources\PosProductCollection;
use App\Utility\CategoryUtility;

class PosController extends Controller
{
    public function index()
    {
        if (Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'staff') {
            Session::forget('posCart');
            Session::forget('shippingAddress');
            Session::forget('pos_discount');
            return view('pos.index');
        }
        else {
            $pos_activation = BusinessSetting::where('type', 'pos_activation_for_seller')->first();
            if ($pos_activation != null && $pos_activation->value == 1) {
                return view('pos.frontend.seller.pos.index');
            }
            else {
                flash(translate('POS is disable for Sellers!!!'))->error();
                return back();
            }
        }
    }

    public function search(Request $request)
    {
        if(Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'staff'){
            $products = Product::where('published', '1');
        }
        else {
            $products = Product::where('user_id', Auth::user()->id)->where('published', '1');
        }
        if($request->category != null){
            $arr = explode('-', $request->category);
            if($arr[0] == 'category'){
                $category_ids = CategoryUtility::children_ids($arr[1]);
                $category_ids[] = $arr[1];
                $products = $products->whereIn('category_id', $category_ids);
            }
        }

        if($request->brand != null){
            $products = $products->where('brand_id', $request->brand);
        }

        if ($request->keyword != null) {
            $products = $products->where('name', 'like', '%'.$request->keyword.'%')->orWhere('barcode', $request->keyword)->orderBy('created_at', 'desc');
        }
        $stocks = $products->paginate(24);
        foreach ($stocks as $stock){
            $stock->thumbnail_image = ($stock->stock_image == null)  ? uploaded_asset($stock->thumbnail_img) : uploaded_asset($stock->stock_image);
        }
        return $stocks;
        $stocks = new PosProductCollection($products->paginate(1600));
        $stocks->appends(['keyword' =>  $request->keyword]);

        return response()->json($stocks);
    }

    public function getVarinats(Request $request){
        $stocks = Product::find($request->id)->stocks;
        if(count($stocks) > 0){
            return view('pos.variants', compact('stocks'));
        }
        else {
            return 0;
        }
    }

    public function addToCart(Request $request)
    {
        $product = Product::find($request->product_id);

        $data = array();
        $data['id'] = $product->id;
        $tax = 0;
        $data['variant'] = $request->variant;

        if($request->variant != null){
            $product_stock = $product->stocks->where('variant', $request->variant)->first();
            $price = $product_stock->price;
            $quantity = $product_stock->qty;

            if($request['quantity'] > $quantity){
                return 0;
            }
        }
        else{
            $price = $product->unit_price;
        }

        //discount calculation based on flash deal and regular discount
        //calculation of taxes
        $flash_deals = FlashDeal::where('status', 1)->get();
        $inFlashDeal = false;
        foreach ($flash_deals as $flash_deal) {
            if ($flash_deal != null && $flash_deal->status == 1  && strtotime(date('d-m-Y')) >= $flash_deal->start_date && strtotime(date('d-m-Y')) <= $flash_deal->end_date && \App\FlashDealProduct::where('flash_deal_id', $flash_deal->id)->where('product_id', $product->id)->first() != null) {
                $flash_deal_product = FlashDealProduct::where('flash_deal_id', $flash_deal->id)->where('product_id', $product->id)->first();
                if($flash_deal_product->discount_type == 'percent'){
                    $price -= ($price*$flash_deal_product->discount)/100;
                }
                elseif($flash_deal_product->discount_type == 'amount'){
                    $price -= $flash_deal_product->discount;
                }
                $inFlashDeal = true;
                break;
            }
        }
        if (!$inFlashDeal) {
            if($product->discount_type == 'percent'){
                $price -= ($price*$product->discount)/100;
            }
            elseif($product->discount_type == 'amount'){
                $price -= $product->discount;
            }
        }

        if($product->tax_type == 'percent'){
            $tax = ($price*$product->tax)/100;
        }
        elseif($product->tax_type == 'amount'){
            $tax = $product->tax;
        }

        $data['quantity'] = $request->quantity;
        $data['price'] = $price;
        $data['tax'] = $tax;
        $data['shipping'] = $product->shipping_cost;

        if($request->session()->has('posCart')){
            $foundInCart = false;
            $cart = collect();

            foreach ($request->session()->get('posCart') as $key => $cartItem){
                if($cartItem['id'] == $request->product_id){
                    if($cartItem['variant'] == $request->variant){
                        $foundInCart = true;
                        $product = Product::find($cartItem['id']);
                        if($cartItem['variant'] != null){
                            $product_stock = $product->stocks->where('variant', $cartItem['variant'])->first();
                            $quantity = $product_stock->qty;
                            if($quantity >= $request->quantity){
                                if($request->quantity >= $product->min_qty){
                                    $cartItem['quantity'] += $request->quantity;
                                }
                            }
                        }
                        elseif ($product->current_stock >= $request->quantity) {
                            if($request->quantity >= $product->min_qty){
                                $cartItem['quantity'] += $request->quantity;
                            }
                        }
                    }
                }
                $cart->push($cartItem);
            }

            if (!$foundInCart) {
                $cart->push($data);
            }
            $request->session()->put('posCart', $cart);
        }
        else{
            $cart = collect([$data]);
            $request->session()->put('posCart', $cart);
        }

        return view('pos.cart');
    }

    //updated the quantity for a cart item
    public function updateQuantity(Request $request)
    {
        $cart = $request->session()->get('posCart', collect([]));
        $cart = $cart->map(function ($object, $key) use ($request) {
            if($key == $request->key){
                $product = Product::find($object['id']);
                if($object['variant'] != null && $product->variant_product){
                    $product_stock = $product->stocks->where('variant', $object['variant'])->first();
                    $quantity = $product_stock->qty;
                    if($quantity >= $request->quantity){
                        if($request->quantity >= $product->min_qty){
                            $object['quantity'] = $request->quantity;
                        }
                    }
                }
                elseif ($product->current_stock >= $request->quantity) {
                    if($request->quantity >= $product->min_qty){
                        $object['quantity'] = $request->quantity;
                    }
                }else{
                    $object['quantity'] = $request->quantity;
                }
            }
            return $object;
        });
        $request->session()->put('posCart', $cart);

        return view('pos.cart');
    }

    //removes from Cart
    public function removeFromCart(Request $request)
    {
        if(Session::has('posCart')){
            $cart = Session::get('posCart', collect([]));
            $cart->forget($request->key);
            Session::put('posCart', $cart);
        }

        return view('pos.cart');
    }

    //Shipping Address for admin
    public function getShippingAddress(Request $request){
        $user_id = $request->id;
        if($user_id == null || $user_id == ''){
            return view('pos.guest_shipping_address');
        }
        else{
            $order = Order::where('guest_id',$user_id)->first();
            if($order != null){
                $order_shipping_address = json_decode($order->shipping_address);
                return view('pos.guest_shipping_address',compact('order_shipping_address'));
            }
            else{
                return view('pos.shipping_address', compact('user_id'));
            }
        }
    }

    //Shipping Address for seller
    public function getShippingAddressForSeller(Request $request){
        $user_id = $request->id;
        if($user_id == null || $user_id == ''){
            return view('pos.frontend.seller.pos.guest_shipping_address');
        }
        else{
            return view('pos.frontend.seller.pos.shipping_address', compact('user_id'));
        }
    }

    //set Discount
    public function setDiscount(Request $request){
        if($request->discount >= 0){
            Session::put('pos_discount', $request->discount);
        }
        return view('pos.cart');
    }

    //set Shipping Cost
    public function setShipping(Request $request){
        if($request->shipping != null){
            Session::put('shipping', $request->shipping);
        }
        return view('pos.cart');
    }

    //order place
    public function order_store(Request $request)
    {
        if(Session::has('posCart') && count(Session::get('posCart')) > 0){
            $order = new Order;
            $name = '';
            $email = '';
            $address = '';
            $country = '';
            $city = '';
            $area = '';
            $postal_code = '';
            $phone = '';

            if ($request->user_id == null) {
                $order->guest_id    = mt_rand(100000, 999999);
                $name               = $request->name;
                $email              = $request->email;
                $address            = $request->address;
                $country            = $request->country;
                $state              = $request->state;
                $city               = $request->city;
                $area               = $request->area;
                $postal_code        = $request->postal_code;
                $phone              = $request->phone;
            }
            else {
                $order->user_id = $request->user_id;
                $user   = User::findOrFail($request->user_id);
                $name   = $user->name;
                $email  = $user->email;

                if($request->shipping_address != null){
                    $address_data   = Address::findOrFail($request->shipping_address);
                    $address        = $address_data->address;
                    $country        = $address_data->country->name;
                    $state          = $address_data->state->name;
                    $city           = $address_data->city->name;
                    $area           = $address_data->area->name;
                    $postal_code    = $address_data->postal_code;
                    $phone          = $address_data->phone;
                }
            }

            $data['name']           = $name;
            $data['email']          = $email;
            $data['address']        = $address;
            $data['country']        = $country;
            $data['state']          = $state;
            $data['city']           = $city;
            $data['area']           = $area;
            $data['postal_code']    = $postal_code;
            $data['phone']          = $phone;

            $order->shipping_address = json_encode($data);

            $order->payment_type = $request->payment_type;
            $order->delivery_viewed = '0';
            $order->payment_status_viewed = '0';
            $order->code = date('Ymd-His').rand(10,99);
            $order->date = strtotime('now');
            $order->payment_status = 'paid';
            $order->payment_details = $request->payment_type;

            if($order->save()){
                $subtotal = 0;
                $tax = 0;
                $shipping = 0;
                foreach (Session::get('posCart') as $key => $cartItem){
                    $product = Product::find($cartItem['id']);

                    $subtotal += $cartItem['price']*$cartItem['quantity'];
                    $tax += $cartItem['tax']*$cartItem['quantity'];

                    $product_variation = $cartItem['variant'];

                    if($product_variation != null){
                        $product_stock = $product->stocks->where('variant', $product_variation)->first();
                        if($cartItem['quantity'] > $product_stock->qty){
                            $order->delete();
                            return 0;
                        }
                        else {
                            $product_stock->qty -= $cartItem['quantity'];
                            $product_stock->save();
                        }
                    }
                    else {
                        if ($cartItem['quantity'] > $product->current_stock) {
                            $order->delete();
                            return 0;
                        }
                        else {
                            $product->current_stock -= $cartItem['quantity'];
                            $product->save();
                        }
                    }

                    $order_detail = new OrderDetail;
                    $order_detail->order_id  =$order->id;
                    $order_detail->seller_id = $product->user_id;
                    $order_detail->product_id = $product->id;
                    $order_detail->payment_status = 'paid';
                    $order_detail->variation = $product_variation;
                    $order_detail->price = $cartItem['price'] * $cartItem['quantity'];
                    $order_detail->tax = $cartItem['tax'] * $cartItem['quantity'];
                    $order_detail->shipping_type = null;

                    if (Session::get('shipping', 0) == 0){
                        $order_detail->shipping_cost = 0;
                    }
                    else {
                        if($cartItem['shipping'] == null){
                            $order_detail->shipping_cost = 0;
                        }
                        else {
                            $order_detail->shipping_cost = $cartItem['shipping'];
                            $shipping += $cartItem['shipping'];
                        }
                    }

                    $order_detail->quantity = $cartItem['quantity'];
                    $order_detail->save();

                    $product->num_of_sale++;
                    $product->save();
                }

                $order->grand_total = $subtotal + $tax + $shipping;

                if(Session::has('pos_discount')){
                    $order->grand_total -= Session::get('pos_discount');
                    $order->coupon_discount = Session::get('pos_discount');
                }

                $order->save();

                $array['view'] = 'emails.invoice';
                $array['subject'] = 'Your order has been placed - '.$order->code;
                $array['from'] = env('MAIL_USERNAME');
                $array['order'] = $order;

                $admin_products = array();
                $seller_products = array();
                foreach ($order->orderDetails as $key => $orderDetail){
                    if($orderDetail->product->added_by == 'admin'){
                        array_push($admin_products, $orderDetail->product->id);
                    }
                    else{
                        $product_ids = array();
                        if(array_key_exists($orderDetail->product->user_id, $seller_products)){
                            $product_ids = $seller_products[$orderDetail->product->user_id];
                        }
                        array_push($product_ids, $orderDetail->product->id);
                        $seller_products[$orderDetail->product->user_id] = $product_ids;
                    }
                }

                foreach($seller_products as $key => $seller_product){
                    try {
                        Mail::to(\App\Models\User::find($key)->email)->queue(new InvoiceEmailManager($array));
                    } catch (\Exception $e) {

                    }
                }

                //sends email to customer with the invoice pdf attached
                if(env('MAIL_USERNAME') != null){
                    try {
                        Mail::to($request->session()->get('pos_shipping_info')['email'])->queue(new InvoiceEmailManager($array));
                        Mail::to(User::where('user_type', 'admin')->first()->email)->queue(new InvoiceEmailManager($array));
                    } catch (\Exception $e) {

                    }
                }

                if($request->user_id != NULL){
                    if (\App\Models\Addon::where('unique_identifier', 'club_point')->first() != null && \App\Models\Addon::where('unique_identifier', 'club_point')->first()->activated) {
                        $clubpointController = new ClubPointController;
                        $clubpointController->processClubPoints($order);
                    }
                }

                if (BusinessSetting::where('type', 'category_wise_commission')->first()->value != 1) {
                    $commission_percentage = BusinessSetting::where('type', 'vendor_commission')->first()->value;
                    foreach ($order->orderDetails as $key => $orderDetail) {
                        $orderDetail->payment_status = 'paid';
                        $orderDetail->save();
                        if($orderDetail->product->user->user_type == 'seller'){
                            $seller = $orderDetail->product->user->seller;
                            $seller->admin_to_pay = $seller->admin_to_pay - ($orderDetail->price*$commission_percentage)/100;
                            $seller->save();
                        }
                    }
                }
                else{
                    foreach ($order->orderDetails as $key => $orderDetail) {
                        $orderDetail->payment_status = 'paid';
                        $orderDetail->save();
                        if($orderDetail->product->user->user_type == 'seller'){
                            if(isset($orderDetail->product->category->commision_rate)){
                            $commission_percentage = $orderDetail->product->category->commision_rate;
                            $seller = $orderDetail->product->user->seller;
                            $seller->admin_to_pay = $seller->admin_to_pay - ($orderDetail->price*$commission_percentage)/100;
                            $seller->save();
                            }
                        }
                    }
                }

                $order->commission_calculated = 1;
                $order->save();

                $request->session()->put('order_id', $order->id);

                Session::forget('pos_shipping_info');
                Session::forget('shipping');
                Session::forget('pos_discount');
                Session::forget('posCart');
                return 1;
            }
            else {
                return 0;
            }
        }
        return 0;
    }

    public function pos_activation()
    {
        $pos_activation = BusinessSetting::where('type', 'pos_activation_for_seller')->first();
        return view('pos.pos_activation', compact('pos_activation'));
    }

    public function edit($id, Request $request)
    {
        $request->session()->forget('posCart');
        $request->session()->forget('shippingAddress');
        $order = Order::findOrFail($id);
        
        if(count($order->orderDetails) < 1){
            flash(translate('No product found in this order'))->error();
            return redirect()->back();
        }
        
        foreach ($order->orderDetails as $orderDetail) {
            // Prepare the data for the request
            $data = [
                'product_id' => $orderDetail->product_id,
                'variant' => $orderDetail->variantion,
                'quantity' => $orderDetail->quantity,
                'price' => $orderDetail->price/ $orderDetail->quantity,
                'tax' => $orderDetail->tax,
                'shipping' => $orderDetail->shipping_cost,
            ];
        
            $request->replace($data); // Injecting the data into the request object
        
            $this->updatePosCart($request); // Calling the method to update the posCart session
        }
        
        $order_shipping_address = json_decode($order->shipping_address);
        $request->session()->put('shippingAddress', $order_shipping_address);
        $delivery_boys = User::where('city', $order_shipping_address->city)->where('user_type', 'delivery_boy')->get();
        $order->viewed = 1;
        $order->save();
        $edit = true;

        return view('pos.edit', compact('edit', 'order', 'order_shipping_address', 'delivery_boys'));
    }

    public function updatePosCart(Request $request)
    {
        $product = Product::find($request->product_id);

        // Prepare the data you want to store in the session
        $data = array();
        $data['id'] = $product->id;
        $data['variant'] = $request->variant;
        $data['quantity'] = $request->quantity;
        $data['price'] = $request->price;  // Assuming price is passed in the request
        $data['tax'] = $request->tax;      // Assuming tax is passed in the request
        $data['shipping'] = $request->shipping;  // Assuming shipping cost is passed in the request

        // Check if the 'posCart' session exists
        if($request->session()->has('posCart')){
            $cart = collect();

            // Iterate through existing items in the 'posCart'
            foreach ($request->session()->get('posCart') as $key => $cartItem){
                if($cartItem['id'] == $request->product_id){
                    if($cartItem['variant'] == $request->variant){
                        // Update the quantity or any other details if needed
                        $cartItem['quantity'] = $request->quantity;
                        $cartItem['price'] = $request->price;
                        $cartItem['tax'] = $request->tax;
                        $cartItem['shipping'] = $request->shipping;
                    }
                }
                $cart->push($cartItem);
            }

            // If the item is not found in the cart, add it as a new item
            if (!$cart->contains('id', $request->product_id)) {
                $cart->push($data);
            }

            // Update the session with the new cart data
            $request->session()->put('posCart', $cart);
        } 
        else {
            // If 'posCart' doesn't exist, create a new session with the item
            $cart = collect([$data]);
            $request->session()->put('posCart', $cart);

        }

        return response()->json(['status' => 'success', 'message' => 'Cart updated successfully']);
    }

    public function update(Request $request)
    {
        // Find the order by ID
    
        $order = Order::findOrFail($request->order_id);


        
        // Update basic order details
        $order->payment_type = $request->payment_type;

        $order->shipping_address = json_encode([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'country' => $request->country,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'phone' => $request->phone,
        ]);

        // Update order details for each item in the cart
        $subtotal = 0;
        $tax = 0;
        $shipping = 0;

        foreach (Session::get('posCart') as $key => $cartItem) {
            $orderDetail = OrderDetail::where('order_id', $order->id)
                                    ->where('product_id', $cartItem['id'])
                                    ->first();

            if (!$orderDetail) {
                $orderDetail = new OrderDetail;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $cartItem['id'];
            }

            $orderDetail->variation = $cartItem['variant'];
            $orderDetail->price = $cartItem['price'] * $cartItem['quantity'];
            $orderDetail->tax = $cartItem['tax'] * $cartItem['quantity'];
            $orderDetail->quantity = $cartItem['quantity'];

            $shipping_cost = isset($cartItem['shipping']) ? $cartItem['shipping'] : 0;
            $orderDetail->shipping_cost = $shipping_cost;
            $shipping += $shipping_cost;

            $orderDetail->save();

            $subtotal += $cartItem['price'] * $cartItem['quantity'];
            $tax += $cartItem['tax'] * $cartItem['quantity'];
        }

        // Update the order's total price
        $order->grand_total = $subtotal + $tax + $shipping;

        if (Session::has('pos_discount')) {
            $order->grand_total -= Session::get('pos_discount');
            $order->coupon_discount = Session::get('pos_discount');
        }

        // Save the order
        $order->save();

        // Clear sessions
        Session::forget('posCart');
        Session::forget('pos_discount');

        return 1;
    }
}
