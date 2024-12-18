<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SamsInvoice extends Model
{
	protected $table = "sams_invoices";
    public function company(){
        return $this->belongsTo('App\Models\Company','company_id','id');
    }
    public function coupon(){
        return $this->belongsTo('App\Models\Coupon','coupon_id','id');
    }
    public function package(){
        return $this->belongsTo('App\Models\Package','package_id','id');
    }
    public function invoice_for(){
        return $this->belongsTo('App\Models\Agent','transaction_by','id');
    }
    public function pricing_period_data(){
        return $this->belongsTo('App\Models\PricingPeriod','pricing_period','value');
    }
    public function invoice_details(){
        return $this->hasMany('App\Models\SamsInvoiceDetail','invoice_id','id');
    }
    public function invoice_details_extra(){
        return $this->hasMany('App\Models\SamsInvoiceDetail','invoice_id','id')->where('type','Extra');
    }

    public function invoice_reason(){
        return $this->belongsTo('App\Models\SamsInvoiceReason','invoice_id','id');
    }

    public function sams_bank_account(){
        return $this->hasOne('App\Models\SamsBankAccount','company_id','company_id');
    }

    public function invoice_details_user(){
        return $this->hasMany('App\Models\SamsInvoiceDetail','invoice_id','id')->whereIn('type',['User','Package','Extra']);
    }
}
