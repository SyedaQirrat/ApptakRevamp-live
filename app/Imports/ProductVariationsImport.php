<?php

namespace App\Imports;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;
use App\Models\Upload;
use App\Models\ParentCategory;
use App\Models\Brand;
use App\Models\Division;
use App\Models\AttributeValue;
use App\Models\SellerModel;
use App\Models\Attribute;
use App\Models\Principal;
use App\Models\ProductStock;
use App\Models\PackingForm;
use App\Models\PackSize;
use DB;
use App\Models\AdditionalDetailCode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductVariationsImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
    if($row['company'] != ''){
      
    try{
        $uplaodpath = '';
        $extensions = '';
        if (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.png')) {
            $uplaodpath = trim($row['ch_item']).'.png';
            $extensions = 'png';
        }elseif(file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpg')){
            $uplaodpath = trim($row['ch_item']).'.jpg';
            $extensions = 'jpg';
        }elseif(file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpeg')){
            $uplaodpath = trim($row['ch_item']).'.jpeg';
            $extensions = 'jpeg';
        }elseif(file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.webp')){
            $uplaodpath = trim($row['ch_item']).'.webp';
            $extensions = 'webp';
        }

        if($uplaodpath != ''){
            $upload = new Upload();
            $upload->file_original_name = 'uploads/all/'.$uplaodpath;
            $upload->file_name = 'uploads/all/'.$uplaodpath;
            $upload->user_id = 1;
            $upload->file_size = 98813;
            $upload->type = 'image';
            $upload->save();
         }

         if(isset($upload)){
            $uploadId = $upload->id;
         }else{
            $uploadId = null;
         }

        if($row['new_cost'] == 'NULL' || $row['new_cost'] == '' || $row['new_cost'] == null){
            $row['new_cost'] = 0;
        }
        
       // $attribute = Attribute::where('name' , $row['ch_item_full_name'])->first();
        // if(!$attribute){
        //     $attribute = Attribute::create([
        //         'name' => $row['ch_item_full_name'],
        //     ]);
        // }
        $attributevalue = AttributeValue::where('value' , $row['ch_item_full_name'])->where('attribute_id', 3)->first();
        if(!$attributevalue){
            $attributevalue = AttributeValue::create([
                'value' => $row['ch_item_full_name'],
                'attribute_id' => 3,
            ]);
        }
        $product = Product::where('item_code' , $row['item'])->first();
        if($product){
        if(json_decode($product->attributes)){
            $attributes_data = json_decode($product->attributes);
            if($attributes_data){
               if(!in_array(3, $attributes_data)){
                   $attributes_data[] = 3;
                   $product->attributes =  json_encode($attributes_data);
                   $product->save();
               }
            }else{
                $attributes_data[] = 3;
                $product->attributes =  json_encode($attributes_data);
                $product->save();
            }
       }else{
                $attributes_data[] = 3;
                $product->attributes =  json_encode($attributes_data);
                $product->save();
       }
       $myarray[] = $attributevalue->value;
       $emptyarray = [];
       $productimages = [];
       if(json_decode($product->choice_options)){
       $attributes_data_choices = json_decode($product->choice_options, true);
        if($attributes_data_choices){
            $attributes_data_choices[1]['attribute_id'] = 3;
            $attributes_data_choices[1]['values'] = $myarray;
        }

        // if($attributes_data){
        //    if(!in_array(3, $attributes_data[0]['attribute_id'])){
        //        $attributes_data['attribute_id'] = 3;
        //        $attributes_data['values'] = $attributevalue->value;
        //        $product->choice_options =  json_encode($attributes_data);
        //        $product->save();
        //    }
        // }
   }else{
            $attributes_data_choices['attribute_id'] = 3;
            $attributes_data_choices['values'] = $myarray;
            $product->choice_options = '['.json_encode($attributes_data_choices).']';
            $product->save();
   }

   $newcost = 0;
        if($row['new_cost'] != 'NULL' && $row['new_cost'] != '' && $row['new_cost'] != null && $row['new_cost'] != 0){
            $newcost = $row['new_cost'];
        }
        elseif($row['old_cost'] != 'NULL' && $row['old_cost'] != '' && $row['old_cost'] != null && $row['old_cost'] != 0){
            $newcost = $row['old_cost'];
        }
        elseif($row['new_trade'] != 'NULL' && $row['new_trade'] != '' && $row['new_trade'] != null && $row['new_trade'] != 0){
            $newcost = $row['new_trade'];
        }
        elseif($row['new_mrsp'] != 'NULL' && $row['new_mrsp'] != '' && $row['new_mrsp'] != null && $row['new_mrsp'] != 0){
            $newcost = $row['new_mrsp'];
        }
        elseif($row['old_trade'] != 'NULL' && $row['old_trade'] != '' && $row['old_trade'] != null && $row['old_trade'] != 0){
            $newcost = $row['old_trade'];
        }
        elseif($row['old_mrsp'] != 'NULL' && $row['old_mrsp'] != '' && $row['old_mrsp'] != null && $row['old_mrsp'] != 0){
            $newcost = $row['old_mrsp'];
        }

   if($uploadId != null){
    if($product->thumbnail_img == null){
        $product->thumbnail_img = $uploadId;
    }
    if(json_decode($product->photos)){
        $productimages =  json_decode($product->photos, true);
        $productimages[] = $uploadId;
        $product->photos = json_encode($productimages);
    }else{
        $productimages[] = $uploadId;
        $product->photos = json_encode($productimages);
    }

    $product->save();
   }
        if($newcost == 0){
            $newcost = $product->unit_price;
        }
        return new ProductStock([
            'company' => $row['company'],
            'product_id' => $product->id,
            'variant' => str_replace(' ', '', $attributevalue->value),
            'sku' => $row['ch_item'],
            'ref_code' => $row['ref_code'],
            'status' => $row['status'],
            'user_entry' => $row['user_entry'],
            'user_modify' => $row['user_modify'],
            'modify_date' => $row['modify_date'],
            'price' => $newcost,
            'qty' => 10,
            'type_code' => $row['new_trade'],
            'new_mrsp' => $row['new_mrsp'],
            'old_cost' => $row['old_cost'],
            'old_trade' => $row['old_trade'],
            'old_mrsp' => $row['old_mrsp'],
            'image' => $uploadId,
        ]);
    }


    }catch(\Exception $e){
        dd($e, $row);
    }
    }
  }
}
