<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CombinedOrder extends Model
{
    protected $fillable = [
        "id", "user_id", "shipping_address", "grand_total", "bank_charges", "mnp_id", "mnp_payload", "mnp_response", "created_at", "updated_at"
    ];

    public function orders(){
    	return $this->hasMany(Order::class);
    }

    public function user(){
    	return $this->belongsTo(User::class);
    }
}
