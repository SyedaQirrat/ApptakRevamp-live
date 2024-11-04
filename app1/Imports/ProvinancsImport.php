<?php

namespace App\Imports;
use App\Models\State;
use App\Models\City;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProvinancsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new State([
            'id'            => $row['province_id'],
            'name'          => $row['province_name'],
            'country_id'    => 166,
            'status'        => 1,
        ]);
    }
}
