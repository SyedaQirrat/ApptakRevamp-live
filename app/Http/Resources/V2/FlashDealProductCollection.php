<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Principal;

class FlashDealProductCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {
                $principal = 'N/A';
                if (!empty($data->product->principle_id)) {
                    $principal = Principal::where('id', $data->product->principle_id)->value('name') ?? 'N/A';
                    \Log::info('Principal Name:', ['name' => $principal]);
                }
        
                return [
                    'id' => $data->product_id,
                    'name' => $data->product->name,
                    'brand_name' => $principal,
                    'thumbnail_image' => uploaded_asset($data->product->thumbnail_img),
                    'has_discount' => home_base_price($data->product, false) != home_discounted_base_price($data->product, false),
                    'discount' => "-" . discount_in_percentage($data->product) . "%",
                    'stroked_price' => home_base_price($data->product),
                    'main_price' => home_discounted_base_price($data->product),
                    'stock' => $data->product->current_stock,
                    'slug'=> $data->product->slug,

                    'rating' => (double) $data->product->rating,
                    'sales' => (integer) $data->product->num_of_sale,
                ];
            })
        ];
    }
}
