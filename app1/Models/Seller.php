<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Kalnoy\Nestedset\NodeTrait;

class Seller extends BaseModel
{
    //use NodeTrait;
    protected $fillable = ['user_id', 'rating', 'num_of_reviews', 'num_of_sale', 'verification_status', 'verification_info', 'cash_on_delivery_status', 'admin_to_pay', 'bank_name', 'bank_acc_name', 'bank_acc_no', 'bank_routing_no', 'bank_payment_status', 'type', 'parent_id', 'create_user', 'update_user'];

  protected $with = ['user', 'user.shop'];

  public function user(){
  	return $this->belongsTo(User::class);
  }

  public function payments(){
  	return $this->hasMany(Payment::class);
  }

  public function seller_package(){
    return $this->belongsTo(SellerPackage::class);
}
}
