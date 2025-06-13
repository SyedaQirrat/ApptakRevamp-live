<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Search;
use App\Models\Product;
use App\Models\Category;
use App\Models\Division;
use App\Models\ParentCategory;
use App\Models\Brand;
use App\Models\Principal;
use App\Models\Color;
use App\Models\Shop;
use App\Models\Attribute;
use App\Models\AttributeCategory;
use App\Utility\CategoryUtility;

class SearchController extends Controller
{
    public function index(Request $request, $category_id = null, $brand_id = null, $parentcategories = false, $main_image =  null, $principal = false)
    {
        $query = $request->keyword;
        $sort_by = $request->sort_by;
        $min_price = $request->min_price;
        $max_price = $request->max_price;
        $seller_id = $request->seller_id;
        $attributes = Attribute::all();
        $selected_attribute_values = array();
        $colors = Color::all();
        $selected_color = null;

        $conditions = ['published' => 1];

        if ($brand_id != null && !$principal) {
            $conditions = array_merge($conditions, ['brand_id' => $brand_id]);
        }
        if($brand_id != null && $principal){
            $conditions = array_merge($conditions, ['principle_id' => $brand_id]);
        }
        elseif ($request->brand != null) {
            $brand_id = (Brand::where('slug', $request->brand)->first() != null) ? Brand::where('slug', $request->brand)->first()->id : null;
            $conditions = array_merge($conditions, ['brand_id' => $brand_id]);
        }
        elseif ($request->principal != null) {
            $principal_id = (Principal::where('slug', $request->principal)->first() != null) ? Principal::where('slug', $request->principal)->first()->id : null;
            $conditions = array_merge($conditions, ['principle_id' => $principal_id]);
        }

        // if ($seller_id != null) {
        //     $conditions = array_merge($conditions, ['user_id' => Seller::findOrFail($seller_id)->user->id]);
        // }

        $products = Product::where($conditions);

        if ($category_id != null) {
            if($parentcategories){
                $products->where('division_id', $category_id);
            }
            else{
                $category_ids = [];
                $category_ids[] = $category_id;
                $ids = CategoryUtility::children_ids($category_id);                
                if(!empty($ids)){
                    array_push($category_ids, ...$ids);     
                }
                $products->whereIn('category_id', $category_ids);              
            }
            // $attribute_ids = AttributeCategory::whereIn('category_id', $category_ids)->pluck('attribute_id')->toArray();
            // $attributes = Attribute::whereIn('id', $attribute_ids)->get();
        } 
        else {
            // if ($query != null) {
            //     foreach (explode(' ', trim($query)) as $word) {
            //         $ids = Category::where('name', 'like', '%'.$word.'%')->pluck('id')->toArray();
            //         if (count($ids) > 0) {
            //             foreach ($ids as $id) {
            //                 $category_ids[] = $id;
            //                 array_merge($category_ids, CategoryUtility::children_ids($id));
            //             }
            //         }
            //     }
            //     $attribute_ids = AttributeCategory::whereIn('category_id', $category_ids)->pluck('attribute_id')->toArray();
            //     $attributes = Attribute::whereIn('id', $attribute_ids)->get();
            // }
        }

        if ($min_price != null && $max_price != null) {
            $products->where('unit_price', '>=', $min_price)->where('unit_price', '<=', $max_price);
        }

        if ($query != null) {
            $searchController = new SearchController;
            $searchController->store($request);

            $products->where(function ($q) use ($query) {
                foreach (explode(' ', trim($query)) as $word) {
                    $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%'])
                    ->orWhereHas('principal', function ($q) use ($word) {
                        $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    })
                    ->orWhere(function ($q) use ($word) {
                        $q->whereDoesntHave('principal')
                        ->whereHas('category', function ($q) use ($word) {
                            $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                        });
                    })
                    ->orWhere(function ($q) use ($word) {
                        $q->whereDoesntHave('principal')
                        ->whereDoesntHave('category')
                        ->whereHas('brand', function ($q) use ($word) {
                            $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                        });
                    });
                    // $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%'])
                    // ->orWhereHas('principal', function ($q) use ($word) {
                    //     $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    // })
                    // ->orWhereHas('category', function ($q) use ($word) {
                    //     $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    // })
                    // ->orWhereHas('brand', function ($q) use ($word) {
                    //     $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    // });
                    
                    
                    
                    
                    
                    
                    // ->orWhere('tags', 'like', '%' . $word . '%')
                    // ->orWhereHas('product_translations', function ($q) use ($word) {
                    //     $q->where('name', 'like', '%' . $word . '%');
                    // })
                    // ->orWhereHas('stocks', function ($q) use ($word) {
                    //     $q->where('sku', 'like', '%' . $word . '%');
                    // });
                }
            });

            // $case1 = $query . '%';
            // $case2 = '%' . $query . '%';

            // $products->orderByRaw("CASE 
            //     WHEN name LIKE '$case1' THEN 1 
            //     WHEN name LIKE '$case2' THEN 2 
            //     ELSE 3 
            //     END");

            // $products->where('name', 'LIKE', '%'.$case2.'%');
            
        }

        switch ($sort_by) {
            case 'newest':
                $products->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $products->orderBy('created_at', 'asc');
                break;
            case 'price-asc':
                $products->orderBy('unit_price', 'asc');
                break;
            case 'price-desc':
                $products->orderBy('unit_price', 'desc');
                break;
            case 'alpha-a-z':
                $products->orderBy('name', 'asc');
                break;
            case 'alpha-z-a':
                $products->orderBy('name', 'desc');
                break;
            default:
                $products->orderBy('id', 'desc');
                break;
        }

        if ($request->has('color')) {
            $str = '"' . $request->color . '"';
            $products->where('colors', 'like', '%' . $str . '%');
            $selected_color = $request->color;
        }

        if ($request->has('selected_attribute_values')) {
            $selected_attribute_values = $request->selected_attribute_values;
            $products->where(function ($query) use ($selected_attribute_values) {
                foreach ($selected_attribute_values as $key => $value) {
                    $str = '"' . $value . '"';

                    $query->orWhere('choice_options', 'like', '%' . $str . '%');
                }
            });
        }

        $products_brands = Brand::whereIn('id',$products->pluck('brand_id'))->get();
        $product_principals = Principal::whereIn('id',$products->pluck('principle_id'))->get();
        //  $products = filter_products($products)->with('taxes')->paginate(12)->appends(request()->query());
        $products = $products->paginate(12);
        return view('frontend.product_listing', compact('products', 'products_brands', 'product_principals','query', 'category_id', 'parentcategories', 'brand_id', 'sort_by', 'seller_id', 'min_price', 'max_price', 'attributes', 'selected_attribute_values', 'colors', 'selected_color', 'main_image','principal'));
    }

    public function listing(Request $request)
    {
        return $this->index($request);
    }

    public function listingByCategory(Request $request, $category_slug)
    {
        $category = Category::where('slug', $category_slug)->first();
        if ($category != null) {
            return $this->index($request, $category->id, null, false, $category->top_banner);
        }
        abort(404);
    }

    public function listingByParentCategory(Request $request, $slug)
    {
        $parentcategory = Division::where('name', $slug)->first();
        if ($parentcategory != null) {
            // $catIds = json_decode($parentcategory->child_cat_ids);
            return $this->index($request, $parentcategory->id, null, true);
        }
        abort(404);
    }

    public function listingByBrand(Request $request, $brand_slug)
    {
        $brand = Brand::where('slug', $brand_slug)->first();
        if ($brand != null) {
            return $this->index($request, null, $brand->id);
        }
        abort(404);
    }
    
    public function listingByPrincipal(Request $request, $principal_slug)
    {
        $principal = Principal::where('slug', $principal_slug)->first();
        if ($principal != null) {
            return $this->index($request, null, $principal->id, false, null, true);
        }
        abort(404);
    }

    //Suggestional Search
    public function ajax_search($search)
    {
        // $keywords = array();
        
        $query = $search;
        
        // $tagList = Product::where('published', 1)->where('tags', 'like', '%' . $query . '%')->limit(5)->pluck('tags');
        
        // foreach ($tagList as $key => $tags) {
        //     foreach (explode(',', $tags) as $key => $tag) {
        //         if (stripos($tag, $query) !== false) {
        //             if (sizeof($keywords) > 5) {
        //                 break;
        //             } else {
        //                 if (!in_array(strtolower($tag), $keywords)) {
        //                     array_push($keywords, strtolower($tag));
        //                 }
        //             }
        //         }
        //     }
        // }

        // foreach ($tagList as $tags) {
        //     $tagArray = explode(',', $tags);
        //     foreach ($tagArray as $tag) {
        //         if (stripos($tag, $query) !== false && sizeof($keywords) <= 5) {
        //             $lowerTag = strtolower($tag);
        //             if (!isset($keywords[$lowerTag])) {
        //                 $keywords[$lowerTag] = true;
        //             }
        //         }
        //     }
        //     if (sizeof($keywords) > 5) {
        //         break;
        //     }
        // }
        // $keywords = array_keys($keywords);

        // $products_query = filter_products(Product::query());

        // $products_query = Product::where('published', 1)
        //     ->where(function ($q) use ($query) {
        //         foreach (explode(' ', trim($query)) as $word) {
        //             $q->where('name', 'like', '%' . $word . '%')
        //                 ->orWhere('tags', 'like', '%' . $word . '%')
        //                 ->orWhereHas('product_translations', function ($q) use ($word) {
        //                     $q->where('name', 'like', '%' . $word . '%');
        //                 })
        //                 ->orWhereHas('stocks', function ($q) use ($word) {
        //                     $q->where('sku', 'like', '%' . $word . '%');
        //                 });
        //         }
        //     }
        // );

        $products_query = Product::where('published', 1)
            ->where(function ($q) use ($query) {
                $words = explode(' ', trim($query));
                $q->where(function ($q) use ($words) {
                    foreach ($words as $word) {
                        $q->orWhere('name', 'like', '%' . $word . '%');
                    }
                })
                // ->orWhere(function ($q) use ($words) {
                //     foreach ($words as $word) {
                //         $q->orWhere('tags', 'like', '%' . $word . '%');
                //     }
                // })
                // ->orWhereHas('product_translations', function ($q) use ($words) {
                //     foreach ($words as $word) {
                //         $q->orWhere('name', 'like', '%' . $word . '%');
                //     }
                // })
                // ->orWhereHas('stocks', function ($q) use ($words) {
                //     foreach ($words as $word) {
                //         $q->orWhere('sku', 'like', '%' . $word . '%');
                //     }
                // })
                ->orWhereHas('principal', function ($q) use ($words) {
                    foreach ($words as $word) {
                        $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    }
                })
                ->orWhereHas('category', function ($q) use ($words) {
                    foreach ($words as $word) {
                        $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    }
                })
                ->orWhereHas('brand', function ($q) use ($words) {
                    foreach ($words as $word) {
                        $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($word) . '%']);
                    }
                });
            });
        
        


        $case1 = $query . '%';
        $case2 = '%' . $query . '%';

        $products_query->orderByRaw("CASE
                WHEN name LIKE '$case1' THEN 1
                WHEN name LIKE '$case2' THEN 2
                ELSE 3
                END");

        $products = $products_query->limit(5)->get(); 

        $categories = Category::where('name', 'like', '%' . $query . '%')->select('name','slug')->limit(5)->get();

        // $shops = Shop::whereIn('user_id', verified_sellers_id())->where('name', 'like', '%' . $query . '%')->limit(3)->get();

        // if (sizeof($keywords) > 0 || sizeof($categories) > 0 || sizeof($products) > 0 || sizeof($shops) > 0) {
        if ($products->isNotEmpty() || $categories->isNotEmpty()) {
            return view('frontend.partials.search_content', compact('products', 'categories'));
        }
        return '0';
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $search = Search::where('query', $request->keyword)->first();
        if ($search != null) {
            $search->count = $search->count + 1;
            $search->save();
        } else {
            $search = new Search;
            $search->query = $request->keyword;
            $search->save();
        }
    }
}
