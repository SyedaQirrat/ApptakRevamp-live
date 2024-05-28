<?php

namespace App\Services;

use App\Exceptions\OrderException;
use App\Models\BusinessSetting;
use App\Models\Cart;
use App\Models\CombinedOrder;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use App\Utility\NotificationUtility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VendorService
{
    /**
     * @var array
     */
    protected $cartItems     = [];
    /**
     * @var null
     */
    protected $user          = null;
    /**
     * @var null
     */
    protected $combinedOrder = null;

    /**
     *
     */
    public function __construct()
    {
        $this->cartItems = [];
    }

    /**
     * @throws OrderException
     */
    public function processOrder($request)
    {
       $this->user = $this->getOrCreateUser($request);
       $this->addProductsToCart(collect($request->products), $this->user);
       $this->verifyMinimumOrderAmount();
       $this->generateOrder(
            $request,
            $this->generateCombinedOrder($this->user, $this->generateShippingAddress((object)$request->shipping_data)),
            $this->groupProductsBySeller()
        );
    }

    /**
     * @param $request
     * @return User
     */
    private function getOrCreateUser($request): User
    {
        $user = User::where('email', $request->email)->orWhere('phone', $request->phone)->first();
        if (!is_null($user)) {
            return $user;
        }
        $user                    = new User();
        $user->name              = $request->name;
        $user->password          = bcrypt(Str::random(10));
        $user->verification_code = rand(100000, 999999);
            $user->email = $request->email;
            $user->phone = $request->phone;
        if (BusinessSetting::where('type', 'email_verification')->first()->value != 1) {
            $user->email_verified_at = date('Y-m-d H:m:s');
        }
        $user->save();
        $user->createToken('tokens')->plainTextToken;
        return $user;
    }

    /**
     * @throws OrderException
     */
    private function addProductsToCart($items, $user): void
    {
        $items = $items->map(function($row) {return (object)$row;});
        foreach ($items as  $item){
            $product = Product::findOrFail($item->id);
            $variant = $item->variant;
            $tax     = 0;
            if ($variant == ''){
                $price = $product->unit_price;
            }
            else {
                $product_stock = $product->stocks->where('variant', $variant)->first();
                $price = $product_stock->price;
            }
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
                    $price -= ($price * $product->discount)/100;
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
            if ($product->min_qty > $item->quantity) {
                throw new OrderException(translate("Minimum")." {$product->min_qty} ".translate("item(s) should be ordered"));
            }
            $stock = $product->stocks->where('variant', $variant)->first()->qty + get_vendor_quantity($product, $variant);
            $cart_item = Cart::where('product_id', $item->id)->where("user_id", $user->id)->first();
            if($cart_item) {
                throw new OrderException('Already added this product');
            }
            $variant_string = $variant != null && $variant != "" ? translate("for")." ($variant)" : "";
            if ($stock < $item->quantity && $product->digital == 0) {
                if ($stock == 0) {
                    throw new OrderException('Stock out');
                } else {
                    throw new OrderException(translate("Only") ." {$stock} ".translate("item(s) are available")." {$variant_string}");
                }
            }
         $cart =  Cart::updateOrCreate([
                'user_id'       => $user->id,
                'owner_id'      => $product->user_id,
                'product_id'    => $item->id,
                'variation'     => $variant
            ], [
                'price'         => $price,
                'tax'           => $tax,
                'shipping_cost' => 0,
                'quantity'      => (int)$item->quantity
            ]);
            $this->cartItems[] = $cart;
        }
        response()->json([
            'result' => true,
            'message' => translate('Product added to cart successfully')
        ]);

    }

    /**
     * @throws OrderException
     */
    private function verifyMinimumOrderAmount(): JsonResponse
    {
        $subtotal = 0;
        foreach ($this->cartItems as $cartItem){
            $product   = Product::find($cartItem->product_id);
            $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem->quantity;
        }
        if ($subtotal < get_setting('minimum_order_amount')) {
            throw new OrderException('You order amount is less then the minimum order amount');
        }
        return response()->json([
            'result' => true,
            'message' => translate('You order amount is greater then the minimum order amount')
        ]);
    }

    /**
     * @param $data
     * @return array
     */
    private function generateShippingAddress($data): array
    {
        return [
            'name'        => $data->name,
            'email'       => $data->email,
            'address'     => $data->address,
            'country'     => $data->country,
            'state'       => $data->state,
            'city'        => $data->city,
            'postal_code' => $data->postal_code,
            'phone'       => $data->phone,
            'lat_lang'    => !is_null($data->latitude) && !is_null($data->longitude) ? $data->latitude . ',' . $data->longitude : null,
        ];
    }

    /**
     * @param User $user
     * @param $shippingAddress
     * @return CombinedOrder
     */
    private function generateCombinedOrder(User $user, $shippingAddress): CombinedOrder
    {
        $combined_order = new CombinedOrder();
        $combined_order->user_id = $user->id;
        $combined_order->shipping_address = json_encode($shippingAddress);
        $combined_order->save();
        $this->combinedOrder = $combined_order;
        return $this->combinedOrder;
    }

    /**
     * @return array
     */
    private function groupProductsBySeller(): array
    {
        $seller_products = [];
        foreach ($this->cartItems as $cartItem) {
            $product_ids = [];
            $product = Product::find($cartItem['product_id']);
            if (isset($seller_products[$product->user_id])) {
                $product_ids = $seller_products[$product->user_id];
            }
            $product_ids[] = $cartItem;
            $seller_products[$product->user_id] = $product_ids;
        }
        return $seller_products;
    }

    /**
     * @param Request $request
     * @param CombinedOrder $combinedOrder
     * @param $seller_products
     * @throws OrderException
     */
    private function generateOrder(Request $request, CombinedOrder $combinedOrder, $seller_products)
    {
        foreach ($seller_products as $owner_id => $seller_product) {
            $this->createOrder($combinedOrder, $request, $owner_id, $seller_product);
        }
    }

    /**
     * @throws OrderException
     */
    private function createOrder($combinedOrder, $request, $owner_id, $seller_product){
        $order = $this->storeOrder($combinedOrder, $request, $this->user);
        $this->notifyCustomer(
            $request,
            $this->modifyOrder($seller_product, $order, $owner_id, $combinedOrder));
    }

    /**
     * @param $combinedOrder
     * @param $request
     * @param $user
     * @return Order
     */
    private function storeOrder($combinedOrder, $request, $user): Order
    {
            $order                        = new Order();
            $order->combined_order_id     = $combinedOrder->id;
            $order->user_id               = $user->id;
            $order->shipping_address      = $combinedOrder->shipping_address;
            $order->additional_info       = $request->additional_info;
            $order->payment_type          = $request->payment_option;
            $order->delivery_viewed       = '0';
            $order->payment_status_viewed = '0';
            $order->code                  = date('Ymd-His') . rand(10, 99);
            $order->date                  = strtotime('now');
            $order->save();
            return $order;
    }

    /**
     * @throws OrderException
     */
    private function modifyOrder($seller_product, $order, $owner_id, $combinedOrder){
        $subtotal        = 0;
        $tax             = 0;
        $shipping        = 0;
        foreach ($seller_product as $cartItem) {
            $product   = Product::find($cartItem->product_id);
            $subtotal += cart_product_price($cartItem, $product, false, false) * $cartItem->quantity;
            $tax      += cart_product_tax($cartItem, $product, false) * $cartItem->quantity;
            $product_variation = $cartItem->variation;
            $product_stock = $product->stocks->where('variant', $product_variation)->first();
            if ($product->digital != 1 && $cartItem->quantity > ($product_stock->qty + get_vendor_quantity($product))) {
                $order->delete();
                throw new OrderException(translate('The requested quantity is not available for ') . $product->getTranslation('name'));
            }
            $order_meta = $this->storeOrderMeta($order, $owner_id, $product, $product_variation, $cartItem);
            $shipping += $order_meta['shipping_cost'];
            $product->num_of_sale += $cartItem->quantity;
            $product->save();
            $order->seller_id = $owner_id;
            $order->shipping_type = $cartItem->shipping_type;
            if ($cartItem->shipping_type == 'pickup_point') {
                $order->pickup_point_id = $cartItem->pickup_point;
            }
            if ($cartItem->shipping_type == 'carrier') {
                $order->carrier_id = $cartItem->carrier_id;
            }
            if ($product->added_by == 'seller' && $product->user->seller != null) {
                $seller = $product->user->seller;
                $seller->num_of_sale += $cartItem->quantity;
                $seller->save();
            }
        }
        $order->grand_total = $subtotal + $tax + $shipping;
        $combinedOrder->grand_total += $order->grand_total;
        $order->save();
        return $order;
    }

    /**
     * @param $order
     * @param $owner_id
     * @param $product
     * @param $product_variation
     * @param $cartItem
     * @return array
     */
    private function storeOrderMeta($order, $owner_id, $product, $product_variation, $cartItem): array
    {
        $order_detail = new OrderDetail();
        $order_detail->order_id              = $order->id;
        $order_detail->seller_id             = $owner_id;
        $order_detail->product_id            = $product->id;
        $order_detail->variation             = $product_variation;
        $order_detail->price                 = cart_product_price($cartItem, $product, false, false) * $cartItem->quantity;
        $order_detail->tax                   = cart_product_tax($cartItem, $product, false) * $cartItem->quantity;
        $order_detail->shipping_type         = $cartItem->shipping_type;
        $order_detail->product_referral_code = $cartItem->product_referral_code;
        $order_detail->shipping_cost         = $cartItem->shipping_cost;
        $order_detail->file_id               = $cartItem->file_id;
        $order_detail->quantity              = $cartItem->quantity;
        if (addon_is_activated('club_point')) {
            $order_detail->earn_point = $product->earn_point;
        }
        if(!is_null($cartItem->file_id)){
            $order->type              = 'prescription';
            $order_detail->status     = 'pending';
        }
        $order_detail->save();
        return ['order_detail' => $order_detail, 'shipping_cost' => $order_detail->shipping_cost];
    }

    /**
     * @param $request
     * @param $order
     */
    private function notifyCustomer($request, $order)
    {
        if (
            $request->payment_option == 'cash_on_delivery'
            || $request->payment_option == 'wallet'
            || strpos($request->payment_option, "manual_payment_") !== false
        ) {
            NotificationUtility::sendOrderPlacedNotification($order);
        }
        Cart::where('user_id', $this->user->id)->delete();
    }

    /**
     * @return JsonResponse
     */
    public function response(): JsonResponse
    {
        return response()->json(['result' => true, 'combined_order_id' => $this->combinedOrder->id, 'message' => 'Your order has been placed successfully!']);
    }

}
