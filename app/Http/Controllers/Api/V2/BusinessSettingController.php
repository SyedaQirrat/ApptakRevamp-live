<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\BusinessSettingCollection;
use App\Models\BusinessSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Models\Search;
use App\Models\Product;
use App\Models\Category;
use App\Models\Division;
use App\Models\ParentCategory;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Shop;
use App\Models\Attribute;
use App\Models\AttributeCategory;
use App\Utility\CategoryUtility;
class BusinessSettingController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            // Define the specific types you want to fetch
            $desiredTypes = ['website_name', 'site_motto', 'base_color', 'base_hov_color','contact_phone','contact_email','contact_address','header_logo','footer_logo'];

            // Fetch records from 'business_settings' that match the desired types
            $settings = DB::table('business_settings')
                ->whereIn('type', $desiredTypes)
                ->select('type', 'value')
                ->get();

            $formattedSettings = $settings->pluck('value', 'type');

            if (($asset = \App\Models\Upload::find($formattedSettings['header_logo'])) != null) {
                $formattedSettings['header_logo'] = $asset->external_link == null ? my_asset($asset->file_name) : $asset->external_link;
            }
            if (($asset = \App\Models\Upload::find($formattedSettings['footer_logo'])) != null) {
                $formattedSettings['footer_logo'] = $asset->external_link == null ? my_asset($asset->file_name) : $asset->external_link;
            }
            

            // Return a JSON response
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" =>"Execution was successful.You can proceed",
                'data' => $formattedSettings
            ], 200);

        } catch (\Exception $e) {
            // Handle any exceptions
            return response()->json([
                'RESULT' => "Failes",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" =>"Error fetching specific types from business settings.",
            
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
