<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\CategoryCollection;
use App\Models\BusinessSetting;
use App\Models\Category;
use Cache;
use App\Utility\CategoryUtility;

class CategoryController extends Controller
{

    public function index($parent_id = 0)
    {
        if(request()->has('parent_id') && is_numeric (request()->get('parent_id'))){
          $parent_id = request()->get('parent_id');
        }
        
        return Cache::remember("app.categories-$parent_id", 86400, function() use ($parent_id){
            return new CategoryCollection(Category::where('parent_id', $parent_id)->where('status',1)->get());
        });
    }

    public function featured()
    {
        return Cache::remember('app.featured_categories', 86400, function(){
            return new CategoryCollection(Category::where('featured', 1)->get());
        });
    }

    public function home()
    {
        return Cache::remember('app.home_categories', 86400, function(){
            return new CategoryCollection(Category::whereIn('id', json_decode(get_setting('home_categories')))->get());
        });
    }

    public function top()
    {   
        return Cache::remember('app.top_categories', 86400, function(){
            return new CategoryCollection(Category::whereIn('id', json_decode(get_setting('home_categories')))->limit(20)->get());
        });
    }

    public function parent_category()
    {
        return Cache::remember('app.parent_categories', 86400, function () {
            $categories = Category::where('parent_id', 0)->where('status',1)->get(['id', 'name', 'slug', 'top_banner', 'icon']); // Fetch only required fields
    
            return [
                'RESULT' => "Succeed",
                'STATUS_CODE' => "1",
                'STATUS_MESSAGE' => "Execution was successful. You can proceed.",
                'data' => 
                $categories->map(function ($category) {
                    // Debugging logs
                    \Log::info('Processing Category:', [
                        'id' => $category->id,
                        'icon_field' => $category->icon,
                        'icon_url' => uploaded_asset($category->icon),
                    ]);
    
                    return [
                        'id' => $category->id,
                        'name' => $category->getTranslation('name'),
                        'slug' => $category->slug,
                        'banner' => uploaded_asset($category->top_banner),
                        'icon' => uploaded_asset($category->icon) ?: 'default-icon-url', // Fallback URL
                        'number_of_children' => CategoryUtility::get_immediate_children_count($category->id),
                    ];
                }),
            ];
        });
    }
    
}
