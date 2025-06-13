<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\ProductCollection;
use App\Models\FlashDeal;
use App\Models\Product;

class FlashDealCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    protected $limit;
    protected $offset;

    public function __construct($resource, $limit = 6, $offset = 0)
    {
        parent::__construct($resource);
        $this->limit = $limit;
        $this->offset = $offset;
    }

    public function toArray($request)
    {
        return [
            'RESULT' => 'Succeed',
            'STATUS_CODE' => '1',
            'STATUS_MESSAGE' => 'Execution was successful.You can proceed',
            'data' => $this->collection->map(function($data) {
                return [
                    'id' => $data->id,
                    'title' => $data->title,
                    'date' => (int) $data->end_date,
                    'banner' => uploaded_asset($data->banner),
                    'products' => new FlashDealProductCollection($data->flash_deal_products()->skip($this->offset)->take($this->limit)->get())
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
