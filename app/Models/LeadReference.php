<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadReference extends Model{

	protected $guarded=['id'];

	public function related_lead(){
		return $this->belongsTo('App\Models\Lead', 'lead_id');
	}

	public function mobile_number_country(){
		
		return $this->belongsTo(
			'App\Models\Country',
			'mobile_number_country_id'
		);
		
	}

}
