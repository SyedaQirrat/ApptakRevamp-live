<?php

namespace App\Models;

use App\Models\Vendor\VendorBid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStockAdjustment extends Model
{
    use HasFactory;

    protected $with = ['product', 'order', 'seller', 'vendor', 'vendor_bid'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function vendor_bid()
    {
        return $this->belongsTo(VendorBid::class, 'vendor_bid_id');
    }

    protected $guarded = [];
}
