<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TodayDealProduct extends Model
{
    protected $fillable=['today_deals_id', 'product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
