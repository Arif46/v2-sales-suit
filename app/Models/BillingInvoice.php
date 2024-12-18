<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingInvoice extends Model
{
    protected $table = 'billing_invoices';

    public function billing(){
		return $this->belongsTo('App\Models\BillingHistory', 'billing_id');
	}

	public function invoice(){
		return $this->belongsTo('App\Models\CurrentInvoice', 'invoice_id');
	}
}
