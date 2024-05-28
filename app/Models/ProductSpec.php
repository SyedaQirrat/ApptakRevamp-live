<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class ProductSpec extends Model
{
    public $table = 'product_specs';
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
