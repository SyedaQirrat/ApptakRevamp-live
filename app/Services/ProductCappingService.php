<?php

namespace App\Services;
use App\Models\CappingProduct;
use App\Models\Product;

class ProductCappingService
{
    public function store(array $data, Product $product)
    {   
        $collection = collect($data);
        
        if ($collection['enable_capping'] == "1") {
            $capping_product = CappingProduct::updateOrCreate(
                [
                    'product_id' => $product->id,
                ],
                [
                    'capping_start_date' => $collection['capping_start_date'],
                    'capping_end_date' => $collection['capping_end_date'],
                    'capping_qty' => $collection['capping_qty'],
                    'created_by' => auth()->user()->id,
                ]
            );
        }
        else{
            CappingProduct::where('product_id', $product->id)->delete();
        }
    }
}
