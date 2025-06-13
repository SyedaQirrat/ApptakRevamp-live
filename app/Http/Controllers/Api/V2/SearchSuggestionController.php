<?php

namespace App\Http\Controllers\Api\V2;


use App\Models\Search;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Shop;
use Illuminate\Http\Request;
use App\Models\Principal;
class SearchSuggestionController extends Controller
{
    public function getList(Request $request)
    {
        $query_key = $request->query_key;
        $type = $request->type;

        $search_query  = Search::select('id', 'query', 'count');
        if ($query_key != "") {
            $search_query->where('query', 'like', "%{$query_key}%");
        }
        $searches = $search_query->orderBy('count', 'desc')->limit(10)->get();

        if ($type == "product") {
            $product_query = Product::query();
            if ($query_key != "") {
                $product_query->where(function ($query) use ($query_key) {
                    foreach (explode(' ', trim($query_key)) as $word) {
                        $query->where('name', 'like', '%'.$word.'%')->orWhere('tags', 'like', '%'.$word.'%')->orWhereHas('product_translations', function($query) use ($word){
                            $query->where('name', 'like', '%'.$word.'%');
                        });
                    }
                });
            }

            $products = filter_products($product_query)->limit(3)->get();
        }

        if ($type == "brands") {
            $brand_query = Brand::query();
            if ($query_key != "") {
                $brand_query->where('name', 'like', "%$query_key%");
            }

            $brands = $brand_query->limit(3)->get();
        }

        if ($type == "sellers") {
            $shop_query = Shop::query();
            if ($query_key != "") {
                $shop_query->where('name', 'like', "%$query_key%");
            }

            $shops = $shop_query->limit(3)->get();
        }



        $items = [];

        //shop push
        if ($type == "sellers" &&  !empty($shops)) {
            foreach ($shops as  $shop) {
                $item = [];
                $item['id'] = $shop->id;
                $item['query'] = $shop->name;
                $item['count'] = 0;
                $item['type'] = "shop";
                $item['type_string'] = "Shop";

                $items[] = $item;
            }
        }

        //brand push
        if ($type == "brands" && !empty($brands)) {
            foreach ($brands as  $brand) {
                $item = [];
                $item['id'] = $brand->id;
                $item['query'] = $brand->name;
                $item['count'] = 0;
                $item['type'] = "brand";
                $item['type_string'] = "Brand";

                $items[] = $item;
            }
        }
    
        //product push
        if ($type == "product" &&  !empty($products)) {
            foreach ($products as  $product) {
                $item = [];
                $item['id'] = $product->id;
                $item['query'] = $product->name;
                $item['count'] = 0;
                $item['type'] = "product";
                $item['type_string'] = "Product";

                $items[] = $item;
            }
        }

        //search push
        if (!empty($searches)) {
            foreach ($searches as  $search) {
                $item = [];
                $item['id'] = $search->id;
                $item['query'] = $search->query;
                $item['count'] = intval($search->count);
                $item['type'] = "search";
                $item['type_string'] = "Search";

                $items[] = $item;
            }
        }

        return $items; // should return a valid json of search list;
    }

    public function search(Request $request){
        $query = (string) $request->keyword;
        if($query != ''){
            $products_query = Product::where('published', 1)
                ->where(function ($q) use ($query) {
                    $words = explode(' ', trim($query));
                    $q->where(function ($q) use ($words) {
                        foreach ($words as $word) {
                            $q->whereRaw('LOWER(name) LIKE LOWER(?)', ['%' . $word . '%']);
                        }
                    });
                    // ->orWhereHas('category', function ($q) use ($words) {
                    //     foreach ($words as $word) {
                    //         $q->orWhere('name', 'like', '%' . $word . '%');
                    //     }
                    // })
                    // ->orWhereHas('brand', function ($q) use ($words) {
                    //     foreach ($words as $word) {
                    //         $q->orWhere('name', 'like', '%' . $word . '%');
                    //     }
                    // });

                    // ->orWhere(function ($q) use ($words) {
                    //     foreach ($words as $word) {
                    //         $q->orWhere('tags', 'like', '%' . $word . '%');
                    //     }
                    // });
                    // ->orWhereHas('product_translations', function ($q) use ($words) {
                    //     foreach ($words as $word) {
                    //         $q->orWhere('name', 'like', '%' . $word . '%');
                    //     }
                    // });
                    // ->orWhereHas('stocks', function ($q) use ($words) {
                    //     foreach ($words as $word) {
                    //         $q->orWhere('sku', 'like', '%' . $word . '%');
                    //     }
                    // });
                });

            
            $case1 = $query . '%';
            $case2 = '%' . $query . '%';

            $products_query->orderByRaw("CASE
                    WHEN name LIKE '$case1' THEN 1
                    WHEN name LIKE '$case2' THEN 2
                    ELSE 3
                    END");

            $products = $products_query->limit(10)->get(); 

            $productsData = $products->map(function($product) {
                $principal = 'N/A';
                if (!empty($product->principle_id)) {
                    $principal = Principal::where('id', $product->principle_id)->value('name') ?? 'N/A';
                    \Log::info('Principal Name:', ['name' => $principal]);
                }
                $price = 'N/A';
           
                return [
                    'suggested_keyward' => $product->name,
                    'price' => $this->home_discounted_base_price1($product),
                    'brand_name' => $principal,
                    'slug' => $product->slug,
                    'product_image'=> uploaded_asset($product->thumbnail_img),
                ];
            });
            
            return response()->json([
                'RESULT' => 'Succeed',
                'STATUS_CODE' => '1',
                'STATUS_MESSAGE' => 'Execution was successful.You can proceed',
                'data' => $productsData
            ], 200);
            // $names = $products->pluck('name');
            // $price = $products->pluck('new_mrsp');
            // return response()->json(['RESULT' => "Succeed",
            // "STATUS_CODE" => "1",
            // "STATUS_MESSAGE" =>"Execution was successful.You can proceed", 'DATA' => $names],200);
        }
    }

    public function home_discounted_base_price1($product, $formatted = true)
    {
        $price = $product->unit_price;
        $tax = 0;

        $discount_applicable = false;

        if ($product->discount_start_date == null) {
            $discount_applicable = true;
        } elseif (
            strtotime(date('d-m-Y H:i:s')) >= $product->discount_start_date &&
            strtotime(date('d-m-Y H:i:s')) <= $product->discount_end_date
        ) {
            $discount_applicable = true;
        }

        if ($discount_applicable) {
            if ($product->discount_type == 'percent') {
                $price -= ($price * $product->discount) / 100;
            } elseif ($product->discount_type == 'amount') {
                $price -= $product->discount;
            }
        }

        foreach ($product->taxes as $product_tax) {
            if ($product_tax->tax_type == 'percent') {
                $tax += ($price * $product_tax->tax) / 100;
            } elseif ($product_tax->tax_type == 'amount') {
                $tax += $product_tax->tax;
            }
        }
        $price += $tax;

        return $price;
    }
}
