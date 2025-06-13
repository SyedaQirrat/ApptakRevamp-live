<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;

class BrandCollection extends ResourceCollection
{
    public function toArray($request)
    {
        // dd($data);
        return [
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" =>"Execution was successful.You can proceed",
            'data' => $this->collection->map(function($data) {
                return [
                    'id' => $data->id,
                   'image' => uploaded_asset($data->image),
                  
                    'name' => $data->name,
                    'slug'=>$data->slug,
                     'links' => [
                        'products' => route('api.products.princpal', $data->id)
                     ]
                ];
            })
        ];
    }

}
