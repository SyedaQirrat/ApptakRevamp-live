<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'temp_user_id',
        'id',
        'email',
        'name',
        'phone',
        'password',
        'verification_code',
        'created_at',
        'updated_at',
    ];
}
