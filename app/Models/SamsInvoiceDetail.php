<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SamsInvoiceDetail extends Model
{
	protected $table = "sams_invoice_details";
    
	public function SamsInvoice(){
        return $this->belongsTo('App\Models\SamsInvoice','invoice_id','id');
   	}
}
