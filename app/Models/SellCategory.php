<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class SellCategory extends Model
{
    public function products(){
    	return $this->hasMany(Product::class);
    }    
}
