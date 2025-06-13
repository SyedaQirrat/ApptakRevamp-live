<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Principal;
use App\Models\ProductStock;
class WishlistCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" =>"Execution was successful.You can proceed",
            'data' => $this->collection->map(function($data) {
                $principal = 'N/A';
                if (!empty($data->product->principle_id)) {
                    $principal = Principal::where('id', $data->product->principle_id)->value('name') ?? 'N/A';
                    \Log::info('Principal Name:', ['name' => $principal]);
                }

                return [
                    'id' => (integer) $data->id,
                    'product' => [
                        'id' => $data->product->id,
                        'name' => $data->product->name,
                        'brand_name' => $principal,
                        'slug'=> $data->product->slug,
                        'stock' => $data->product->current_stock,
                        'user_id' => $data->user_id,
                        'variant' => $data->variant,
                        'discount' => "-" . discount_in_percentage($data->product) . "%",
                        'stroked_price' => home_base_price($data->product),
                        'main_price' => home_discounted_base_price($data->product),
                        'thumbnail_image' => uploaded_asset($data->product->thumbnail_img),
                        'base_price' => format_price(home_base_price($data->product, false)) ,
                        'rating' => (double) $data->product->rating,
                    ]
                ];
            })
        ];
    }

    public function with($request)
    {
        return [
            // 'success' => true,
            // 'status' => 200
        ];
    }
}
