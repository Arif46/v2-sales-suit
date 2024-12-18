<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaApplicationCrm extends Model{

	protected $guarded=['id'];

	public function visa_application_info(){
		return $this->belongsTo('App\Models\VisaApplicationInfo', 'visa_application_info_id');
	}

    public function lead(){
    	return $this->belongsTo('App\Models\Lead', 'lead_id');
    }

    public function channel(){
        return $this->belongsTo('App\Models\Crm_Channel', 'channel_id');
    }

    public function purpose(){
        return $this->belongsTo('App\Models\CrmPurpose',  'purpose_id');
    }

}
