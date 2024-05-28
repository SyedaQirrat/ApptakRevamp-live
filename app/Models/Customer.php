<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
  protected $fillable = [
    'user_id',
    'company_code',
    'vendor_ref',
    'first_name',
    'middle_name',
    'last_name',
    'birthday',
    'gender',
    'shipping_address',
    'billing_address',
    'joining_date',
    'status',
    'date_entry',
    'fax',
    'area',
    'temp_key',
    'key_date',
    'user_company_name',
    'user_company_nick',
    'location',
    'update_on',
    'cnic',
    'r_code',
    'firebase_token_ios',
    'firebase_token_android',
  ];
  public function user(){
    return $this->belongsTo(User::class);
  }
}
