<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class Product extends Model
{

    protected $guarded = ['choice_attributes'];

    protected $with = ['product_translations', 'taxes'];

    public function getTranslation($field = '', $lang = false)
    {
        $lang = $lang == false ? App::getLocale() : $lang;
        $product_translations = $this->product_translations->where('lang', $lang)->first();
        return $product_translations != null ? $product_translations->$field : $this->$field;
    }

    public function product_translations()
    {
        return $this->hasMany(ProductTranslation::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    
    public function principal()
    {
        return $this->belongsTo(Principal::class, 'principle_id', 'id');
    }

    public function specs()
    {
        return $this->hasMany(ProductSpec::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('status', 1);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function taxes()
    {
        return $this->hasMany(ProductTax::class);
    }

    public function flash_deal_product()
    {
        return $this->hasOne(FlashDealProduct::class);
    }

    public function bids()
    {
        return $this->hasMany(AuctionProductBid::class);
    }

    public function scopePhysical($query)
    {
        return $query->where('digital', 0);
    }

    public function scopeDigital($query)
    {
        return $query->where('digital', 1);
    }

    public function sellerProduct():\Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ProductUser::class, 'product_id')->where('user_id', \Auth::id());
    }

    public function sellerProducts()
    {
        return $this->hasMany(ProductUser::class, 'product_id')->where('status', true);
    }

    public function vendors()
    {   
        return $this->belongsToMany(User::class, 'product_vendors', 'product_id', 'vendor_id');
    }

    public function depos(){
        return $this->hasManyThrough(DepoModel::class, SellCategoryDepo::class, 'sell_category_id', 'sell_category', 'pickuppoint_id', 'pickup_point_id');
    }    

    public function capping(){
        return $this->hasOne(CappingProduct::class);
    }

}
