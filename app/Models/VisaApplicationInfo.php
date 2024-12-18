<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaApplicationInfo extends Model{

	protected $guarded=['id'];

	public function remarks(){
		return $this->hasMany('App\Models\VisaApplicationRemark', 'visa_application_info_id');
	}

	public function crms(){
		return $this->hasMany('App\Models\VisaApplicationCrm', 'visa_application_info_id');
	}

}
