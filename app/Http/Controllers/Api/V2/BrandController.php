<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\BrandCollection;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Utility\SearchUtility;
use Cache;
use App\Models\Principal;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $brand_query = Principal::query();
    
        if ($request->name != "" && $request->name != null) {
            $brand_query->where('name', 'like', '%' . $request->name . '%');
            SearchUtility::store($request->name);
        }
    
        $brand_query->whereNotNull('image')
                    ->where('featured', 1); // Featured ko filter kar diya
    
        return new BrandCollection($brand_query->get());
    }
    

    public function top()
    {
        return Cache::remember('app.top_brands', 86400, function() {
            $brand_query = Principal::query();
            $brand_query->whereNotNull('image');
            $brand_query->where('top', 1); // Yeh line add ki hai
            return new BrandCollection($brand_query->take(8)->get());
        });
    }
    
}
