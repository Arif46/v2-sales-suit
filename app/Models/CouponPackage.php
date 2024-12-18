<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouponPackage extends Model
{
    public function coupon(){
        return $this->belongsTo('App\Models\Coupon','coupon_id','id');
    }

    public function package(){
        return $this->belongsTo('App\Models\Package','package_id','id');
    }
}
