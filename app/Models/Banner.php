<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title','slug','content',
        'mobile_slider_name',
        'banner_position',
    ];
}
