<?php

namespace App\Http\Resources\V2;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Principal;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
class CheckoutOrderDetailCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'RESULT'=> "Succeed",
            'STATUS_CODE'=>"1",
            'STATUS_MESSAGE'=>"Execution was successful. You can proceed",
            'data' => $this->collection->map(function ($data) {
                $shippingAddress = json_decode($data->shipping_address);
                $subtotal = 0;
                $discount = 0;
                $shipping = 0;
                $tax = 0;
                $netTotal = 0;
                $order_items = [];                 
                if($data->orderDetails != null && count($data->orderDetails) > 0){
                    foreach($data->orderDetails as $key => $value){                        
                        $shipping += (float)$value->shipping_cost;
                        $principal = 'N/A';
                        if (!empty($value->product->principle_id)) {
                            $principal = Principal::where('id', $value->product->principle_id)->value('name') ?? 'N/A';
                        }

                        $order_items[] = [
                            'id' => $data->id,
                            'product_id' => $value->product_id,
                            'variant' => $value->variation,
                            'name' => $value->product->getTranslation('name'),
                            'slug'=> $value->product->slug,
                            'item_code' => $value->product->item_code,
                            'thumbnail_image' => uploaded_asset($value->product->thumbnail_img),
                            'brand_name' => $principal,
                            'rating' => (double) $value->product->rating,
                            'sales' => (integer) $value->product->num_of_sale,
                            // 'has_discount' => home_base_price($value->product, false) != home_discounted_base_price($value->product, false),
                            // 'discount' => "-" . discount_in_percentage($value->product) . "%",
                            // 'stroked_price' => home_base_price($value->product),
                            // 'main_price' => home_discounted_base_price($value->product),
                            'stock' => $value->product->current_stock,
                            'quantity' => $value->quantity,
                            'price' => $value->price,
                            'total' => single_price($value->price * $value->quantity),
                        ];
                    }

                    $subtotal = $data->orderDetails->sum('price');
                    $tax = $data->orderDetails->sum('tax');
                    $netTotal = $subtotal + $shipping;
                }

                return [
                    'id' => $data->id,
                    'user_id' => $data->user_id,
                    'guest_id' => $data->guest_id,
                    'additional_info' => $data->additional_info,
                    'shipping_type'  => $data->shipping_type,
                    'payment_type' => $data->payment_type,
                    'delivery_status' => $data->delivery_status,
                    'payment_status' => $data->payment_status,
                    'code' => $data->code,
                    'combined_order_id' =>  $data->combined_order_id,
                    'shipping_address' => $shippingAddress,
                    'encryption' => Crypt::encrypt($data->combined_order_id),
                    'decryption' => Crypt::decrypt(Crypt::encrypt($data->combined_order_id)),
                    'order_items' => $order_items,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'shipping' => $shipping,
                    'tax' => $tax,
                    'net_total' => $netTotal,
                    'created_at' => $data->created_at->format('Y-m-d H:i:s'),
                ];                
            })
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
            'status' => 200
        ];
    }
}
