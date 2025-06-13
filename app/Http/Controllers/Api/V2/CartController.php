<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ProductStock;
use App\Models\Principal;
class CartController extends Controller
{
    public function summary(Request $request)
    {
        $user = User::where('id',$request->user_id)->first();

        $items = $user->carts;
        if ($items->isEmpty()) {
            return response()->json([
                'sub_total' => format_price(0.00),
                'tax' => format_price(0.00),
                'shipping_cost' => format_price(0.00),
                'discount' => format_price(0.00),
                'grand_total' => format_price(0.00),
                'grand_total_value' => 0.00,
                'coupon_code' => "",
                'coupon_applied' => false,
            ]);
        }

        $sum = 0.00;
        $subtotal = 0.00;
        $tax = 0.00;

        foreach ($items as $cartItem) {
            $item_sum = ($cartItem->price + $cartItem->tax) * $cartItem->quantity
                + $cartItem->shipping_cost - $cartItem->discount;
            $sum += $item_sum;

            $subtotal += $cartItem->price * $cartItem->quantity;
            $tax += $cartItem->tax * $cartItem->quantity;
        }

        return response()->json([
            'sub_total' => format_price($subtotal),
            'tax' => format_price($tax),
            'shipping_cost' => format_price($items->sum('shipping_cost')),
            'discount' => format_price($items->sum('discount')),
            'grand_total' => format_price($sum),
            'grand_total_value' => convert_price($sum),
            'coupon_code' => $items[0]->coupon_code ?? '',
            'coupon_applied' => $items[0]->coupon_applied ?? false,
        ]);
    }
    // public function count($id)
    // {
    //     $user = User::where('id',$id)->first()
    //     // $items = $user->carts;

    //     return response()->json([
    //         'count' => sizeof($items),
    //         'status' => true,
    //     ]);
    // }



    public function getList(Request $request)
    {
        $carts = Cart::where('user_id', $request->user_id)->get();
        $currency_symbol = currency_symbol();
    
        $cartDetails = $carts->map(function ($cart) use ($currency_symbol) {
            $product = Product::find($cart->product_id);
            
            if ($product) {
                // Fetch principal name
                $principal = 'N/A';
                if (!empty($product->principle_id)) {
                    $principal = Principal::where('id', $product->principle_id)->value('name') ?? 'N/A';
                }
    
                return [
                    'cart_id' => $cart->id,
                    'quantity' => $cart->quantity,
                    'product' => [
                        'id' => $product->id,
                        'name' => $product->getTranslation('name'),
                        'brand_name' => $principal,
                        'item_code' => $product->item_code,
                        'thumbnail_image' => uploaded_asset($product->thumbnail_img),
                        'has_discount' => home_base_price($product, false) != home_discounted_base_price($product, false),
                        'discount' => "-" . discount_in_percentage($product) . "%",
                        'stroked_price' => home_base_price($product),
                        'main_price' => home_discounted_base_price($product),
                        'slug' => $product->slug,
                        'stock' => $product->current_stock,
                        'rating' => (double) $product->rating,
                        'sales' => (integer) $product->num_of_sale,
                      'variant' =>$cart->variation,

                    ],
                ];
            } else {
                return [
                    'cart_id' => $cart->id,
                    'quantity' => $cart->quantity,
                    'product' => null,
                ];
            }
        });
    
        if ($cartDetails->isNotEmpty()) {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => "Execution code successfully",
                "data" => $cartDetails
            ], 200);
        } else {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => "Cart is empty",
                "data" => $cartDetails
            ], 200);
        }
    }
    

    public function add(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $variant = $request->variant;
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
        if ($product->min_qty > $request->quantity) {

            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" =>translate("Minimum")." {$product->min_qty} ".translate("item(s) should be ordered")
                
            ], 200);
        }
        $stock = ProductStock::where('variant', $variant)->first()->qty + get_vendor_quantity($product, $variant);
        $cart_item = Cart::where('product_id', $request->id)->where("user_id",$request->user_id)->first();
        if($cart_item) {

            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => 'Already added this product' 
                
            ], 200);
        }
        $variant_string = $variant != null && $variant != "" ? translate("for")." ($variant)" : "";
        if ($stock < $request->quantity && $product->digital == 0) {
            if ($stock == 0) {
                return response()->json([
                    'RESULT' => "Succeed",
                    "STATUS_CODE" => "1",
                    "STATUS_MESSAGE" => "Stock out"
                    
                ], 200);
            } else {
                return response()->json([
                    'RESULT' => "Succeed",
                    "STATUS_CODE" => "1",
                    "STATUS_MESSAGE" => translate("Only") ." {$stock} ".translate("item(s) are available")." {$variant_string}"
                    
                ], 200);
            }
        }
        Cart::updateOrCreate([
            'user_id' => $request->user_id,
            'owner_id' => $product->user_id,
            'product_id' => $product->id,
            'address_id' => $request->address_id,
            'variation' => $variant
        ], [
            'price' => $price,
            'tax' => $tax,
            'shipping_cost' => 0,
            'quantity' => DB::raw("quantity + $request->quantity")
        ]);
        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Product added to cart successfully')
            
        ], 200);
     
    }

    public function changeQuantity(Request $request)
    {
        $cart = Cart::find($request->id);
        if ($cart != null) {
            if (ProductStock::where('variant', $cart->variation)->first()->qty >= $request->quantity) {
                $cart->update([
                    'quantity' => $request->quantity
                ]);

                return response()->json([
                        'RESULT' => "Succeed",
                        "STATUS_CODE" => "1",
                        "STATUS_MESSAGE" =>translate('Cart updated'),
                    ], 200);
            } else {
                return response()->json([
                    'RESULT' => "Succeed",
                    "STATUS_CODE" => "1",
                     'STATUS_MESSAGE' => translate('Maximum available quantity reached')], 200);
            }
        }

        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
             'STATUS_MESSAGE' => translate('Something went wrong')], 200);
    }

    public function process(Request $request)
    {
        $cart_ids = explode(",", $request->cart_ids);
        $cart_quantities = explode(",", $request->cart_quantities);

        if (!empty($cart_ids)) {
            $i = 0;
            foreach ($cart_ids as $cart_id) {
                $cart_item = Cart::where('id', $cart_id)->first();
                $product = Product::where('id', $cart_item->product_id)->first();

                if ($product->min_qty > $cart_quantities[$i]) {
                    return response()->json(['result' => false, 'message' => translate("Minimum")." {$product->min_qty} ".translate("item(s) should be ordered for")." {$product->name}"], 200);
                }

                $stock = $cart_item->product->stocks->where('variant', $cart_item->variation)->first()->qty + get_vendor_quantity($product, $cart_item->variation);
                $variant_string = $cart_item->variation != null && $cart_item->variation != "" ? " ($cart_item->variation)" : "";
                if ($stock >= $cart_quantities[$i] || $product->digital == 1) {
                    $cart_item->update([
                        'quantity' => $cart_quantities[$i]
                    ]);

                } else {
                    if ($stock == 0 ) {
                        return response()->json(['result' => false, 'message' => translate("No item is available for")." {$product->name}{$variant_string},".translate("remove this from cart")], 200);
                    } else {
                        return response()->json(['result' => false, 'message' => translate("Only")." {$stock} ".translate("item(s) are available for")." {$product->name}{$variant_string}"], 200);
                    }

                }

                $i++;
            }

            return response()->json(['result' => true, 'message' => translate('Cart updated')], 200);

        } else {
            return response()->json(['result' => false, 'message' => translate('Cart is empty')], 200);
        }


    }

    public function delete($id)
    {
        $cartItem = Cart::find($id);

        if ($cartItem) {
            $cartItem->delete();
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                'STATUS_MESSAGE' => 'Product successfully removed from your cart'
            ], 200);
        }

        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            'message' => 'Product not found in the cart'
        ], 404);
    }
}
