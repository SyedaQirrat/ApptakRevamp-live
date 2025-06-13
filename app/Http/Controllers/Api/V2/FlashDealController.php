<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\FlashDealCollection;
use App\Http\Resources\V2\ProductCollection;
use App\Http\Resources\V2\ProductMiniCollection;
use App\Models\FlashDeal;
use App\Models\Product;
use Illuminate\Http\Request;

class FlashDealController extends Controller
{
    public function index(Request $request)
    {
        // Fetch the 'limit' and 'page' parameters from the request
        $limit = $request->input('limit', 10); // Default limit to 10 if not specified
        $page = $request->input('page', 1); // Default to page 1 if not specified
    
        // Calculate the offset based on the page and limit
        $offset = ($page - 1) * $limit;
    
        // Fetch the flash deals with the applied conditions
        $flash_deals = FlashDeal::where('status', 1)
            ->where('start_date', '<=', strtotime(date('d-m-Y')))
            ->where('end_date', '>=', strtotime(date('d-m-Y')))            
            ->get();

        return new FlashDealCollection($flash_deals,$limit,$offset);
    }
    

    public function products($id)
    {
        $flash_deal = FlashDeal::find($id);
        $products = collect();
        foreach ($flash_deal->flash_deal_products as $key => $flash_deal_product) {
            if (Product::find($flash_deal_product->product_id) != null) {
                $products->push(Product::find($flash_deal_product->product_id));
            }
        }
        return new ProductMiniCollection($products);
    }
}
