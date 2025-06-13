<?php


namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\CheckoutOrderDetailCollection;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Models\Address;
use App\Models\Conversion;
use App\Models\Order;
use App\Models\Division;

use App\Models\Carrier;
use App\Models\City;
use App\Models\Shop;
use App\Models\CombinedOrder;
use App\Models\DepoModel;
use App\Models\ProductStock;
use App\Models\OrderDetail;
use App\Http\Resources\V2\PurchaseHistoryMiniCollection;
use Illuminate\Support\Facades\DB;

class CheckoutController
{
    // public function checkout(Request $request)
    // {
    //     // Validate user existence
    //     $user = User::where('id', $request->user_id)->first();

    //     if (!$user) {
    //         return [
    //             'RESULT' => "Succeeded",
    //             "STATUS_CODE" => "1",
    //             "STATUS_MESSAGE" => "User not found"
    //         ];
    //     }

    //     // Extract products from the request
    //     $requestedProducts = $request->products;

    //     if (empty($requestedProducts)) {
    //         return [
    //             'RESULT' => "Succeeded",
    //             "STATUS_CODE" => "1",
    //             "STATUS_MESSAGE" => "No products provided in the request"
    //         ];
    //     }
    //     // Validate product IDs and variants using the product_stock table
    //     // foreach ($requestedProducts as $product) {
    //     //     $productStock = ProductStock::where('product_id', $product['id'])
    //     //                                 ->where('variant', $product['variant'])
    //     //                                 ->first();
    //     //                                 dd($productStock);
    //     //     if ($productStock != ni) 
    //     //     {

    //     //         return [
    //     //             'RESULT' => "Failed",
    //     //             "STATUS_CODE" => "0",
    //     //             "STATUS_MESSAGE" => "Invalid product or variant in stock: " . $product['id'] . " (" . $product['variant'] . ")"
    //     //         ];
    //     //     }
    //     // }

    //     // Get user's cart items
    //     $carts = Cart::where('user_id', $user->id)->get();
    //     if($request->has('address_id')){
    //         foreach ($carts as $cart) {
    //             $cart->update([
    //                 'address_id' => $request->address_id,
    //             ]);
    //         }
    //     }

    //     if ($carts->isEmpty()) {
    //         return [
    //             'RESULT' => "Succeeded",
    //             "STATUS_CODE" => "1",
    //             "STATUS_MESSAGE" => "Your cart is empty"
    //         ];
    //     }

    //     // Process the checkout flow
    //     $address = $this->prepareShippingAddress($carts, $user);
    //     $combined_order = $this->createCombinedOrder($user, $address);
    //     $seller_products = $this->groupProductsBySeller($carts);

    //     foreach ($seller_products as $owner_id => $seller_product) {
    //         $seller_productsnew = $this->groupProductsByType($seller_product, $owner_id);
    //         foreach ($seller_productsnew as $seller_productnew) {
    //             $result = $this->createIndividualOrder($request, $combined_order, $seller_productnew, false, $user, $owner_id);
    //             if ($result['status'] == false) {
    //                 return [
    //                     'RESULT' => "Succeeded",
    //                     "STATUS_CODE" => "1",
    //                     "STATUS_MESSAGE" => $result['message']
    //                 ];
    //             }
    //         }
    //     }

    //     // Clean up cart after checkout
    //     Cart::where('user_id', $user->id)->delete();

    //     // Log conversion
    //     Conversion::create([
    //         'user_id' => $user->id,
    //         'order_id' => $combined_order->id,
    //     ]);

    //     return [
    //         'RESULT' => "Succeed",
    //         "STATUS_CODE" => "1",
    //         "STATUS_MESSAGE" => "Execution was successful. You can proceed",
    //         'order_id' => $combined_order->id
    //     ];
    // }

    // public function summary($user_id){
    //     $sub_total = 0;
    //     $tax = 0;
    //     $shipping = 0;
    //     $discount = 0;
    //     $net_total = 0;

    //     $carts = Cart::where('user_id', $user_id)->get();
    //     if(count($carts) > 0){
    //         foreach ($carts as $key => $cart) {
    //             if(get_setting('shipping_type') == 'division_wise_shipping'){
    //                 $cart->update(['shipping_cost' => getShippingCost($carts, $key)]);
    //             }    
    //             $product = Product::find($cart->product_id);
    //             $sub_total += cart_product_price($cart, $product, false, false) * $cart->quantity;
    //             $tax +=  cart_product_tax($cart, $product, false) * $cart->quantity;
    //             $shipping += $cart->shipping_cost;
    //             $discount += 0;
    //         }

    //         $net_total  = $sub_total + $tax + $shipping - $discount;


    //         return [
    //             'RESULT' => "Succeeded",
    //             "STATUS_CODE" => "1",
    //             "STATUS_MESSAGE" => "Checkout Summary",
    //             "Data" => [
    //                 'subtotal' => single_price($sub_total),
    //                 'tax' => single_price($tax),
    //                 'shipping' => single_price($shipping),
    //                 'discount' => single_price($discount),
    //                 'net_total' => single_price($net_total),
    //             ]
    //         ];
    //     }
    //     else{
    //         return [
    //             'RESULT' => "Succeeded",
    //             "STATUS_CODE" => "1",
    //             "STATUS_MESSAGE" => "Your cart is empty"
    //         ];
    //     }
    // } 

    public function summary(Request $request)
    {
        // Initialize variables
        $sub_total = 0;
        $tax = 0;
        $shipping = 0;
        $discount = 0;
        $net_total = 0;
    
        $products = $request->products;
    
        // Check if there are products in the cart
        if (is_array($products) && count($products) > 0) {
            foreach ($products as $key => $cart) {
                // Map the id to product_id for compatibility
                $cart['product_id'] = $cart['id'];
                unset($cart['id']); // Remove original id to avoid confusion
    
                // Fetch the product
                $product = Product::find($cart['product_id']);
    
                if ($product) {
                    // Map "variant" from the input to "variation" for compatibility
                    $cart['variation'] = $cart['variant'] ?? null;
    
                    // Calculate product price
                    $product_price = cart_product_price($cart, $product, false, false); // Get unformatted price without tax
    
                    // Update subtotal
                    $sub_total += $product_price * $cart['quantity'];
    
                    // Calculate tax (if applicable)
                    $product_tax = cart_product_price($cart, $product, false, true) - $product_price;
                    $tax += $product_tax * $cart['quantity'];
    
                    // Calculate shipping cost
                    $shipping += $this->getShipping($products, $key, $cart['carrier'] ?? null);
    
                    // Discount is already handled in cart_product_price; no additional calculation here
                }
            }
    
            // Calculate net total
            $net_total = $sub_total + $tax + $shipping - $discount;
    
            return [
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => "Summary calculated successfully",
                "data" => [
                    'sub_total' => $sub_total,
                    'tax' => $tax,
                    'shipping' => $shipping,
                    'discount' => $discount, // Add discount logic if needed
                    'net_total' => $net_total,
                ]
            ];
        } else {
            // Return empty cart response
            return [
                'RESULT' => "Failed",
                "STATUS_CODE" => "0",
                "STATUS_MESSAGE" => "Your cart is empty"
            ];
        }
    }
    
    public function getShipping($carts, $index, $carrier = '')
    {
        $shipping_type = get_setting('shipping_type');
        $admin_products = array();
        $seller_products = array();
        $admin_product_total_weight = 0;
        $admin_product_total_price = 0;
        $seller_product_total_weight = array();
        $seller_product_total_price = array();
    
        
    
        $cartItem = $carts[$index];
        $product = Product::find($cartItem['id']);
    
        if ($product->digital == 1) {
            return 0;
        }
    
        foreach ($carts as $key => $cart_item) {
            $item_product = Product::find($cart_item['id']);
            if ($item_product->added_by == 'SuperAdmin') {
                array_push($admin_products, $cart_item['id']);
    
                // For carrier wise shipping
                if ($shipping_type == 'carrier_wise_shipping') {
                    $admin_product_total_weight += ($item_product->weight * $cart_item['quantity']);
                    $admin_product_total_price += (cart_product_price($cart_item, $item_product, false, false) * $cart_item['quantity']);
                }
            } else {
                $product_ids = array();
                $weight = 0;
                $price = 0;
                if (isset($seller_products[$item_product->user_id])) {
                    $product_ids = $seller_products[$item_product->user_id];
    
                    // For carrier wise shipping
                    if ($shipping_type == 'carrier_wise_shipping') {
                        $weight += $seller_product_total_weight[$item_product->user_id];
                        $price += $seller_product_total_price[$item_product->user_id];
                    }
                }
    
                array_push($product_ids, $cart_item['product_id']);
                $seller_products[$item_product->user_id] = $product_ids;
    
                // For carrier wise shipping
                if ($shipping_type == 'carrier_wise_shipping') {
                    $weight += ($item_product->weight * $cart_item['quantity']);
                    $seller_product_total_weight[$item_product->user_id] = $weight;
    
                    $price += (cart_product_price($cart_item, $item_product, false, false) * $cart_item['quantity']);
                    $seller_product_total_price[$item_product->user_id] = $price;
                }
            }
        }
    
        if ($shipping_type == 'flat_rate') {
            return get_setting('flat_rate_shipping_cost') / count($carts);
        } elseif ($shipping_type == 'seller_wise_shipping') {
            if ($product->added_by == 'SuperAdmin') {
                return get_setting('shipping_cost_admin') / count($admin_products);
            } else {
                return Shop::where('user_id', $product->user_id)->first()->shipping_cost / count($seller_products[$product->user_id]);
            }
        } elseif ($shipping_type == 'area_wise_shipping') {
            $shipping_info = Address::where('id', $carts[0]['address_id'])->first();
            $city = City::where('id', $shipping_info->city_id)->first();
            if ($city != null) {
                if ($product->added_by == 'SuperAdmin') {
                    return $city->cost / count($admin_products);
                } else {
                    return $city->cost / count($seller_products[$product->user_id]);
                }
            }
            return 0;
        } elseif ($shipping_type == 'carrier_wise_shipping') { // carrier wise shipping
            $user_zone = Address::where('id', $carts[0]['address_id'])->first()->country->zone_id;
            if ($carrier == null || $user_zone == 0) {
                return 0;
            }
    
            $carrier = Carrier::find($carrier);
            if ($carrier->carrier_ranges->first()) {
                $carrier_billing_type   = $carrier->carrier_ranges->first()->billing_type;
                if ($product->added_by == 'SuperAdmin') {
                    $itemsWeightOrPrice = $carrier_billing_type == 'weight_based' ? $admin_product_total_weight : $admin_product_total_price;
                } else {
                    $itemsWeightOrPrice = $carrier_billing_type == 'weight_based' ? $seller_product_total_weight[$product->user_id] : $seller_product_total_price[$product->user_id];
                }
            }
    
            foreach ($carrier->carrier_ranges as $carrier_range) {
                if ($itemsWeightOrPrice >= $carrier_range->delimiter1 && $itemsWeightOrPrice < $carrier_range->delimiter2) {
                    $carrier_price = $carrier_range->carrier_range_prices->where('zone_id', $user_zone)->first()->price;
                    return $product->added_by == 'SuperAdmin' ? ($carrier_price / count($admin_products)) : ($carrier_price / count($seller_products[$product->user_id]));
                }
            }
            return 0;
        } 
        elseif ($shipping_type == 'division_wise_shipping') { // carrier wise shipping
            // Extract product IDs from the carts array
            $prodIds = array_column($carts, 'id');
        
            // Fetch division IDs for the products
            $prodDivIds = Product::whereIn('id', $prodIds)->pluck('division_id')->toArray();
        
            // Fetch delivery charges for the divisions
            $divCharges = Division::whereIn('id', $prodDivIds)->pluck('delivery_charges')->toArray();
        
            // Calculate total shipping based on division charges
            if (count($divCharges) > 1) {
                $totalShip = max($divCharges);
            } elseif (count($divCharges) == 0) {
                $totalShip = 0;
            } else {
                $totalShip = $divCharges[0];
            }
        
            return $totalShip / count($carts);
        }
        
        else {
            if ($product->is_quantity_multiplied && ($shipping_type == 'product_wise_shipping')) {
                return  $product->shipping_cost * $cartItem['quantity'];
            }
            return $product->shipping_cost;
        }
    }

    public function checkout(Request $request)
    {

        // Validate user existence
        $user = User::where('id', $request->user_id)->first();

        if ($user == null) {
            return [
                'RESULT' => "Succeeded",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => "User not found"
            ];
        }

        // $requestedProducts = $request->products;
        // if (count($requestedProducts) == 0) {
        //     return [
        //         'RESULT' => "Succeeded",
        //         "STATUS_CODE" => "1",
        //         "STATUS_MESSAGE" => "No products provided in the request"
        //     ];
        // }


        
        $products = $request->products;
        foreach($products as $product){
            $products = $this->cartcreate($product, $user->id,$request->address_id);
        }

        $carts = Cart::where('user_id', $user->id)->get();
        if ($carts->isEmpty()) {
            return [
                'RESULT' => "Succeeded",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => "Your cart is empty"
            ];
        }
        
        if($request->has('address_id')){
            foreach ($carts as $key => $cart) {
                $cart->update(['address_id' => $request->address_id]);
                if(get_setting('shipping_type') == 'division_wise_shipping'){
                    $cart->update(['shipping_cost' => getShippingCost($carts, $key)]);
                }    
            }
        }
       
        $checkingCityAvailability = true;
        foreach ($carts as $key => $cartItem) {
            if($cartItem->product->delivery != null && $cartItem->product->delivery != '1122'){
                $user_address = Address::where('id', $request->address_id)->first();
                if($cartItem->product->delivery ==  '1118' && in_array($user_address->city_id,['1','1117','1630','1886'])){
                    $checkingCityAvailability = false;
                    break;                    
                }
                else if($cartItem->product->delivery !=  '1118'){
                    $cities = explode(',',$cartItem->product->delivery);
                    if(!in_array($user_address->city_id,$cities)){
                        $checkingCityAvailability = false;
                        break;                                            
                    }
                }
            }            
        }
        if(!$checkingCityAvailability){
            return [
                'RESULT' => "Succeeded",
                "STATUS_CODE" => "0",
                "STATUS_MESSAGE" => "Your cart contains some items that cannot shipped in your provided city"
            ];
        }

        $orderService = new \App\Services\OrderService;
        $checkResult = $orderService->checkBrandCappingConstraint($user);
        if(!$checkResult['status']){            
            return [
                'RESULT' => "Succeeded",
                "STATUS_CODE" => "0",
                "STATUS_MESSAGE" => $checkResult['message'],
            ];
        }

        // Process the checkout flow
        $address = $this->prepareShippingAddress($carts, $user);
        $combined_order = $this->createCombinedOrder($user, $address);
        $seller_products = $this->groupProductsBySeller($carts);

        foreach ($seller_products as $owner_id => $seller_product) {
            $seller_productsnew = $this->groupProductsByType($seller_product, $owner_id);
            foreach ($seller_productsnew as $seller_productnew) {
                $result = $this->createIndividualOrder($request, $combined_order, $seller_productnew, false, $user, $owner_id);
                if ($result['status'] == false) {
                    return [
                        'RESULT' => "Succeeded",
                        "STATUS_CODE" => "1",
                        "STATUS_MESSAGE" => $result['message']
                    ];
                }
            }
        }

        // Clean up cart after checkout
        Cart::where('user_id', $user->id)->delete();

        // Log conversion
        Conversion::create([
            'user_id' => $user->id,
            'order_id' => $combined_order->id,
        ]);

        return [
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => "Execution was successful. You can proceed",
            'order_id' => $combined_order->id
        ];
    }

    public function cartcreate($prod,$user,$addressid)
    {
        $product = Product::findOrFail($prod['id']);
        
        $variant = $prod['variant'];
        $tax = 0;
       
        if ($variant == '')
            $price = $product->unit_price;
        else {
            $product_stock = ProductStock::where('variant', $variant)->first();
            $price = $product_stock->price;
        }
        //discount calculation based on flash deal and regular discount
        //calculation of taxes
        $discount_applicable = false;

        if ($product->discount_start_date == null) {
            $discount_applicable = true;
        }
        elseif (strtotime(date('d-m-Y H:i:s')) >= $product->discount_start_date &&
            strtotime(date('d-m-Y H:i:s')) <= $product->discount_end_date) {
            $discount_applicable = true;
        }

        if ($discount_applicable) {
            if($product->discount_type == 'percent'){
                $price -= ($price*$product->discount)/100;
            }
            elseif($product->discount_type == 'amount'){
                $price -= $product->discount;
            }
        }
        foreach ($product->taxes as $product_tax) {
            if ($product_tax->tax_type == 'percent') {
                $tax += ($price * $product_tax->tax) / 100;
            } elseif ($product_tax->tax_type == 'amount') {
                $tax += $product_tax->tax;
            }
        }
        if ($product->min_qty > $prod['quantity']) {

            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" =>translate("Minimum")." {$product->min_qty} ".translate("item(s) should be ordered")
                
            ], 200);
        }
        $stock = ProductStock::where('variant', $variant)->first()->qty + get_vendor_quantity($product, $variant);
        $cart_item = Cart::where('product_id', $prod['id'])->where("user_id",$user)->first();
        if($cart_item) {

            return response()->json([
                'RESULT' => "Succeeded",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => 'Already added this product' 
                
            ], 200);
        }

        $variant_string = $variant != null && $variant != "" ? translate("for")." ($variant)" : "";
        if ($stock < $prod['quantity'] && $product->digital == 0) {
            if ($stock == 0) {
                return response()->json([
                    'RESULT' => "Succeeded",
                    "STATUS_CODE" => "0",
                    "STATUS_MESSAGE" => "Stock out"
                    
                ], 200);
            } 
            else {
                return response()->json([
                    'RESULT' => "Succeeded",
                    "STATUS_CODE" => "1",
                    "STATUS_MESSAGE" => translate("Only") ." {$stock} ".translate("item(s) are available")." {$variant_string}"
                    
                ], 200);
            }
        }
        Cart::updateOrCreate(
            [
                'user_id' => $user,
                'owner_id' => $product->user_id,
                'product_id' => $product->id,
                'address_id' => $addressid,
                'variation' => $variant,
            ],
            [
                'price' => $price,
                'tax' => $tax,
                'shipping_cost' => 0,
                'quantity' => DB::raw("quantity + " . $prod['quantity']),
            ]
        );
        
        return response()->json([
            'RESULT' => "Succeeded",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Product added to cart successfully'),
        ], 200);
        
     
    }


    // Prepare the shipping address details
    public function prepareShippingAddress($cartItems, User $user)
    {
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
            if (isset($address->area_id) && $address->area_id != '') {
                $depot =  DepoModel::where('area', $address->area_id)->first();
            }
            if (!$depot) {
                $depot =  DepoModel::where('city_id', $address->city_id)->first();
            }

            if ($depot) {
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

    public function createCombinedOrder(User $user, $shippingAddress)
    {
        $combined_order = new CombinedOrder;
        $combined_order->user_id = $user->id;
        $combined_order->shipping_address = json_encode($shippingAddress);
        $combined_order->save();

        return $combined_order;
    }

    public function groupProductsBySeller($cartItems)
    {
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

    public function groupProductsByType($products, $owner_id)
    {

        $seller_products = array();
        foreach ($products as $cartItem) {
            $product_ids = array();
            $product_for_prescription = array();
            $telecom_product = array();
            $product = Product::find($cartItem['product_id']);
            if (isset($seller_products[$product->user_id])) {
                $product_ids = $seller_products[$product->user_id];
            }
            if (isset($product->prescription_needed) && $product->prescription_needed == 1) {
                array_push($product_for_prescription, $cartItem);
                $seller_products['prescription_needed'] = $product_for_prescription;
            } else {
                if (isset($product->category->id) && $product->category->id == 163) {
                    array_push($telecom_product, $cartItem);
                    $seller_products['telecom_product'] = $telecom_product;
                } else {
                    array_push($product_ids, $cartItem);
                    $seller_products[$product->user_id] = $product_ids;
                }
            }
        }
        return $seller_products;
    }

    public function createIndividualOrder(Request $request, CombinedOrder $combinedOrder, $seller_product, $set_paid, User $user, $owner_id)
    {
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
            } else {
                if ($product->digital != 1) {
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
            if (!is_null($cartItem['file_id'])) {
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

    public function createNewOrder($combinedOrder, $request)
    {
        $order = new Order;
        $order->combined_order_id = $combinedOrder->id;
        $order->user_id = $request->user_id;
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

    public function getbankcharges($request, $subtotal = 0)
    {
        if (isset($request->payment_option) && $request->payment_option == 'bank_transfer' && $subtotal != 0) {
            return $subtotal / 10;
        } else {
            return 0;
        }
    }

    public function checkMinimumOrderAmount(User $user)
    {
        $subtotal = 0;
        foreach (Cart::where('user_id', $user->id)->get() as $key => $cartItem) {
            $product   = Product::find($cartItem['product_id']);
            $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
        }
        if ($subtotal < get_setting('minimum_order_amount')) {
            return false;
        }

        return true;
    }

    public function apply_coupon_code(Request $request)
    {

        $coupon = Coupon::where('code', $request->coupon_code)->first();
        $cart_items = Cart::where('user_id', auth()->user()->id)->where('owner_id', $coupon->user_id)->get();
        $coupon_discount = 0;
        if ($cart_items->isEmpty()) {
            return response()->json([
                'result' => false,
                'message' => translate('This coupon is not applicable to your cart products!')
            ]);
        }

        if ($coupon == null) {
            return response()->json([
                'result' => false,
                'message' => translate('Invalid coupon code!')
            ]);
        }

        $in_range = strtotime(date('d-m-Y')) >= $coupon->start_date && strtotime(date('d-m-Y')) <= $coupon->end_date;

        if (!$in_range) {
            return response()->json([
                'result' => false,
                'message' => translate('Coupon expired!')
            ]);
        }

        $is_used = CouponUsage::where('user_id', auth()->user()->id)->where('coupon_id', $coupon->id)->first() != null;

        if ($is_used) {
            return response()->json([
                'result' => false,
                'message' => translate('You already used this coupon!')
            ]);
        }


        $coupon_details = json_decode($coupon->details);


        if ($coupon->type == 'cart_base') {
            $subtotal = 0;
            $tax = 0;
            $shipping = 0;
            foreach ($cart_items as $key => $cartItem) {
                $product = Product::find($cartItem['product_id']);
                $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem['quantity'];
                $tax += cart_product_tax($cartItem, $product, false) * $cartItem['quantity'];
                $shipping += $cartItem['shipping'] * $cartItem['quantity'];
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

            foreach ($cart_items as $key => $cartItem) {
                $product = Product::find($cartItem['product_id']);
                foreach ($coupon_details as $key => $coupon_detail) {
                    if ($coupon_detail->product_id == $cartItem['product_id']) {
                        if ($coupon->discount_type == 'percent') {
                            $coupon_discount += cart_product_price($cartItem, $product, false, false) * $coupon->discount / 100;
                        } elseif ($coupon->discount_type == 'amount') {
                            $coupon_discount += $coupon->discount;
                        }
                    }
                }
            }
        }

        if ($coupon_discount > 0) {
            Cart::where('user_id', auth()->user()->id)->update([
                'discount' => $coupon_discount / count($cart_items),
                'coupon_code' => $request->coupon_code,
                'coupon_applied' => 1
            ]);

            return response()->json([
                'result' => true,
                'message' => translate('Coupon Applied')
            ]);
        } else {
            return response()->json([
                'result' => false,
                'message' => translate('This coupon is not applicable to your cart products!')
            ]);
        }
    }


    public function remove_coupon_code(Request $request)
    {
        Cart::where('user_id', auth()->user()->id)->update([
            'discount' => 0.00,
            'coupon_code' => "",
            'coupon_applied' => 0
        ]);

        return response()->json([
            'result' => true,
            'message' => translate('Coupon Removed')
        ]);
    }

    public function checkout_done($combined_order_id)
    {
        // $combined_order = CombinedOrder::findOrFail($combined_order_id);
        // $combined_order['shipping_address'] = json_decode($combined_order->shipping_address);
        // // Cart::where('user_id', $combined_order->user_id)->delete();
        // foreach ($combined_order->orders as $key => $order) {
        //     if ($key == 0) {
        //         $neworderbj = clone $order;
        //     } else {
        //         $neworderbj->grand_total += $order->grand_total;
        //         $neworderbj->orderdetail = $order->orderDetails;
        //     }
        // }
        // return $combined_order;
        return new CheckoutOrderDetailCollection(Order::with('orderDetails')->where('combined_order_id', $combined_order_id)->get());
    }
}
