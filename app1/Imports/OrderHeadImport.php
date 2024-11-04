<?php
namespace App\Imports;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderHead;
use DB;
use App\Models\AdditionalDetailCode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrderHeadImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
    if($row['company'] != ''){
        $products_array = array();
        $address_array = array();
        if($row['createdon'] == null || $row['createdon'] == 'NULL' || $row['createdon'] == ''){
            $row['createdon'] = date('Y-m-d H:i:s');
         }
         if($row['modifiedon'] == null || $row['modifiedon'] == 'NULL' || $row['modifiedon'] == ''){
            $row['modifiedon'] = date('Y-m-d H:i:s');
         }
         $row['createdon'] = date('Y-m-d H:i:s');
         $row['modifiedon'] = date('Y-m-d H:i:s');
    try{
        return new OrderHead([
            'company' => $row['company'],
            'masterorder_id' => $row['masterorder_id'],
            'old_order_id' => $row['order_id'],
            'depotcode' => $row['depotcode'],
            'masterorder_date' => $row['order_date'],
            'payment_mode' => $row['payment_mode'],
            'deleveey_mode' => $row['delivery_mode'],
            'order_status' => $row['order_status'],
            'netamount' => $row['netamount'],
            'pharma_approved' => $row['pharma_approved'],
            'delivery_charges' => $row['delivery_charges'],
            'discount' => $row['discount'],
            'adiscount1' => $row['adiscount1'],
            'adiscount2' => $row['adiscount2'],
            'adiscount3' => $row['adiscount3'],
            'created_at' => $row['createdon'],
            'user_id' => $row['createdby'],
            'updated_at' => $row['modifiedon'],
            'modifiedby' => $row['modifiedby'],
            'del_date' => $row['delv_date'],
            'sz_invoice' => $row['sz_invoice'],
            'sz_invoice_value' => $row['sz_invoice_value'],
            'total_packets' => $row['total_packets'],
            'warehouse' => $row['warehouse'],
        ]);
        }catch(\Exception $e){
        dd($e, $row);
    }
    }
  }
}
