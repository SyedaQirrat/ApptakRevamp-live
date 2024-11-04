<?php

namespace App\Imports;

use App\Models\DepoModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DepoImport implements ToModel,  WithHeadingRow
{
    public function model(array $row)
    {
        return new DepoModel([
            'id'            =>  $row['id'],
            'pickuppoint_id'          =>  $row['pickuppoint_id'],
            'name'        =>  $row['pickuppoint_name_sdesc'],
            'pickuppoint_name_ldesc'       =>  $row['pickuppoint_name_ldesc'],
            'contact_person'       =>  $row['contact_person'],
            'contact_no'       =>  $row['contact_no'],
            'status'       =>  $row['status'],
            'emailid'       =>  $row['emailid'],
            'city_id'       =>  $row['cityid'],
            'provinceid'       =>  $row['provinceid'],
            'countryid'       =>  $row['countryid'],
            'address'       =>  $row['address'],
            'area'       =>  $row['area'],
            'longitude'       =>  $row['longitude'],
            'latitude'       =>  $row['latitude'],
            'seller'       =>  $row['seller'],
            'dsl'       =>  $row['dsl'],
            'courier_map_id'       =>  $row['courier_map_id'],
            'zone'       =>  $row['zone']
        ]);
    }
}
