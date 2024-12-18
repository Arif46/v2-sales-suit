<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouponCompany extends Model
{
    public function coupon(){
        return $this->belongsTo('App\Models\Coupon','coupon_id','id');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company','company_id','id');
    }
}
