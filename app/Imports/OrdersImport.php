<?php

namespace App\Imports;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\User;
use DB;
use App\Models\AdditionalDetailCode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrdersImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
    if($row['company'] != ''){
        $products_array = array();
        $address_array = array();

    // if(isset($row['type']) && $row['type'] != null || $row['type'] != ''){
    //     $brandproductId = ProductFormName::where('name', $row['type'])->first();
    //     if(!$brandproductId){
    //         try{
    //             $brandproductId = ProductFormName::create([
    //                 'name' => $row['type'],
    //             ]);
    //         }catch(\Exception $e){
    //             dd($e, $row);
    //         }
        
    //     }   
    //     $productformnameId =  $brandproductId->id;           
    // }\
    $user_id = User::where('user_code', $row['createdby'])->first();
    if(!$user_id){
        $user_id = User::where('user_type', 'admin')->first()->id;
    }else{
        $user_id = $user_id->id;
    }

    $admin_user_id = User::where('user_type', 'admin')->first()->id;

     if($row['createdon'] == null || $row['createdon'] == 'NULL' || $row['createdon'] == ''){
        $row['createdon'] = date('Y-m-d H:i:s');
     }
     if($row['modifiedon'] == null || $row['modifiedon'] == 'NULL' || $row['modifiedon'] == ''){
        $row['modifiedon'] = date('Y-m-d H:i:s');
     }
    try{
        $address_array['name'] = $row['s_fullname'];
        $address_array['email'] = 'usman';
        $address_array['address'] = $row['s_address1'];
        $address_array['country'] = $row['s_country'];
        $address_array['state'] =  $row['s_province'];
        $address_array['city'] = $row['s_city'];
        $address_array['postal_code'] = $row['s_zipcode'];
        $address_array['phone'] = $row['mobileno'];
        $address_array['area'] = $row['s_area'];
        $address_array['remarks'] = $row['remarks'];
        $address_array['address2'] = $row['s_address2'];
        $address_array['address_type'] = $row['address_type'];
        return new Order([
            'company' => $row['company'],
            'seller_id' => $admin_user_id,
            'payment_status' => 'paid',
            'delivery_status' => 'delivered',
            'combined_order_id' => $row['masterorder_id'],
            'code' => $row['masterorder_id'],
            'masterorder_id' => $row['masterorder_id'],
            'masterorder_date' => $row['masterorder_date'],
            'payment_type' => $row['payment_mode'],
            'delivery_mode' => $row['delivery_mode'],
            'status' => $row['status'],
            'bank_charges' => $row['bank_charges'],
            'fed_charges' => $row['fed_charges'],
            'netamount' => $row['netamount'],
            'discount' => $row['discount'],
            'adiscount1' => $row['adiscount1'],
            'adiscount2' => $row['adiscount2'],
            'adiscount3' => $row['adiscount3'],
            'delivery_charges' => $row['delivery_charges'],
            'order_type' => $row['order_type'],
            'created_at' => $row['createdon'],
            'user_id' => $user_id,
            'grand_total' => $row['netamount'],
            'updated_at' => $row['modifiedon'],
            'modifiedby' => $row['modifiedby'],
            'shipping_address' => json_encode($address_array),
            'order_refno' => $row['order_refno'],
            'promo'=> $row['promo'],
        ]);
        }catch(\Exception $e){
        dd($e, $row);
    }
    }
  }
}
