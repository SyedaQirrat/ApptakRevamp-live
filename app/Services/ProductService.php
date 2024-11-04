<?php

namespace App\Services;

use App\Models\Color;
use App\Models\OrderStockAdjustment;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor\VendorBid;
use App\Utility\ProductUtility;
use Combinations;
use DB;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductService
{
    public function store(array $data){
        $collection = collect($data);
        $approved   = 1;
        if (auth()->user()->user_type == 'seller') {
            $user_id = auth()->user()->id;
            if (get_setting('product_approve_by_admin') == 1) {
                $approved = 0;
            }
        } else {
            $user_id = User::where('user_type', 'admin')->first()->id;
        }
        $tags = array();
        if ($collection['tags'][0] != null) {
            foreach (json_decode($collection['tags'][0]) as $key => $tag) {
                array_push($tags, $tag->value);
            }
        }
        $collection['tags'] = implode(',', $tags);
        $discount_start_date = null;
        $discount_end_date   = null;
        if ($collection['date_range'] != null) {
            $date_var            = explode(" to ", $collection['date_range']);
            $discount_start_date = strtotime($date_var[0]);
            $discount_end_date   = strtotime($date_var[1]);
        }
        unset($collection['date_range']);
        if(isset($collection['prescription_needed'])){
            $collection['prescription_needed'] = true;
        }
        if(isset($collection['is_fmcg'])){
            $collection['is_fmcg'] = true;
        }
        if ($collection['meta_title'] == null) {
            $collection['meta_title'] = $collection['name'];
        }
        if ($collection['meta_description'] == null) {
            $collection['meta_description'] = strip_tags($collection['description']);
        }

        if ($collection['meta_img'] == null) {
            $collection['meta_img'] = $collection['thumbnail_img'];
        }
        
        $shipping_cost = 0;
        if (isset($collection['shipping_type'])) {
            if ($collection['shipping_type'] == 'free') {
                $shipping_cost = 0;
            } elseif ($collection['shipping_type'] == 'flat_rate') {
                $shipping_cost = $collection['flat_shipping_cost'];
            }
        }
        unset($collection['flat_shipping_cost']);

        $slug = Str::slug($collection['name']);
        $same_slug_count = Product::where('slug', 'LIKE', $slug . '%')->count();
        $slug_suffix = $same_slug_count ? '-' . $same_slug_count + 1 : '';
        $slug .= $slug_suffix;

        $colors = json_encode(array());
        if (
            isset($collection['colors_active']) &&
            $collection['colors_active'] &&
            $collection['colors'] &&
            count($collection['colors']) > 0
        ) {
            $colors = json_encode($collection['colors']);
        }

        $options = ProductUtility::get_attribute_options($collection);

        $combinations = Combinations::makeCombinations($options);
        if (count($combinations[0]) > 0) {
            foreach ($combinations as $key => $combination) {
                $str = ProductUtility::get_combination_string($combination, $collection);

                unset($collection['price_' . str_replace('.', '_', $str)]);
                unset($collection['sku_' . str_replace('.', '_', $str)]);
                unset($collection['qty_' . str_replace('.', '_', $str)]);
                unset($collection['img_' . str_replace('.', '_', $str)]);
            }
        }

        unset($collection['colors_active']);

        $choice_options = array();
        if (isset($collection['choice_no']) && $collection['choice_no']) {
            $str = '';
            $item = array();
            foreach ($collection['choice_no'] as $key => $no) {
                $str = 'choice_options_' . $no;
                $item['attribute_id'] = $no;
                $attribute_data = array();

                // foreach (json_decode($request[$str][0]) as $key => $eachValue) {
            if(isset($collection[$str])){
                foreach ($collection[$str] as $key => $eachValue) {
                    // array_push($data, $eachValue->value);
                    array_push($attribute_data, $eachValue);
                }
            }
                unset($collection[$str]);

                $item['values'] = $attribute_data;
                array_push($choice_options, $item);
            }
        }

        $choice_options = json_encode($choice_options, JSON_UNESCAPED_UNICODE);

        if (isset($collection['choice_no']) && $collection['choice_no']) {
            $attributes = json_encode($collection['choice_no']);
            unset($collection['choice_no']);
        } else {
            $attributes = json_encode(array());
        }

        $published = 1;
        if ($collection['button'] == 'unpublish' || $collection['button'] == 'draft') {
            $published = 0;
        }
        unset($collection['button']);
        
        $specs = array();
        if(isset($collection['spec']) && $collection['spec']){
            for($i=0; $i < count($collection['spec']); $i++){
                if($collection['spec'][$i] != '' && $collection['spec_value'][$i] != ''){
                    $specs[] = ['spec'=>$collection['spec'][$i], 'value'=>$collection['spec_value'][$i]];
                }
            }
            $specs = json_encode($specs,JSON_UNESCAPED_UNICODE);
            unset($collection['spec']);
            unset($collection['spec_value']);
        }

        $delivery = null;
        if($collection['delivery_cities'] != null || count($collection['delivery_cities']) > 0){
            if(count($collection['delivery_cities']) == 1){
                $delivery = $collection['delivery_cities'][0];
            }
            else{
                $delivery = implode(',', $collection['delivery_cities']);
            }
            unset($collection['delivery_cities']);
        }
        
        $data = $collection->merge(compact(
            'user_id',
            'approved',
            'discount_start_date',
            'discount_end_date',
            'shipping_cost',
            'slug',
            'colors',
            'choice_options',
            'attributes',
            'published',
            'specs',
            'delivery',
        ))->toArray();

        return Product::create($data);
    }
    
    public function update(array $data, Product $product)
    {
        $collection = collect($data);
        $slug = Str::slug($collection['name']);
        $slug = $collection['slug'] ? Str::slug($collection['slug']) : Str::slug($collection['name']);
        $same_slug_count = Product::where('slug', 'LIKE', $slug . '%')->count();
        $slug_suffix = $same_slug_count > 1 ? '-' . $same_slug_count + 1 : '';
        $slug .= $slug_suffix;

        if(addon_is_activated('refund_request') && !isset($collection['refundable'])){
            $collection['refundable'] = 0;
        }
        if(isset($collection['prescription_needed'])){
            $collection['prescription_needed'] = true;
        }
        if(isset($collection['is_fmcg'])){
            $collection['is_fmcg'] = true;
        }
        if(!isset($collection['is_quantity_multiplied'])){
            $collection['is_quantity_multiplied'] = 0;
        }

        if(!isset($collection['cash_on_delivery'])){
            $collection['cash_on_delivery'] = 0;
        }
        if(!isset($collection['featured'])){
            $collection['featured'] = 0;
        }

        if(!isset($collection['todays_deal'])){
            $collection['todays_deal'] = 0;
        }

        if ($collection['lang'] != env("DEFAULT_LANGUAGE")) {
            unset($collection['name']);
            unset($collection['unit']);
            unset($collection['description']);
        }
        unset($collection['lang']);

        $tags = array();
        if ($collection['tags'][0] != null) {
            foreach (json_decode($collection['tags'][0]) as $key => $tag) {
                array_push($tags, $tag->value);
            }
        }
        
        $collection['tags'] = implode(',', $tags);
        $discount_start_date = null;
        $discount_end_date   = null;
        if ($collection['date_range'] != null) {
            $date_var               = explode(" to ", $collection['date_range']);
            $discount_start_date = strtotime($date_var[0]);
            $discount_end_date   = strtotime($date_var[1]);
        }
        unset($collection['date_range']);

        if ($collection['meta_title'] == null) {
            $collection['meta_title'] = $collection['name'];
        }
        if ($collection['meta_description'] == null) {
            if(isset($collection['description'])){
                $collection['meta_description'] = strip_tags($collection['description']);
            }else{
                $collection['meta_description'] = '';
            }
        }

        if ($collection['meta_img'] == null) {
            $collection['meta_img'] = $collection['thumbnail_img'];
        }

        $shipping_cost = 0;
        if (isset($collection['shipping_type'])) {
            if ($collection['shipping_type'] == 'free') {
                $shipping_cost = 0;
            } elseif ($collection['shipping_type'] == 'flat_rate') {
                $shipping_cost = $collection['flat_shipping_cost'];
            }
        }
        unset($collection['flat_shipping_cost']);

        $colors = json_encode(array());
        if (
            isset($collection['colors_active']) &&
            $collection['colors_active'] &&
            isset($collection['colors']) &&
            count($collection['colors']) > 0
        ) {
            $colors = json_encode($collection['colors']);
        }


        $options = ProductUtility::get_attribute_options($collection);

        $combinations = Combinations::makeCombinations($options);
        if (count($combinations[0]) > 0) {
            foreach ($combinations as $key => $combination) {
                $str = ProductUtility::get_combination_string($combination, $collection);

                unset($collection['price_' . str_replace('.', '_', $str)]);
                unset($collection['sku_' . str_replace('.', '_', $str)]);
                unset($collection['qty_' . str_replace('.', '_', $str)]);
                unset($collection['img_' . str_replace('.', '_', $str)]);
            }
        }

        unset($collection['colors_active']);

        $choice_options = array();
        if (isset($collection['choice_no']) && $collection['choice_no']) {
            $str = '';
            $item = array();
            foreach ($collection['choice_no'] as $key => $no) {
                $str = 'choice_options_' . $no;
                $item['attribute_id'] = $no;
                $attribute_data = array();

                // foreach (json_decode($request[$str][0]) as $key => $eachValue) {
                if(isset($collection[$str])){
                    foreach ($collection[$str] as $key => $eachValue) {
                        // array_push($data, $eachValue->value);
                        array_push($attribute_data, $eachValue);
                    }
                    unset($collection[$str]);

                    $item['values'] = $attribute_data;
                    array_push($choice_options, $item);
                }
            }
        }

        $choice_options = json_encode($choice_options, JSON_UNESCAPED_UNICODE);

        if (isset($collection['choice_no']) && $collection['choice_no']) {
            $attributes = json_encode($collection['choice_no']);
            unset($collection['choice_no']);
        } else {
            $attributes = json_encode(array());
        }

        unset($collection['button']);

        $specs = array();
        if(isset($collection['spec']) && $collection['spec']){
            for($i=0; $i < count($collection['spec']); $i++){
                if($collection['spec'][$i] != '' && $collection['spec_value'][$i] != ''){
                    $specs[] = ['spec'=>$collection['spec'][$i], 'value'=>$collection['spec_value'][$i]];
                }
            }
            $specs = json_encode($specs,JSON_UNESCAPED_UNICODE);
            unset($collection['spec']);
            unset($collection['spec_value']);
        }

        $delivery = null;
        if(isset($collection['delivery_cities']) && $collection['delivery_cities'] != null || count($collection['delivery_cities']) > 0){
            if(count($collection['delivery_cities']) == 1){
                $delivery = $collection['delivery_cities'][0];
            }
            else{
                $delivery = implode(',', $collection['delivery_cities']);
            }
            unset($collection['delivery_cities']);
        }

        $data = $collection->merge(compact(
            'discount_start_date',
            'discount_end_date',
            'shipping_cost',
            'slug',
            'colors',
            'choice_options',
            'attributes',
            'specs',
            'delivery',
        ))->toArray();
        
        if(!isset($data['prescription_needed'])){
            $data['prescription_needed'] = 0;
        }
        if(!isset($data['is_fmcg'])){
            $data['is_fmcg'] = 0;
        }
        $product->update($data);


        return $product;
    }

    /**
     * @param $product
     * @return int
     */
    public function getVendorQuantity($product, $variant=null): int
    {
        $vendors_q = VendorBid::query();
        $vendors_q->where('product_id', $product->id);
        $vendors_q->where('accepted', true);
        if($variant){
            $vendors_q->where('variation', $variant);
        }
        $vendors = $vendors_q->get();
        return ($vendors->sum('quantity') - $vendors->sum('sold_quantity'));
    }

    /**
     * @param $product
     * @return array
     */
    public function getAvailableStockWithVendorByProduct($product, $variation=null): array
    {
        /*
         *
         * */
        $vendors = $product->vendors;
        $vendors_list = [];
        foreach ($vendors as $vendor) {
            $vendor_bids_q = VendorBid::query();
            $vendor_bids_q->where('product_id', $product->id);
            $vendor_bids_q->where('vendor_id', $vendor->id);
            $vendor_bids_q->where('accepted', true);
            if($variation){
                $vendor_bids_q->where('variation', $variation);
            }
            $vendor_bids = $vendor_bids_q->get();
            foreach ($vendor_bids as $VendorBid) {
                $available_qty = $VendorBid->quantity - $VendorBid->sold_quantity;
                if($available_qty > 0){
                    $vendors_list[] = [
                        'b_id' => $VendorBid->id,
                        'variation' => $VendorBid->variation,
                        'vendor_name' => $vendor->name,
                        'qty_available' => $available_qty,
                        'at_price' => format_price($VendorBid->amount),
                        'qty_sold' => $VendorBid->sold_quantity ?? 0,
                    ];
                }
            }
        }

        $qty = 0;
        if($variation){
            $stocks = $product->stocks()->where('variant', $variation)->get();
        }else{
            $stocks = $product->stocks;
        }
        foreach ($stocks as $stock) {
            $qty += $stock->qty;
        }

        // if product is variation
        $varations = get_product_variations($product);
        $seller_varations = [];
        if(count($varations) > 0){
            foreach ($varations as $variant) {
                if ($variant['variant'] == $variation) {
                    $seller = [
                        'variation' => $variant['variant'],
                        'name' => $product->user->name,
                        'qty_available' => $qty,
                        'at_price' => $product->unit_price,
                    ];
                    array_push($seller_varations, $seller);
                }
            }
        }else{
            $seller = [
                'name' => $product->user->name,
                'qty_available' => $qty,
                'at_price' => $product->unit_price,
            ];
            array_push($seller_varations, $seller);
        }

        return [
            'seller_varations' => $seller_varations,
            'vendors' => $vendors_list
        ];
    }

    public function getStockAdjustmentsByOrderDetail($orderDetail, $uid=null)
    {
        $stock_adjustments_q = OrderStockAdjustment::query();
        $stock_adjustments_q->where('product_id', $orderDetail->product_id);
        if($orderDetail->variation){
            $stock_adjustments_q->where('variation', $orderDetail->variation);
        }
        $stock_adjustments_q->where('order_id', $orderDetail->order_id);
        $stock_adjustments_q->where('seller_id', $orderDetail->seller_id);

        if($uid){
            $stock_adjustments_q->where('uid', $uid);
        }

        return $stock_adjustments_q->get();
    }

    public function get_product_variations($product)
    {
        return array_values(array_filter(
            $product->stocks()->whereNotNull('variant')->get(['id as stockID', 'variant', 'sku', 'price', 'qty as seller_qty'])->toArray(), function ($item) {
            return !empty($item['variant']);
        }));
    }

}
