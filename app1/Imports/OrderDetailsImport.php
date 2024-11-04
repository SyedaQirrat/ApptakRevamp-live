<?php

namespace App\Imports;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderDetail;
use App\Models\OrderHead;
use DB;
use App\Models\AdditionalDetailCode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrderDetailsImport implements ToModel, WithHeadingRow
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
    try{
        $orderhead = OrderHead::where('old_order_id', $row['order_id'])->first();
        if($orderhead){
        $order = Order::where('masterorder_id', $orderhead->masterorder_id)->first();
        // if($row['depotcode'] == 42){
        //     dd($row, $order);
        // }
        if($order){
        $product = Product::where('item_code', '=' , $row['item'])->first();
        if($order && $product){
        return new OrderDetail([
            'company' => $row['company'],
            'order_id' => $order->id,
            'masterorder_id' => $row['order_id'],
            'depotcode' => $row['depotcode'],
            'masterorder_date' => $row['order_date'],
            'ch_item' => $row['ch_item'],
            'product_id' => $product->id,
            'old_product_id' => $row['item'],
            'quantity' => $row['quantity'],
            'sell_category' => $row['sell_category'],
            'price' => $row['amount'],
            'discount' => $row['discount'],
            'adiscount1' => $row['adiscount2'],
            'adiscount3' => $row['adiscount3'],
            'created_at' => $row['createdon'],
            'payment_status' => 'paid',
            'delivery_status' => 'delivered',
           // 'user_id' => $row['createdby'],
            'updated_at' => $row['modifiedon'],
            'modifiedby' => $row['modifiedby'],
            'msrp_new' => $row['mrsp_new'],
            'msrp_old' => $row['mrsp_old'],
            'new_cost' => $row['new_cost'],
            'presciption_img' => $row['precription_img'],
        ]);   
    }
    }     
    }
        }catch(\Exception $e){
        dd($e, $row);
    }
    }
  }
}
