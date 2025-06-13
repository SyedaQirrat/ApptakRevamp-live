<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Principal;

class ProductMiniCollection extends ResourceCollection
{
    public function toArray($request)
    {   
        return [
            'RESULT'=> "Succeed",
            'STATUS_CODE'=>"1",
            'STATUS_MESSAGE'=>"Execution was successful.You can proceed",
            'data' => $this->collection->map(function ($data) {
                // Debug the principle_id and query result
                
                $principal = 'N/A';
                if (!empty($data->principle_id)) {
                    $principal = Principal::where('id', $data->principle_id)->value('name') ?? 'N/A';
                }
        
                return [
                    'id' => $data->id,
                    'name' => $data->getTranslation('name'),
                    'brand_name' => $principal,
                    'item_code' => $data->item_code,
                    'thumbnail_image' => uploaded_asset($data->thumbnail_img),
                    'has_discount' => home_base_price($data, false) != home_discounted_base_price($data, false),
                    'discount' => "-" . discount_in_percentage($data) . "%",
                    'stroked_price' => home_base_price($data),
                    'main_price' => home_discounted_base_price($data),
                    'slug'=> $data->slug,
                    'stock' => $data->current_stock,
                    'rating' => (double) $data->rating,
                    'sales' => (integer) $data->num_of_sale,
                   
                ];
            })
        ];
        
    }

    public function with($request)
    {
        return [
        //     'success' => true,
        //     'status' => 200
        ];
    }
}
