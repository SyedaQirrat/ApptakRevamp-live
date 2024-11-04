<?php

namespace App\Imports;

use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;
use App\Models\Upload;
use App\Models\ParentCategory;
use App\Models\Brand;
use App\Models\Color;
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
        if ($row['company'] != '') {
            try {
                $uploadPath = '';
                $file_name = '';
                $extensions = '';
                $fileSize = 0;
                if(check_starting_character(trim($row['ch_item'])) == 1){
                    if (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.png')) {
                        $file_name = trim($row['ch_item']).'.png';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'png';
                        $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['ch_item']) . '.png');
                    } elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpg')) {
                        $file_name = trim($row['ch_item']).'.jpg';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'jpg';
                        $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['ch_item']) . '.jpg');
                    } elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpeg')) {
                        $file_name = trim($row['ch_item']).'.jpeg';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'jpeg';
                        $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['ch_item']) . '.jpeg');
                    } elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.webp')) {
                        $file_name = trim($row['ch_item']).'.webp';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'webp';
                        $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['ch_item']) . '.webp');
                    }
                }
                else if(check_starting_character(trim($row['ch_item'])) == 2){
                    if (file_exists(public_path().'/uploads/all/0'.trim($row['ch_item']).'.png')) {
                        $file_name = trim($row['ch_item']).'.png';
                        $uploadPath = 'uploads/all/0'.$file_name;
                        $extensions = 'png';
                        $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['ch_item']).'.png');
                    }
                    elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.png')) {
                        $file_name = trim($row['ch_item']).'.png';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'png';
                        $fileSize = filesize(public_path().'/uploads/all/'.trim($row['ch_item']).'.png');
                    }  
                    elseif (file_exists(public_path().'/uploads/all/0'.trim($row['ch_item']).'.jpg')) {
                        $file_name = trim($row['ch_item']).'.jpg';
                        $uploadPath = 'uploads/all/0'.$file_name;
                        $extensions = 'jpg';
                        $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['ch_item']).'.jpg');
                    } 
                    elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpg')) {
                        $file_name = trim($row['ch_item']).'.jpg';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'jpg';
                        $fileSize = filesize(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpg');
                    } 
                    elseif (file_exists(public_path().'/uploads/all/0'.trim($row['ch_item']).'.jpeg')) {
                        $file_name = trim($row['ch_item']).'.jpeg';
                        $uploadPath = 'uploads/all/0'.$file_name;
                        $extensions = 'jpeg';
                        $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['ch_item']).'.jpeg');
                    } 
                    elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpeg')) {
                        $file_name = trim($row['ch_item']).'.jpeg';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'jpeg';
                        $fileSize = filesize(public_path().'/uploads/all/'.trim($row['ch_item']).'.jpeg');
                    } 
                    elseif (file_exists(public_path().'/uploads/all/0'.trim($row['ch_item']).'.webp')) {
                        $file_name = trim($row['ch_item']).'.webp';
                        $uploadPath = 'uploads/all/0'.$file_name;
                        $extensions = 'webp';
                        $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['ch_item']).'.webp');
                    }
                    elseif (file_exists(public_path().'/uploads/all/'.trim($row['ch_item']).'.webp')) {
                        $file_name = trim($row['ch_item']).'.webp';
                        $uploadPath = 'uploads/all/'.$file_name;
                        $extensions = 'webp';
                        $fileSize = filesize(public_path().'/uploads/all/'.trim($row['ch_item']).'.webp');
                    }
                }

                
                if ($uploadPath != '') {
                    // Upload::where('file_original_name',$file_name)->delete();
                    $upload = new Upload();
                    $upload->file_original_name = $file_name;
                    $upload->file_name = $uploadPath;
                    $upload->user_id = auth()->user()->id;
                    $upload->file_size = $fileSize;
                    $upload->extension = $extensions;
                    $upload->type = 'image';
                    $upload->save();
                }

                if (isset($upload)) {
                    $uploadId = $upload->id;
                } else {
                    $uploadId = null;
                }            

                $attribute = Attribute::where('name' , 'Variant Attribute')->first();
                if(!$attribute){
                    $attribute = Attribute::create(['name' => 'Variant Attribute']);
                }
                $attributevalue = AttributeValue::where('value', $row['ch_item_full_name'])->where('attribute_id', $attribute->id)->first();
                if (!$attributevalue) {
                    $attributevalue = AttributeValue::create([
                        'value' => $row['ch_item_full_name'],
                        'attribute_id' => $attribute->id,
                    ]);
                }

                $product = Product::where('item_code', $row['item'])->first();
                if ($product) {
                    // if (json_decode($product->attributes)) {
                    //     $attributes_data = json_decode($product->attributes);
                    //     if ($attributes_data) {
                    //         if (!in_array($attribute->id, $attributes_data)) {
                    //             $attributes_data[] = $attribute->id;
                    //             $product->attributes =  json_encode($attributes_data);
                    //             $product->save();
                    //         }
                    //     } else {
                    //         $attributes_data[] = $attribute->id;
                    //         $product->attributes =  json_encode($attributes_data);
                    //         $product->save();
                    //     }
                    // } 
                    // else {
                    //     $attributes_data[] = $attribute->id;
                    //     $product->attributes =  json_encode($attributes_data);
                    //     $product->save();
                    // }                    
                    // $attributes_data_choices = json_decode($product->choice_options,true);
                    // if (isset($attributes_data_choices)) {
                    //     $tempArray = [];
                    //     if(isset($attributes_data_choices[0]['values'])){
                    //         $tempArray = $attributes_data_choices[0]['values'];
                    //     };                    
                    //     $tempArray[] = $attributevalue->value;
                    //     $newAttributes_data_choices = [
                    //         'attribute_id' => $attribute->id,
                    //         'values' => $tempArray,
                    //     ];
                    //     $product->choice_options = '['.json_encode($newAttributes_data_choices).']';
                    //     $product->save();
                    // } 
                    // else {
                    //     $attributes_data_choices = [
                    //         'attribute_id' => $attribute->id,
                    //         'values' => [$attributevalue->value],
                    //     ];
                    //     $product->choice_options = '['.json_encode($attributes_data_choices).']';
                    //     $product->save();
                    // }

                
                    $productimages = [];
                    if ($uploadId != null) {
                        \Log::info('Product Id : '.$product->item_code);
                        if ($product->thumbnail_img == null) {
                            $product->thumbnail_img = $uploadId;
                        }
                        if (json_decode($product->photos)) {
                            $productimages =  json_decode($product->photos, true);
                            $productimages[] = $uploadId;
                            $product->photos = json_encode($productimages);
                        } else {
                            $productimages[] = $uploadId;
                            $product->photos = json_encode($productimages);
                        }

                        $product->save();
                    }
                    else{
                        \Log::info($row['ch_item'].' image not found');
                    }                                    

                    $productStock = ProductStock::where('product_id',$product->id)->where('variant',str_replace(' ', '', $attributevalue->value))->first();
                    if($productStock != null){
                        return $productStock;
                    }
                    else{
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
                            'price' => $row['old_mrsp'],
                            'qty' => 1000,
                            'new_mrsp' => $row['old_mrsp'],
                            'old_mrsp' => $row['old_mrsp'],
                            'old_cost' => $row['old_cost'],
                            'old_trade' => $row['old_trade'],
                            'image' => $uploadId,
                        ]);
                    }
                }
            } 
            catch (\Exception $e) {
                \Log::error($e->getMessage());
            }
        }
    }
}
