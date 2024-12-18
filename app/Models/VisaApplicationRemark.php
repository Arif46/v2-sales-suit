<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaApplicationRemark extends Model{

	protected $guarded=['id'];

	public function visa_application_info(){
		return $this->belongsTo('App\Models\VisaApplicationInfo', 'visa_application_info_id');
	}

	public function creator(){
		return $this->belongsTo('App\Models\Agent', 'creator_id');
	}

	public function editor(){
		return $this->belongsTo('App\Models\Agent', 'editor_id');
	}

}
