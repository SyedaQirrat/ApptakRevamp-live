<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\SliderCollection;
use Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class SliderController extends Controller
{
    public function sliders()
    {
        $imageIdsRaw = DB::table('business_settings')
            ->where('type', 'home_slider_images')
            ->value('value'); // Fetch the JSON string for image IDs

        $mobileLinksRaw = DB::table('business_settings')
            ->where('type', 'home_banner1_mobile_links')
            ->value('value'); // Fetch the JSON string for mobile links

        // Decode the JSON strings into arrays
        $imageIds = json_decode($imageIdsRaw, true);
        $mobileLinks = json_decode($mobileLinksRaw, true);

        // Check if data exists and is valid
        if (empty($imageIds) || empty($mobileLinks)) {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "0",
                "STATUS_MESSAGE" =>"No data found for image IDs or mobile links."
            ], 404);
        }

        // Ensure both arrays have the same length
        if (count($imageIds) !== count($mobileLinks)) {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "0",
                "STATUS_MESSAGE" =>"Mismatch in the number of image IDs and mobile links.",
            ], 400);
        }

        // Combine image IDs with their corresponding mobile links
        $formattedData = [];
        foreach ($imageIds as $index => $imageId) {
            // Fetch the URL for the image ID
            $asset = \App\Models\Upload::find($imageId); // Assuming the Upload model represents the uploads table
            $imageUrl = $asset
                ? ($asset->external_link ? $asset->external_link : my_asset($asset->file_name))
                : null; // Use `null` or a default image URL if not found

            $formattedData[] = [
                'image_url' => $imageUrl,
                'keywords' => $mobileLinks[$index],
            ];
        }

        // Return the data as JSON with result and status_code
        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" =>"Execution was successful.You can proceed.",
            'data' => $formattedData,
        ], 200);
    }

    public function bannerOne()
    {
        return Cache::remember('app.home_banner1_images', 86400, function(){
            return new SliderCollection(json_decode(get_setting('home_banner1_images'), true));
        });
    }

    public function bannerTwo()
    {
        return Cache::remember('app.home_banner2_images', 86400, function(){
            return new SliderCollection(json_decode(get_setting('home_banner2_images'), true));
        });
    }

    public function bannerThree()
    {
        return Cache::remember('app.home_banner3_images', 86400, function(){
            return new SliderCollection(json_decode(get_setting('home_banner3_images'), true));
        });
    }
}
