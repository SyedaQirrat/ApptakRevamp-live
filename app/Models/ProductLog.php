<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductLog extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id',
        'product_id',
        'user_id',

        'created_at',
        'updated_at',
    ];
}