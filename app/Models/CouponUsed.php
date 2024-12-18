<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouponUsed extends Model
{
	protected $table = 'coupon_used';
	
    public function coupon(){
        return $this->belongsTo('App\Models\Coupon','coupon_id','id');
    }

    public function billing(){
        return $this->belongsTo('App\Models\BillingHistory','billing_id','id');
    }
}
