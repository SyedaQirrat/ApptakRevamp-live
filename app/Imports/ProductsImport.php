<?php

namespace App\Imports;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;
use App\Models\ParentCategory;
use App\Models\Brand;
use App\Models\Division;
use App\Models\SellerModel;
use App\Models\Principal;
use App\Models\ProductStock;
use App\Models\ProductFormName;
use App\Models\PackingForm;
use App\Models\PackSize;
use App\Models\AdditionalDetailCode;
use App\Models\Upload;
use DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row){
        try{
            $checkProduct = Product::where('name',$row['name'])->first();
            if(isset($checkProduct)){
                $checkProduct->update([
                    'item_code' => $row['item_code'],
                    'sell_category' => $row['sell_category'],
                    'division_id' => $row['division_id']
                ]);
                return $checkProduct;
            }
        }
        catch(\Exception $e){
            \Log::error($e->getMessage());
        }
        
        // if($row['company'] != ''){
        //     try{
        //         $catproductId = null;
        //         $brandproductId = null;
        //         $subbrandproductId = null;
        //         $divisionId = null;
        //         $principalsId = null;
        //         $subgroupsId = null;
        //         $productformnameId = null;
        //         $packingformId = null;
        //         $packingsizeId = null;
        //         $addiotionaldetailcodes = null;
        //         $sellerId = null;
        //         $cat_ids_array = array();
        //         $products_array = array();

        //         // if(isset($row['item1_name']) && $row['item1_name'] != null){
        //         //     $division = Division::where('name', $row['item1_name'])->first();
        //         //     if(!$division){
        //         //         try{
        //         //             $division = Division::create(['name' => $row['item1_name']]);
        //         //             $divisionId = $division->id;
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }
        //         //     $divisionId = $division->id;
        //         // }

        //         // if(isset($row['product_category']) && $row['product_category'] != null && $row['product_category'] != ''){
        //         //     $category = Category::where('name',ltrim(rtrim($row['product_category'])))->first();
        //         //     if(!$category){
        //         //         try{
        //         //             $category = Category::create([
        //         //                 'name' => ltrim(rtrim($row['product_category'])),
        //         //                 'slug'=> Str::slug(ltrim(rtrim($row['product_category'])), '-'),
        //         //                 'level' => 0,
        //         //                 'parent_id'=> $divisionId ?? 0,
        //         //                 'order_level' => 0,
        //         //                 'commision_rate' => 0.00,
        //         //                 'banner' => NULL,
        //         //                 'icon' => NULL,
        //         //                 'featured' => 1,
        //         //                 'top' => 0,
        //         //                 'digital'=> 0,
        //         //                 'code'=> NULL,
        //         //                 'meta_title' => $row['cat_name'],
        //         //                 'meta_description' => NULL,
        //         //                 'created_at' => \Carbon\Carbon::now(),
        //         //                 'updated_at' => \Carbon\Carbon::now(),
        //         //                 'status' => 1,
        //         //                 'top_banner' => NULL,
        //         //                 'top_homepage' => NULL,
        //         //                 'meta_title' => ltrim(rtrim($row['product_category'])),
        //         //             ]);
        //         //             $catproductId = $category->id;
        //         //         }
        //         //         catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }    
        //         //     if($category->level == 0 && $category->parent_id == 0){
        //         //         $category->parent_id = $divisionId ?? 0;
        //         //         $category->save();
        //         //     }
        //         //     $catproductId = $category->id;
        //         // }

        //         // if(isset($row['item2_name']) && $row['item2_name'] != null){
        //         //     $principal = Principal::where('name', $row['item2_name'])->first();
        //         //     if(!$principal){
        //         //         try{
        //         //             $principal = Principal::create(['name' => $row['item2_name']]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }   
        //         //     $principalsId =  $principal->id;           
        //         // }

        //         // if(isset($row['item5_name']) && $row['item5_name'] != null){
        //         //     $brand = Brand::where('name', $row['item5_name'])->first();
        //         //     if(!$brand){
        //         //         try{
        //         //             $brand = Brand::create([
        //         //                 'name' => $row['item5_name'],
        //         //                 'slug' => Str::slug($row['item5_name']),
        //         //                 'top' => 0,
        //         //             ]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }   
        //         //     $brandproductId =  $brand->id;           
        //         // }

        //         // if(isset($row['item6_name']) && $row['item6_name'] != null){
        //         //     $subBrand = Brand::where('name', $row['item6_name'])->first();
        //         //     if(!$subBrand){
        //         //         try{
        //         //             $subBrand = Brand::create([
        //         //                 'name' => $row['item6_name'] ?? 'N/A',
        //         //                 'slug' => Str::slug($row['item6_name']),
        //         //                 'top' => 0,
        //         //             ]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
                    
        //         //     }   
        //         //     $subbrandproductId =  $subBrand->id;           
        //         // }

        //         // if(isset($row['item4_name']) && $row['item4_name'] != null || $row['item4_name'] != ''){
        //         //     $productForm = ProductFormName::where('name', $row['item4_name'])->first();
        //         //     if(!$productForm){
        //         //         try{
        //         //             $productForm = ProductFormName::create(['name' => $row['item4_name']]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }   
        //         //     $productformnameId =  $productForm->id;           
        //         // }

        //         // if(isset($row['item7_name']) && $row['item7_name'] != null &&  $row['item7_name'] != ''){
        //         //     $packingForm = PackingForm::where('name', $row['item7_name'])->first();
        //         //     if(!$packingForm){
        //         //         try{
        //         //             $packingForm = PackingForm::create(['name' => $row['item7_name']]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }   
        //         //     $packingformId =  $packingForm->id;           
        //         // }

        //         // if(isset($row['item8_name']) && $row['item8_name'] != null){
        //         //     $packSize = PackSize::where('name', $row['item8_name'])->first();
        //         //     if(!$packSize){
        //         //         try{
        //         //             $packSize = PackSize::create(['name' => $row['item8_name']]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }   
        //         //     $packingsizeId =  $packSize->id;           
        //         // }

        //         // if(isset($row['item9']) && $row['item9'] != null){
        //         //     $additionalDetail = AdditionalDetailCode::where('code', $row['item9'])->first();
        //         //     if(!$additionalDetail){
        //         //         try{
        //         //             $additionalDetail = AdditionalDetailCode::create(['name' => $row['item9_name']]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }   
        //         //     $addiotionaldetailcodes =  $additionalDetail->id;           
        //         // }

        //         // if(isset($row['seller']) && $row['seller'] != null){
        //         //     $seller = SellerModel::where('name', $row['seller'])->first();
        //         //     if(!$seller){
        //         //         try{
        //         //             $seller = SellerModel::create(['name' => $row['seller']]);
        //         //         }catch(\Exception $e){
        //         //             \Log::error($e->getMessage());
        //         //         }
        //         //     }
        //         //     $sellerId =  $seller->id;           
        //         // }
        //         // else{
        //         //     $sellerId = auth()->user()->id;
        //         // }
                
        //         // if($row['entry_date'] == null || $row['entry_date'] == '' || $row['entry_date'] == 'NULL'){
        //         //     $row['entry_date'] = date('Y-m-d h:i:s', time());
        //         // }

        //         // if($row['modify_date'] == null || $row['modify_date'] == '' || $row['modify_date'] = 'NULL'){
        //         //     $row['modify_date'] = date('Y-m-d h:i:s', time());
        //         // }
    
        //         // $uploadPath = '';
        //         // $file_name = '';
        //         // $extensions = '';
        //         // $fileSize = 0;
        //         // if(check_starting_character(trim($row['item'])) == 1){
        //         //     if (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.png')) {
        //         //         $file_name = trim($row['item']).'.png';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'png';
        //         //         $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['item']) . '.png');
        //         //     } elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.jpg')) {
        //         //         $file_name = trim($row['item']).'.jpg';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'jpg';
        //         //         $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['item']) . '.jpg');
        //         //     } elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.jpeg')) {
        //         //         $file_name = trim($row['item']).'.jpeg';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'jpeg';
        //         //         $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['item']) . '.jpeg');
        //         //     } elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.webp')) {
        //         //         $file_name = trim($row['item']).'.webp';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'webp';
        //         //         $fileSize = filesize(public_path() . '/uploads/all/' . trim($row['item']) . '.webp');
        //         //     }
        //         // }
        //         // else if(check_starting_character(trim($row['item'])) == 2){
        //         //     if (file_exists(public_path().'/uploads/all/0'.trim($row['item']).'.png')) {
        //         //         $file_name = trim($row['item']).'.png';
        //         //         $uploadPath = 'uploads/all/0'.$file_name;
        //         //         $extensions = 'png';
        //         //         $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['item']).'.png');
        //         //     }
        //         //     elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.png')) {
        //         //         $file_name = trim($row['item']).'.png';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'png';
        //         //         $fileSize = filesize(public_path().'/uploads/all/'.trim($row['item']).'.png');
        //         //     }  
        //         //     elseif (file_exists(public_path().'/uploads/all/0'.trim($row['item']).'.jpg')) {
        //         //         $file_name = trim($row['item']).'.jpg';
        //         //         $uploadPath = 'uploads/all/0'.$file_name;
        //         //         $extensions = 'jpg';
        //         //         $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['item']).'.jpg');
        //         //     } 
        //         //     elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.jpg')) {
        //         //         $file_name = trim($row['item']).'.jpg';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'jpg';
        //         //         $fileSize = filesize(public_path().'/uploads/all/'.trim($row['item']).'.jpg');
        //         //     } 
        //         //     elseif (file_exists(public_path().'/uploads/all/0'.trim($row['item']).'.jpeg')) {
        //         //         $file_name = trim($row['item']).'.jpeg';
        //         //         $uploadPath = 'uploads/all/0'.$file_name;
        //         //         $extensions = 'jpeg';
        //         //         $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['item']).'.jpeg');
        //         //     } 
        //         //     elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.jpeg')) {
        //         //         $file_name = trim($row['item']).'.jpeg';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'jpeg';
        //         //         $fileSize = filesize(public_path().'/uploads/all/'.trim($row['item']).'.jpeg');
        //         //     } 
        //         //     elseif (file_exists(public_path().'/uploads/all/0'.trim($row['item']).'.webp')) {
        //         //         $file_name = trim($row['item']).'.webp';
        //         //         $uploadPath = 'uploads/all/0'.$file_name;
        //         //         $extensions = 'webp';
        //         //         $fileSize = filesize(public_path().'/uploads/all/0'.trim($row['item']).'.webp');
        //         //     }
        //         //     elseif (file_exists(public_path().'/uploads/all/'.trim($row['item']).'.webp')) {
        //         //         $file_name = trim($row['item']).'.webp';
        //         //         $uploadPath = 'uploads/all/'.$file_name;
        //         //         $extensions = 'webp';
        //         //         $fileSize = filesize(public_path().'/uploads/all/'.trim($row['item']).'.webp');
        //         //     }
        //         // }

        //         // if ($uploadPath != '') {
        //         //     $upload = new Upload();
        //         //     $upload->file_original_name = $file_name;
        //         //     $upload->file_name = $uploadPath;
        //         //     $upload->user_id = auth()->user()->id;
        //         //     $upload->file_size = $fileSize;
        //         //     $upload->extension = $extensions;
        //         //     $upload->type = 'image';
        //         //     $upload->save();
        //         // }

        //         // if (isset($upload)) {
        //         //     $uploadId = $upload->id;
        //         // } else {
        //         //     $uploadId = null;
        //         // }

        //         $checkProduct = Product::where('item_code',$row['item'])->first();            
        //         if(isset($checkProduct) && $checkProduct != null){
        //             // if ($uploadId != null) {
        //             //     if ($checkProduct->thumbnail_img == null) {
        //             //         $checkProduct->thumbnail_img = $uploadId;
        //             //     }
        //             //     if (json_decode($checkProduct->photos)) {
        //             //         $productimages =  json_decode($checkProduct->photos, true);
        //             //         $productimages[] = $uploadId;
        //             //         $checkProduct->photos = json_encode($productimages);
        //             //     } else {
        //             //         $productimages[] = $uploadId;
        //             //         $checkProduct->photos = json_encode($productimages);
        //             //     }

        //             //     $checkProduct->save();
        //             // }

        //             $checkProduct->update([
        //                 ''
        //             ]);

        //             // $checkProduct->update([
        //             //     'unit_price' => $row['old_mrsp'],
        //             //     'new_trade' => $row['new_trade'],
        //             //     'new_mrsp' => $row['old_mrsp'],
        //             //     'old_cost' => $row['old_cost'],
        //             //     'old_trade' => $row['old_trade'],
        //             //     'old_mrsp' => $row['old_mrsp'],
        //             //     'category_id' => $catproductId,
        //             //     'brand_id' => $brandproductId,
        //             //     'sub_brand_id' => $subbrandproductId,
        //             //     'principle_id' => $principalsId,
        //             //     'division_id' => $divisionId,
        //             // ]);

        //             // $productStocks = ProductStock::where('product_id',$checkProduct->id)->get();
        //             // if(isset($productStocks)){
        //             //     foreach($productStocks as $productStock){
        //             //         $productStock->update([
        //             //             'price' => $row['old_mrsp'],
        //             //             'qty' => 1000,
        //             //             'new_mrsp' => $row['old_mrsp'],
        //             //             'old_mrsp' => $row['old_mrsp'],
        //             //             'old_cost' => $row['old_mrsp'],
        //             //             'old_trade' => $row['old_mrsp'],
        //             //         ]);
        //             //         \Log::info('Update Works');
        //             //     }                
        //             // }
        //             return $checkProduct;
        //         }
        //         else{
        //             $product = Product::create([
        //                 'company' => $row['company'],
        //                 'packing_form_code' => $row['item7'],
        //                 'pack_sizes_code' => $row['item8'],
        //                 'brand_code' => $row['item5'],
        //                 'sub_brand_code' => $row['item6'],
        //                 'additional_code' => $row['item9'],
        //                 'principal_code' => $row['item2'],
        //                 'item_code' => $row['item'],
        //                 'parent_category_code' => $row['item1'],
        //                 'category_code' => $row['item3'],
        //                 'type_code' => $row['item4'],
        //                 'name' => $row['item_full_name'],
        //                 'description' => $row['item_full_name'],
        //                 'item_short_name' => $row['item_short_name'],
        //                 'unit_price' => $row['old_mrsp'],
        //                 'new_trade' => $row['new_trade'],
        //                 'new_mrsp' => $row['old_mrsp'],
        //                 'old_cost' => $row['old_cost'],
        //                 'old_trade' => $row['old_trade'],
        //                 'old_mrsp' => $row['old_mrsp'],
        //                 'division_id' => $divisionId,
        //                 'principle_id' => $principalsId,
        //                 'product_form_id' => $productformnameId,
        //                 'packing_form_id' => $packingformId,
        //                 'pack_size_id' => $packingsizeId,
        //                 'additional_code_id' => $addiotionaldetailcodes,
        //                 'ref_code' => $row['ref_code'],
        //                 'status' => $row['status'],
        //                 'user_entry' => $row['user_entry'],
        //                 'user_modify' => $row['user_modify'],
        //                 'delivery' => $row['delivery'],
        //                 'prescription_needed' => $row['prescription'],
        //                 'prescription' => $row['prescription'],
        //                 'seller' => $sellerId,
        //                 'slug'=> Str::slug($row['item_full_name'], '-'),
        //                 'rating' => 0,
        //                 'discount_type' => isset($row['discount_type']) ? $row['discount_type'] : null,
        //                 'discount' => isset($row['discount_value']) ? $row['discount_value'] : null,
        //                 // 'parent_category' => $parentcatproductId,
        //                 'category_id' => $catproductId,
        //                 'brand_id' => $brandproductId,
        //                 'sub_brand_id' => $subbrandproductId,
        //                 'attributes' => json_encode([]),
        //                 'photos' => json_encode([]),
        //                 'colors' => json_encode([]),
        //                 'choice_options' => json_encode([]),
        //                 'todays_deal' => 0,
        //                 'published' => $row['status'] ?? 0,
        //                 'featured' => $row['status'] ?? 0,
        //                 'current_stock' => 1000,
        //                 'approved' => 1,
        //                 'stock_visibility_state' => 'quantity',
        //                 'created_at' => $row['entry_date'],
        //                 'updated_at' => $row['modify_date'],
        //                 'added_by' => auth()->user()->name,
        //                 'user_id' => auth()->user()->id,
        //             ]);

        //             // if ($uploadId != null) {
        //             //     if ($product->thumbnail_img == null) {
        //             //         $product->thumbnail_img = $uploadId;
        //             //     }
        //             //     if (json_decode($product->photos)) {
        //             //         $productimages =  json_decode($product->photos, true);
        //             //         $productimages[] = $uploadId;
        //             //         $product->photos = json_encode($productimages);
        //             //     } else {
        //             //         $productimages[] = $uploadId;
        //             //         $product->photos = json_encode($productimages);
        //             //     }
        //             //     $product->save();
        //             // }
        //             return $product;

        //         }
        //     }
        //     catch(\Exception $e){
        //         \Log::error($e->getMessage());
        //     }
        // }
    }
}
