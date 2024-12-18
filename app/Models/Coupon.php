<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;

    public function status_by_data(){
        return $this->belongsTo('App\Models\Admin','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Admin','updated_by','id');
    }

    public function coupon_company(){
        return $this->hasMany('App\Models\CouponCompany', 'coupon_id');
    }

    public function coupon_packages(){
        return $this->hasMany('App\Models\CouponPackage', 'coupon_id');
    }
}
