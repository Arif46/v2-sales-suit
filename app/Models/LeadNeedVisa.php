<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadNeedVisa extends Model
{
    protected $table = "lead_need_visa";

    public function destination(){
		return $this->belongsTo('App\Models\Country','destination_id','id');
	}
	public function country_info(){
		return $this->belongsTo('App\Models\Country','country','id');
	}
	public function visaType(){
         return $this->belongsTo('App\Models\VisaType','visa_type','id');
    }
}
