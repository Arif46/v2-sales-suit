<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesNewAgent extends Model
{
    public function country(){
		return $this->belongsTo('App\Models\Country','country_id','id');
	}

	public function remarks_all(){
		return $this->hasMany('App\Models\CompanyRemarks','sales_lead_id')->orderBy('pin_status','DESC')->orderBy('created_at','DESC');
	}

	public function agency_comms(){
		return $this->hasMany('App\Models\CompanyComms','sales_lead_id')->orderBy('id','DESC');
	}

	public function agency_task(){
		return $this->hasMany('App\Models\CommsTask','sales_lead_id')->orderBy('id','DESC');
	}

	 public function last_activity(){

        return $this->hasMany('App\Models\AdminCrudOperation', 'module_id')->where('module_type','Sales Suits');
    }

    public function added_by(){
        return $this->belongsTo('App\Models\Admin','created_by');
    }

    public function contact_country(){
        return $this->belongsTo('App\Models\Country', 'phone_country_id');
    }

    public function accepted_by_data(){
        return $this->belongsTo('App\Models\Admin', 'accepted_supervisor_by');
    }

    public function channel(){
        return $this->belongsTo('App\Models\Channel', 'channel_id');
    }


    public function appointment(){
		return $this->hasMany('App\Models\Appointment','sales_lead_id')->orderBy('id','DESC');
	}


    public function multiTags(){
        return $this->hasMany('App\Models\SalesSuiteTag','sales_lead_id')->where('tags', '<>', '');   
    }
 

 
}
