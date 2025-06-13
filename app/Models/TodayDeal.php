<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class TodayDeal extends Model
{

   
    public function todays_deal_products()
    {
        return $this->hasMany(TodayDealProduct::class, 'today_deals_id'); // Specify the correct foreign key
    }
}