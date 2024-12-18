<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadPaymentBreakdown extends Model
{
    protected $table = "lead_payment_breakdown";

    public function accountConfirm(){
        return $this->belongsTo('App\Models\AccountConfirm','account_id','id');
    }

}
