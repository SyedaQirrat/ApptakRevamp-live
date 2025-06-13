<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\TodayDealCollection;
use App\Http\Resources\V2\ProductCollection;
use App\Http\Resources\V2\ProductMiniCollection;
use App\Models\TodayDeal;
use App\Models\Product;
use Illuminate\Http\Request;

class TodayDealController extends Controller
{
    public function index(Request $request)
{
    // Fetch the 'limit' and 'page' parameters from the request
    $limit = $request->input('limit', 10); // Default limit to 10 if not specified
    $page = $request->input('page', 1); // Default to page 1 if not specified

    // Calculate the offset based on the page and limit
    $offset = ($page - 1) * $limit;

    // Fetch the flash deals with the applied conditions
    $today_deals = TodayDeal::where('status', 1)
        ->where('start_date', '<=', strtotime(date('d-m-Y')))
        ->where('end_date', '>=', strtotime(date('d-m-Y')))
        ->skip($offset)
        ->take($limit) 
        ->get();
    return new TodayDealCollection($today_deals);
}

    public function products($id)
    {
        $today_deal = TodayDeal::find($id);
        $products = collect();
        foreach ($today_deal->todays_deal_products as $key => $todays_deal_product) {
            if (Product::find($todays_deal_product->product_id) != null) {
                $products->push(Product::find($todays_deal_product->product_id));
            }
        }
        return new ProductMiniCollection($products);
    }
}
