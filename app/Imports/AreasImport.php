<?php

namespace App\Imports;

use App\Models\Area;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AreasImport implements ToModel,  WithHeadingRow
{
    public function model(array $row)
    {
        $map = trim(strtolower($row['gps_coordinates']));
        if(!is_null($map) && $map != 'null' && strlen($map) > 10){
            $map = explode(',', $map);
        }
        else{
            $map = null;
        }
        return new Area([
            'id'            =>  $row['area_id'],
            'name'          =>  $row['area_name'],
            'status'        =>  $row['status'],
            'map_lat'       =>  is_null($map) ? null : ($map[0] ?? null),
            'map_lng'       =>  is_null($map) ? null : ($map[1] ?? null),
            'country_id'    =>  $row['country_id'],
            'state_id'      =>  $row['province_id'],
            'city_id'       =>  $row['city_id'],
        ]);
    }
}
