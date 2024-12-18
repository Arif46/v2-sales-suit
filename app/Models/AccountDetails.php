<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountDetails extends Model
{
    protected $table = "account_details";


    public function installment(){
        return $this->hasMany('App\Models\LeadPaymentBreakdown','account_id','id')->where('installment_no',1);
    }
    public function term(){
        return $this->hasMany('App\Models\LeadPaymentBreakdown','account_id','id')->where('term_no',1);
    }

}
