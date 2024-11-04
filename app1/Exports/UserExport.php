<?php

namespace App\Exports;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class UserExport implements FromQuery, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function query()
    {
        return User::query()->select('id', 'user_code','name','email', 'phone')->where('user_code', '!=',null);
    }


    public function headings(): array
    {
        return ["New Id", "Old Id/Code", "Name", "Email","Phone", "Password"];
    }

    /**
    * @var Product $product
    */
    public function map($product): array
    {
        return [
            $product->id,
            $product->user_code,
            $product->name,
            $product->email,
            $product->phone
        ];
    }
}
