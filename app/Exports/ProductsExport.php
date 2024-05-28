<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromQuery, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function query()
    {
        return Product::query()->select('name', 'item_code', 'unit_price')->where('thumbnail_img', null);
    }


    public function headings(): array
    {
        return ["Product", "SKU", "Price"];
    }

    /**
    * @var Product $product
    */
    public function map($product): array
    {
        return [
            $product->name,
            $product->item_code,
            $product->unit_price
        ];
    }
}
