<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Review;
use App\Models\City;
use App\Models\Principal;
use App\Models\Attribute;
use App\Models\ProductStock;


class ProductDetailCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'RESULT'=> "Succeed",
            'STATUS_CODE'=>"1",
            'STATUS_MESSAGE'=>"Execution was successful.You can proceed",
            'data' => $this->collection->map(function ($data) {
                $precision = 2;
                $calculable_price = home_discounted_base_price($data, false);
                $calculable_price = number_format($calculable_price, $precision, '.', '');
                $calculable_price = floatval($calculable_price);
                // $calculable_price = round($calculable_price, 2);
                
                $photo_paths = get_images_path($data->photos);
                $photos = [];
                if (!empty($photo_paths)) {
                    for ($i = 0; $i < count($photo_paths); $i++) {
                        if ($photo_paths[$i] != "" ) {
                            $item = array();
                            $item['variant'] = "";
                            $item['path'] = $photo_paths[$i];
                            $photos[]= $item;
                        }

                    }

                }            

                $brand = null;
                if($data->brand != null) {
                    $brand = [
                        'id'=> $data->brand->id,
                        'name'=> $data->brand->getTranslation('name'),
                        'logo'=> uploaded_asset($data->brand->logo),
                    ];
                }

                $principal = null;
                if($data->principle_id != null) {
                    $principle = Principal::where('id', $data->principle_id)->first();
                    $principal = [
                        'id'=> $principle->id,
                        'name'=> $principle->name,
                        'logo'=> uploaded_asset($principle->image),
                    ];
                }

                $specs = [];
                if ($data->specs != null && count(json_decode($data->specs)) > 0){
                    $specs = json_decode($data->specs);
                }

                $variants = [];
                if ($data->stocks->count() > 0) {
                    $variants = $data->stocks->map(function ($stock) use ($data) { // Use $data in the closure
                        return [
                            'id' => $stock->id,
                            'product_id' => $stock->product_id,
                            'sku' => $stock->sku,
                            'variant' => $stock->variant,
                            'price' => single_price($stock->price),
                            'qty' => $stock->qty,
                            'image' => $stock->image != null && $stock->image != '' 
                                ? uploaded_asset($stock->image) 
                                : ($data->thumbnail_img != null && $data->thumbnail_img != '' 
                                    ? uploaded_asset($data->thumbnail_img) 
                                    : uploaded_asset('assets/img/placeholder.jpg')),
                        ];
                    })->toArray();
                }

                $deliveryCities = [];
                if($data->delivery != null && $data->delivery != ''){
                    $cityIds = explode(' ',$data->delivery);
                    $deliveryCities = City::whereIn('id', $cityIds)->pluck('name');
                }

                return [
                    'id' => (integer)$data->id,
                    'name' => $data->getTranslation('name'),
                    'added_by' => $data->added_by,
                    'seller_id' => $data->user->id,
                    // 'shop_id' => $data->added_by == 'admin' ? 0 : $data->user->shop->id,
                    // 'shop_name' => $data->added_by == 'admin' ? translate('In House Product') : $data->user->shop->name,
                    // 'shop_logo' => $data->added_by == 'admin' ? uploaded_asset(get_setting('header_logo')) : uploaded_asset($data->user->shop->logo)??"",
                    'item_code' => $data->item_code,
                    'delivery_city' => $data->delivery == '1122' ? 'Nationwide' : $deliveryCities,
                    'photos' => $photos,
                    'thumbnail_image' => uploaded_asset($data->thumbnail_img),
                    'tags' => explode(',', $data->tags),
                    'price_high_low' => (double)explode('-', home_discounted_base_price($data, false))[0] == (double)explode('-', home_discounted_price($data, false))[1] ? format_price((double)explode('-', home_discounted_price($data, false))[0]) : "From " . format_price((double)explode('-', home_discounted_price($data, false))[0]) . " to " . format_price((double)explode('-', home_discounted_price($data, false))[1]),
                    'choice_options' => $this->convertToChoiceOptions(json_decode($data->choice_options)),
                    'colors' => json_decode($data->colors)??[],
                    'has_discount' => home_base_price($data, false) != home_discounted_base_price($data, false),
                    'discount'=> "-".discount_in_percentage($data)."%",
                    'stroked_price' => home_base_price($data),
                    'main_price' => home_discounted_base_price($data),
                    'calculable_price' => $calculable_price,
                    'currency_symbol' => currency_symbol(),
                    'current_stock' => (integer)$data->stocks->sum('qty'),
                    'unit' => $data->unit??"",
                    'rating' => (double)$data->rating,
                    'rating_count' => (integer)Review::where(['product_id' => $data->id])->count(),
                    'earn_point' => (double)$data->earn_point,
                    'description' => $data->getTranslation('description'),
                    'video_link' => $data->video_link != null ?  $data->video_link : "",
                    'brand' => $brand,
                    'manufacturer' => $principal,
                    'specs' => $specs,
                    'variants' => $variants,
                    'link' => route('product', $data->slug)
                ];

                return $data;
            })->first()
        ];
    }

    public function with($request)
    {
        return [
            // 'success' => true,
            // 'status' => 200
        ];
    }

    protected function convertToChoiceOptions($data)
    {
        $result = array();
       if($data) {
        foreach ($data as $key => $choice) {
            $item['name'] = $choice->attribute_id;
            $item['title'] = Attribute::find($choice->attribute_id)->getTranslation('name');
            $item['options'] = $choice->values;
            array_push($result, $item);
        }
       }
        return $result;
    }

    protected function convertPhotos($data)
    {
        $result = array();
        foreach ($data as $key => $item) {
            array_push($result, uploaded_asset($item));
        }
        return $result;
    }
}
