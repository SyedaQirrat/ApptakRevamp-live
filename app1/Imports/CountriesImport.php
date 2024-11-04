<?php

namespace App\Imports;

use App\Models\Country;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CountriesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Country([
            'code' => $row['country_name_title'],
            'name' => $row['country_name'],
        ]);
    }
}
