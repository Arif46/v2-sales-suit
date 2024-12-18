<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceDetail extends Model
{
    protected $table = "invoice_details";

    public function breakdown(){
        return $this->belongsTo('App\Models\LeadPaymentBreakdown','payment_breakdown_id','id');
    }

}
