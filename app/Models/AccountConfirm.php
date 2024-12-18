<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountConfirm extends Model
{
    protected $table = "account_confirm";

    
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
    public function enrollment(){
        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }
    public function installment(){
        return $this->hasMany('App\Models\LeadPaymentBreakdown','account_id','id')->where('installment_no',1);
    }
    public function addition_deduction(){
        return $this->hasMany('App\Models\AccountAdditionDeduction','account_confirm_id','id');
    }
    public function term(){
        return $this->hasMany('App\Models\LeadPaymentBreakdown','account_id','id')->where('term_no',1);
    }
    public function account_details(){
        return $this->hasOne('App\Models\AccountDetails','account_id','id');
    }
    public function account_subagent_commission(){
        return $this->hasOne('App\Models\AccountSubagentCommission','account_confirm_id','id');
    }

}
