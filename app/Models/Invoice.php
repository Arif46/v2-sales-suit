<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    protected $table = "invoices", $guarded=['id'];

    public function group(){
        return $this->belongsTo('App\Models\UniversityGroup','invoice_to','id');
    }
    public function university(){
        return $this->belongsTo('App\Models\University','invoice_to','id');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Country','currency_id','id');
    }
    public function bank_info(){
        return $this->belongsTo('App\Models\AgentBank','agent_bank_id','id');
    }
    public function invoice_item(){
        return $this->hasMany('App\Models\InvoiceDetail','invoice_id');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company', 'company_id');
    }

    public function office(){
        return $this->belongsTo('App\Models\Office', 'office_id');
    }

}
