<?php

namespace App\Http\Controllers;

use App\Imports\AreasImport;
use App\Imports\DepoImport;
use App\Imports\CategoryImport;
use App\Imports\CitiesImport;
use App\Imports\CountriesImport;
use App\Imports\RolesImport;
use App\Imports\OrderDetailsImport;
use App\Imports\ProductVariationsImport;
use App\Imports\OrderHeadImport;
use App\Imports\ProvinancsImport;
use App\Imports\CustomersImport;
use App\Imports\StatesImport;
use App\Imports\OrdersImport;
use App\Imports\ProductsImport;
use App\Imports\UsersImport;
use App\Models\Product;
use App\Models\OrderDetail;
use App\Models\Area;
use App\Models\Category;
use App\Models\Upload;
use App\Models\AttributeValue;
use App\Models\City;
use App\Models\Country;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use App\Models\ProductStock;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Brand;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import(){
        return view('import');
    }

    public function product_import(){
        return view('backend.import.product');
    }

    public function importStore(Request $request){
//        Country::truncate();
//        Excel::import(new CountriesImport(), request()->file('file'));
//        State::truncate();
//        Excel::import(new StatesImport(), request()->file('file'));
//        City::truncate();
//        Excel::import(new CitiesImport(), request()->file('file'));
//        Area::truncate();
//        Excel::import(new AreasImport(), request()->file('file'));
//        Excel::import(new RolesImport(), request()->file('file'));
//        Excel::import(new UsersImport(), request()->file('file'));
//        Category::truncate();

        Excel::import(new CategoryImport(), request()->file('file'));

    }

      public function importCategoryStore(Request $request){
               Category::truncate();
                Excel::import(new CategoryImport(), request()->file('file'));
        
            }

    public function importProductStore(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000); // 
        Product::truncate();
        Excel::import(new ProductsImport(), request()->file('file'));
    }
    

    public function importOrderStore(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        Order::truncate();
        OrderDetail::truncate();
        Excel::import(new OrdersImport(), request()->file('file'));
    }

    public function importProvinces(Request $request){
        Excel::import(new AreasImport(), request()->file('file'));
      //  Excel::import(new ProvinancsImport(), request()->file('file'));

//       Excel::import(new DepoImport(), request()->file('file'));
       // Excel::import(new AreasImport(), request()->file('file'));
    }

    public function importOrderDetailsStore(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        Excel::import(new OrderDetailsImport(), request()->file('file'));
    }

    public function importOrderHeadStore(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        Excel::import(new OrderHeadImport(), request()->file('file'));
    }

    public function importCustomersStore(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        Excel::import(new CustomersImport(), request()->file('file'));
    }

    public function productAttributesImport(){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
       // Upload::truncate();
        AttributeValue::truncate();
        Excel::import(new ProductVariationsImport(), request()->file('file'));
    }

    public function productMapping(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        $products = Product::all();
        foreach($products as $product){
            $uplaodpath = '';
            $extensions = '';
            if (file_exists(public_path().'/uploads/all/'.trim($product->item_code).'.png')) {
                $uplaodpath = trim($product->item_code).'.png';
                $extensions = 'png';
            }elseif(file_exists(public_path().'/uploads/all/'.trim($product->item_code).'.jpg')){
                $uplaodpath = trim($product->item_code).'.jpg';
                $extensions = 'jpg';
            }elseif(file_exists(public_path().'/uploads/all/'.trim($product->item_code).'.jpeg')){
                $uplaodpath = trim($product->item_code).'.jpeg';
                $extensions = 'jpeg';
            }elseif(file_exists(public_path().'/uploads/all/'.trim($product->item_code).'.webp')){
                $uplaodpath = trim($product->item_code).'.webp';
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
             }else{
                $upload = null;
             }
    
             if(isset($upload) && $upload != null){
                $uploadId = $upload->id;
                $product->thumbnail_img = $uploadId;
                    if(json_decode($product->photos)){
                        $productimages =  json_decode($product->photos, true);
                        $productimages[] = $uploadId;
                        $product->photos = json_encode($productimages);
                    }else{
                        $productimages[] = $uploadId;
                        $product->photos = json_encode($productimages);
                  }
                  $product->save();
             }else{
                $uploadId = null;
             }

             
        }
    }

    public function productMappingTwo(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        $products = Product::all();
        foreach($products as $product){
            $uplaodpath = '';
            $extensions = '';
            if($product->thumbnail_img == null || $product->thumbnail_img == ''){
                $stock = ProductStock::where('product_id', $product->id)->where('image', '!=', null)->first();
                if($stock){
                    $product->thumbnail_img = $stock->image;
                    $product->save();
                }
            }
           
        }
    }


    public function OrderPriceChanging(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
       $orders = Order::withCount('orderDetails')->get();
       foreach($orders as $order){
        if($order->order_details_count == 0){
            $order->delete();
        }
       }
       dd('done');
       foreach($orders as $order){
        $order->grand_total = $order->orderDetails->sum('price');
        $order->save();
       }
    }

    public function removeBrands(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        $products = Product::all();
        foreach($products as $product){
            $brand = Brand::where('id', $product->sub_brand_id)->first();
            if($brand){
                $brand->delete();
            }
        }
    }

    public function updateProductsMetas(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        $products = Product::all();
        foreach($products as $product){
            $product->meta_title = $product->name;
            $product->save();
        }
    }

    public function updateCategoryMetas(Request $request){
        ini_set('memory_limit', -1);
        set_time_limit(30000);
        $categories = Category::all();
        foreach($categories as $category){
            $category->meta_title = $category->name;
            $category->save();
        }
    }
    
}
