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
use App\Models\ProductFormName;
use App\Models\PackingForm;
use App\Models\PackSize;
use DB;
use App\Models\AdditionalDetailCode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
    if($row['company'] != ''){
        $catproductId = null;
        $parrentcatproductId = null;
        $brandproductId = null;
        $subbrandproductId = null;
        $divisionId = null;
        $principalsId = null;
        $subgroupsId = null;
        $productformnameId = null;
        $packingformId = null;
        $packingsizeId = null;
        $addiotionaldetailcodes = null;
        $sellerId = null;
        $cat_ids_array = array();
        $products_array = array();


    if(isset($row['sub_cat']) && $row['sub_cat'] != null){
        $catId = Category::where('name', $row['sub_cat'])->first();
        if(!$catId){
            // try{
            //     $catId = Category::create([
            //         'name' => $row['sub_cat'],
            //         'slug' => Str::slug($row['sub_cat']),
            //     ]);
            // }catch(\Exception $e){
            // }
          
        }else{
            $catproductId =  $catId->id;           
        }
    }

    if(isset($row['cat']) && $row['cat'] != null){
        $catId = ParentCategory::where('category_name', $row['cat'])->first();
        if(!$catId){
            try{
                $catId = ParentCategory::create([
                    'category_name' => $row['cat'],
                    'slug' => Str::slug($row['cat']),
                    'color_code' => '#0C4DA2',
                    'icon' => 'la la-shopping-cart la-2x opacity-80',
                    'child_cat_ids' => json_encode($cat_ids_array),
                ]);
            }catch(\Exception $e){
            }
        } 

        if(json_decode($catId->child_cat_ids)){
             $categories_data = json_decode($catId->child_cat_ids);
             if($categories_data && $catproductId != null){
                if(!in_array($catproductId, $categories_data)){
                    $categories_data[] = $catproductId;
                    $catId->child_cat_ids =  json_encode($categories_data);
                    $catId->save();
                }
             }else{
                $categories_data[] = $catproductId;
                $catId->child_cat_ids =  json_encode($categories_data);
                    $catId->save();
             }
        }else{
            $categories_data[] = $catproductId;
            $catId->child_cat_ids =  json_encode($categories_data);
            $catId->save();
        }
        $parrentcatproductId =  $catId->id;           
    }

    if(isset($row['item5_name']) && $row['item5_name'] != null){
        $brandproductId = Brand::where('name', $row['item5_name'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = Brand::create([
                    'name' => $row['item5_name'],
                    'slug' => Str::slug($row['item5_name']),
                    'top' => 0,
                ]);
            }catch(\Exception $e){
                dd($e, $row);
            }
        
        }   
        $brandproductId =  $brandproductId->id;           
    }

    if(isset($row['item6_name']) && $row['item6_name'] != null){
        $brandproductId = Brand::where('name', $row['item6_name'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = Brand::create([
                    'name' => $row['item6_name'] ?? 'N/A',
                    'slug' => Str::slug($row['item6_name']),
                    'top' => 0,
                ]);
            }catch(\Exception $e){
                dd($e, $row);
            }
        
        }   
        $subbrandproductId =  $brandproductId->id;           
    }

    if(isset($row['principal']) && $row['principal'] != null){
        $brandproductId = Principal::where('name', $row['principal'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = Principal::create([
                    'name' => $row['principle'],
                ]);
            }catch(\Exception $e){
                dd($e);
            }
        
        }   
        $principalsId =  $brandproductId->id;           
    }

    if(isset($row['type']) && $row['type'] != null || $row['type'] != ''){
        $brandproductId = ProductFormName::where('name', $row['type'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = ProductFormName::create([
                    'name' => $row['type'],
                ]);
            }catch(\Exception $e){
                dd($e, $row);
            }
        
        }   
        $productformnameId =  $brandproductId->id;           
    }

    if(isset($row['item7_name']) && $row['item7_name'] != null &&  $row['item7_name'] != ''){
        $brandproductId = PackingForm::where('name', $row['item7_name'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = PackingForm::create([
                    'name' => $row['item7_name'],
                ]);
            }catch(\Exception $e){
                dd($e, $row);
            }
        
        }   
        $packingformId =  $brandproductId->id;           
    }

    if(isset($row['item8_name']) && $row['item8_name'] != null){
        $brandproductId = PackSize::where('name', $row['item8_name'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = PackSize::create([
                    'name' => $row['item8_name']
                ]);
            }catch(\Exception $e){
                dd($e);
            }
        
        }   
        $packingsizeId =  $brandproductId->id;           
    }

    if(isset($row['item9']) && $row['item9'] != null){
        $brandproductId = AdditionalDetailCode::where('code', $row['item9'])->first();
        if(!$brandproductId){
            try{
                $brandproductId = AdditionalDetailCode::create([
                    'name' => $row['item9_name'],
                ]);
            }catch(\Exception $e){
                dd($e);
            }
        
        }   
        $addiotionaldetailcodes =  $brandproductId->id;           
    }

    if(isset($row['item5_name']) && $row['item5_name'] != null){
        $brandId = Brand::where('name', $row['item5_name'])->first();
        if(!$brandId){
            try{
                $brandId = Brand::create([
                    'name' => $row['item5_name'],
                    'slug' => Str::slug($row['item5_name']),
                ]);
            }catch(\Exception $e){
                dd($e);
            }
          
        }   
        $brandproductId =  $brandId->id;           
    }

    if(isset($row['seller']) && $row['seller'] != null){
        $brandId = SellerModel::where('name', $row['seller'])->first();
        if(!$brandId){
            try{
                $brandId = SellerModel::create([
                    'name' => $row['seller'],
                ]);
            }catch(\Exception $e){
                dd($e);
            }
          
        }   
        $sellerId =  $brandId->id;           
    }
    if($row['entry_date'] == null || $row['entry_date'] == '' || $row['entry_date'] == 'NULL'){
        $row['entry_date'] = date('Y-m-d h:i:s', time());
    }

    if($row['modify_date'] == null || $row['modify_date'] == '' || $row['modify_date'] = 'NULL'){
        $row['modify_date'] = date('Y-m-d h:i:s', time());
    }
    try{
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

        return new Product([
            'company' => $row['company'],
            'packing_form_code' => $row['item7'],
            'pack_sizes_code' => $row['item8'],
            'brand_code' => $row['item5'],
            'sub_brand_code' => $row['item6'],
            'additional_code' => $row['item9'],
            'principal_code' => $row['item2'],
            'item_code' => $row['item'],
            'parent_category_code' => $row['item1'],
            'category_code' => $row['item3'],
            'type_code' => $row['item4'],
            'name' => $row['item_full_name'],
            'item_short_name' => $row['item_short_name'],
            'unit_price' => $newcost,
            'new_trade' => $row['new_trade'],
            'new_mrsp' => $row['new_mrsp'],
            'old_cost' => $row['old_cost'],
            'old_trade' => $row['old_trade'],
            'old_mrsp' => $row['old_mrsp'],
            'principle_id' => $principalsId,
            'product_form_id' => $productformnameId,
            'packing_form_id' => $packingformId,
            'pack_size_id' => $packingsizeId,
            'additional_code_id' => $addiotionaldetailcodes,
            'ref_code' => $row['ref_code'],
            'status' => $row['status'],
            'user_entry' => $row['user_entry'],
            'user_modify' => $row['user_modify'],
            'delivery' => $row['delivery'],
            'prescription' => $row['prescription'],
            'seller' => $sellerId,
            'slug'=> Str::slug($row['item_full_name'], '-'),
            'rating' => 0,
            'parent_category' => $parrentcatproductId,
            'category_id' => $catproductId,
            'brand_id' => $brandproductId,
            'sub_brand_id' => $subbrandproductId,
            'attributes' => json_encode($products_array),
            'photos' => json_encode($products_array),
            'colors' => json_encode($products_array),
            'choice_options' => json_encode($products_array),
            'todays_deal' => 0,
            'todays_deal' => 0,
            'published' => 1,
            'approved' => 1,
            'stock_visibility_state' => 'quantity',
            'delivery' => $row['delivery'],
            'prescription' => '1',
            'seller' => $row['seller'],
            'created_at' => $row['entry_date'],
            'updated_at' => $row['modify_date'],
            'added_by' => auth()->user()->name,
            'user_id' => auth()->user()->id,
        ]);
    }catch(\Exception $e){
        dd($e, $row);
    }
    }
  }
}
