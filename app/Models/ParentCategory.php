<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentCategory extends Model
{
    use HasFactory;
    protected $guarded = [];

    // protected $casts = [
    //     'child_cat_ids' => 'array',
    // ];
}
