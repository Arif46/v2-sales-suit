<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingHistory extends Model
{
    protected $table = 'billing_histories';

    public function invoices() {
        return $this->hasMany('App\Models\BillingInvoice','billing_id');
    }

    public function used_coupon(){
        return $this->belongsTo('App\Models\CouponUsed','id','billing_id');
    }
}
