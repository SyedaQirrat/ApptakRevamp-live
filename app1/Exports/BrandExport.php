<?php

namespace App\Exports;

use App\Models\Brand;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BrandExport implements FromQuery, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function query()
    {
        return Brand::query()->Select('name');
    }


    public function headings(): array
    {
        return ["Name"];
    }

    /**
    * @var Product $product
    */
    public function map($product): array
    {
        return [
            $product->name
        ];
    }
}
