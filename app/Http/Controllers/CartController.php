<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartPrescription;
use App\Models\Cart;
use App\Models\Product;
use Auth;
use Cookie;
use Illuminate\Http\Request;
use Session;

class CartController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user() != null) {
            $user_id = Auth::user()->id;
            if ($request->session()->get('temp_user_id')) {
                Cart::where('temp_user_id', $request->session()->get('temp_user_id'))->update(['user_id' => $user_id, 'temp_user_id' => null]);

                Session::forget('temp_user_id');
            }
            $carts = Cart::where('user_id', $user_id)->get();
        } else {
            $temp_user_id = $request->session()->get('temp_user_id');
            $carts = ($temp_user_id != null) ? Cart::where('temp_user_id', $temp_user_id)->get() : [];
        }
        return view('frontend.view_cart', compact('carts'));
    }

    public function showCartModal(Request $request)
    {
        $product = Product::find($request->id);
        return view('frontend.partials.addToCart', compact('product'));
    }

    public function showCartModalAuction(Request $request)
    {
        $product = Product::find($request->id);
        return view('auction.frontend.addToCartAuction', compact('product'));
    }

    public function addToCart(Request $request)
    {
        try {
            $product = Product::find($request->id);
            $data = [];
            if (auth()->user() != null) {
                $user_id = Auth::user()->id;
                $data['user_id'] = $user_id;
                $carts = Cart::where('user_id', $user_id)->get();
            } else {
                if ($request->session()->get('temp_user_id')) {
                    $temp_user_id = $request->session()->get('temp_user_id');
                } else {
                    $temp_user_id = bin2hex(random_bytes(10));
                    $request->session()->put('temp_user_id', $temp_user_id);
                }
                $data['temp_user_id'] = $temp_user_id;
                $carts = Cart::where('temp_user_id', $temp_user_id)->get();
            }

            $data['product_id'] = $product->id;

            $str = '';
            $tax = 0;

            if ($product->auction_product == 0) {
                if ($product->digital != 1 && $request->quantity < $product->min_qty) {
                    return ['status' => 0, 'cart_count' => count($carts), 'modal_view' => view('frontend.partials.minQtyNotSatisfied', ['min_qty' => $product->min_qty])->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
                }

                //check the color enabled or disabled for the product
                if ($request->has('color')) {
                    $str = $request['color'];
                }

                if ($product->digital != 1) {
                    //Gets all the choice values of customer choice option and generate a string like Black-S-Cotton
                    foreach (json_decode(Product::find($request->id)->choice_options) as $key => $choice) {
                        if ($str != null) {
                            $str .= '-' . str_replace(' ', '', $request['attribute_id_' . $choice->attribute_id]);
                        } else {
                            $str .= str_replace(' ', '', $request['attribute_id_' . $choice->attribute_id]);
                        }
                    }
                }

                $data['variation'] = $str;

                $product_stock = $product->stocks->where('variant', $str)->first();
                $price = $product_stock->price;

                if ($product->wholesale_product) {
                    $wholesalePrice = $product_stock->wholesalePrices->where('min_qty', '<=', $request->quantity)->where('max_qty', '>=', $request->quantity)->first();
                    if ($wholesalePrice) {
                        $price = $wholesalePrice->price;
                    }
                }

                $quantity = $product_stock->qty + get_vendor_quantity($product, $data['variation']);
                if ($quantity < (int)$request['quantity']) {
                    return ['status' => 0, 'cart_count' => count($carts), 'modal_view' => view('frontend.partials.outOfStockCart')->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
                }
                $product_user_id = null;
                if ($product->is_fmcg && count($product->sellerProducts) > 0) {
                    $seller = $product->sellerProducts->find($request->seller_product_id);
                    $price  = $seller->price;
                    $data['product_user_id'] = $product_user_id =  $request->seller_product_id;
                    $data['owner_id']        = $owner_id  =  $seller->user_id;
                } else {
                    $data['owner_id']  = $owner_id = $product->user_id;
                    //discount calculation
                    $discount_applicable = false;

                    if ($product->discount_start_date == null) {
                        $discount_applicable = true;
                    } else if (strtotime(date('d-m-Y H:i:s')) >= $product->discount_start_date && strtotime(date('d-m-Y H:i:s')) <= $product->discount_end_date) {
                        $discount_applicable = true;
                    }

                    if ($discount_applicable) {
                        if ($product->discount_type == 'percent') {
                            $price -= ($price * $product->discount) / 100;
                        } else if ($product->discount_type == 'amount') {
                            $price -= $product->discount;
                        }
                    }
                }

                //calculation of taxes
                foreach ($product->taxes as $product_tax) {
                    if ($product_tax->tax_type == 'percent') {
                        $tax += ($price * $product_tax->tax) / 100;
                    } else if ($product_tax->tax_type == 'amount') {
                        $tax += $product_tax->tax;
                    }
                }

                $data['quantity'] = $request['quantity'];
                $data['price'] = $price;
                $data['tax'] = $tax;
                //$data['shipping'] = 0;
                $data['shipping_cost'] = 0;
                $data['product_referral_code'] = null;
                $data['cash_on_delivery'] = $product->cash_on_delivery;
                $data['digital'] = $product->digital;

                if ($request['quantity'] == null) {
                    $data['quantity'] = 1;
                }

                if (Cookie::has('referred_product_id') && Cookie::get('referred_product_id') == $product->id) {
                    $data['product_referral_code'] = Cookie::get('product_referral_code');
                }

                if ($carts && count($carts) > 0) {
                    $foundInCart = false;

                    foreach ($carts as $key => $cartItem) {
                        $cart_product = Product::where('id', $cartItem['product_id'])->first();
                        if ($cart_product->auction_product == 1) {
                            return ['status' => 0, 'cart_count' => count($carts), 'modal_view' => view('frontend.partials.auctionProductAlredayAddedCart')->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
                        }

                        if ($cartItem['product_id'] == $request->id) {
                            $product_stock = $cart_product->stocks->where('variant', $str)->first();
                            $quantity = $product_stock->qty + get_vendor_quantity($product, $data['variation']);
                            if ($quantity < $cartItem['quantity'] + $request['quantity']) {
                                return ['status' => 0, 'cart_count' => count($carts), 'modal_view' => view('frontend.partials.outOfStockCart')->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
                            }
                            if (($str != null && $cartItem['variation'] == $str) || $str == null) {
                                $foundInCart = true;

                                $cartItem['quantity'] += $request['quantity'];

                                if ($cart_product->wholesale_product) {
                                    $wholesalePrice = $product_stock->wholesalePrices->where('min_qty', '<=', $request->quantity)->where('max_qty', '>=', $request->quantity)->first();
                                    if ($wholesalePrice) {
                                        $price = $wholesalePrice->price;
                                    }
                                }

                                $cartItem['price']           = $price;
                                $cartItem['product_user_id'] = $product_user_id;
                                $cartItem['owner_id']        = $owner_id;
                                $cartItem->save();
                            }
                        }
                    }
                    if (!$foundInCart) {
                        Cart::create($data);
                    }
                } else {
                    Cart::create($data);
                }

                if (auth()->user() != null) {
                    $user_id = Auth::user()->id;
                    $carts = Cart::where('user_id', $user_id)->get();
                } else {
                    $temp_user_id = $request->session()->get('temp_user_id');
                    $carts = Cart::where('temp_user_id', $temp_user_id)->get();
                }

                return ['status' => 1, 'cart_count' => count($carts), 'modal_view' => view('frontend.partials.addedToCart', compact('product', 'data'))->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
            } else {
                $price = $product->bids->max('amount');

                foreach ($product->taxes as $product_tax) {
                    if ($product_tax->tax_type == 'percent') {
                        $tax += ($price * $product_tax->tax) / 100;
                    } else if ($product_tax->tax_type == 'amount') {
                        $tax += $product_tax->tax;
                    }
                }

                $data['quantity'] = 1;
                $data['price'] = $price;
                $data['tax'] = $tax;
                $data['shipping_cost'] = 0;
                $data['product_referral_code'] = null;
                $data['cash_on_delivery'] = $product->cash_on_delivery;
                $data['digital'] = $product->digital;

                if (count($carts) == 0) {
                    Cart::create($data);
                }
                if (auth()->user() != null) {
                    $user_id = Auth::user()->id;
                    $carts = Cart::where('user_id', $user_id)->get();
                } else {
                    $temp_user_id = $request->session()->get('temp_user_id');
                    $carts = Cart::where('temp_user_id', $temp_user_id)->get();
                }
                return ['status' => 1, 'cart_count' => count($carts), 'modal_view' => view('frontend.partials.addedToCart', compact('product', 'data'))->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
            }
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()];
        }
    }

    //removes from Cart
    public function removeFromCart(Request $request)
    {
        Cart::destroy($request->id);
        if (auth()->user() != null) {
            $user_id = Auth::user()->id;
            $carts = Cart::where('user_id', $user_id)->get();
        } else {
            $temp_user_id = $request->session()->get('temp_user_id');
            $carts = Cart::where('temp_user_id', $temp_user_id)->get();
        }

        return ['cart_count' => count($carts), 'cart_view' => view('frontend.partials.cart_details', compact('carts'))->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
    }

    //updated the quantity for a cart item
    public function updateQuantity(Request $request)
    {
        $cartItem = Cart::findOrFail($request->id);

        if ($cartItem['id'] == $request->id) {
            $product        = Product::find($cartItem['product_id']);
            $product_stock  = $product->stocks->where('variant', $cartItem['variation'])->first();
            $quantity       = $product_stock->qty + get_vendor_quantity($product, $cartItem['variation']);
            $price          = $product_stock->price;

            if ($product->is_fmcg && !is_null($cartItem->productUser)) {
                $price = $cartItem->productUser->price;
            } else {
                $discount_applicable = false;

                if ($product->discount_start_date == null) {
                    $discount_applicable = true;
                } else if (strtotime(date('d-m-Y H:i:s')) >= $product->discount_start_date && strtotime(date('d-m-Y H:i:s')) <= $product->discount_end_date) {
                    $discount_applicable = true;
                }

                if ($discount_applicable) {
                    if ($product->discount_type == 'percent') {
                        $price -= ($price * $product->discount) / 100;
                    } else if ($product->discount_type == 'amount') {
                        $price -= $product->discount;
                    }
                }

                if ($product->wholesale_product) {
                    $wholesalePrice = $product_stock->wholesalePrices->where('min_qty', '<=', $request->quantity)->where('max_qty', '>=', $request->quantity)->first();
                    if ($wholesalePrice) {
                        $price = $wholesalePrice->price;
                    }
                }
            }
            if ($quantity >= $request->quantity) {
                if ($request->quantity >= $product->min_qty) {
                    $cartItem['quantity'] = $request->quantity;
                }
            }
            $cartItem['price'] = $price;
            $cartItem->save();
        }

        if (auth()->user() != null) {
            $user_id = Auth::user()->id;
            $carts = Cart::where('user_id', $user_id)->get();
        } else {
            $temp_user_id = $request->session()->get('temp_user_id');
            $carts = Cart::where('temp_user_id', $temp_user_id)->get();
        }

        return ['cart_count' => count($carts), 'cart_view' => view('frontend.partials.cart_details', compact('carts'))->render(), 'nav_cart_view' => view('frontend.partials.cart')->render(),];
    }

    public function storePrescription(StoreCartPrescription $request)
    {

        $file_id = (new AizUploadController)->customUpload($request->prescription_image);
        foreach ($request->cart_id as $cartId) {
            $cart = Cart::find($cartId);
            $cart->file_id = $file_id;
            $cart->save();
        }
        flash("Prescription Added")->success();
        return redirect(route('cart'));
    }
public function summary(Request $request)
{
    // Fetch cart data based on authentication status
    if (auth()->user() != null) {
        $user_id = Auth::user()->id;
        $carts = Cart::where('user_id', $user_id)->get();
    } else {
        $temp_user_id = $request->session()->get('temp_user_id');
        $carts = ($temp_user_id != null) ? Cart::where('temp_user_id', $temp_user_id)->get() : [];
    }

    // Check for prescription items
    $hasPrescribedItem = false;
    foreach ($carts as $cartItem) {
        $product = Product::find($cartItem['product_id']);
        if ($product && $product->prescription) { // Changed from prescription_needed to prescription
            $hasPrescribedItem = true;
            break;
        }
    }

    // Calculate total
    $total = 0;
    foreach ($carts as $cartItem) {
        $product = Product::find($cartItem['product_id']);
        $total += cart_product_price($cartItem, $product, false) * $cartItem['quantity'];
    }

    // Return the partial view for AJAX
    return view('frontend.partials.view_cart_summary', compact('carts', 'hasPrescribedItem', 'total'))->render();
}
    public function removePrescription(Request $request)
{
    try {
        $cartId = $request->input('cart_id');
        $cart = Cart::find($cartId);

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }

        // Remove the prescription file ID
        $cart->file_id = null;
        $cart->save();

        // Fetch updated cart data
        if (auth()->user() != null) {
            $user_id = Auth::user()->id;
            $carts = Cart::where('user_id', $user_id)->get();
        } else {
            $temp_user_id = $request->session()->get('temp_user_id');
            $carts = ($temp_user_id != null) ? Cart::where('temp_user_id', $temp_user_id)->get() : [];
        }

        return response()->json([
            'success' => true,
            'message' => 'Prescription removed successfully',
            'cart_view' => view('frontend.partials.cart_details', compact('carts'))->render(),
            'nav_cart_view' => view('frontend.partials.cart')->render(),
            'cart_count' => count($carts)
        ]);
    } catch (\Exception $e) {
        \Log::error('Error removing prescription: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to remove prescription: ' . $e->getMessage()
        ], 500);
    }
}

}
