<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailCounter extends Model{

	protected $guarded=['id'];

	public function offices(){
		return $this->belongsTo('App\Models\Office', 'office_id');
	}

	public function country(){
		return $this->belongsTo('App\Models\Country', 'company_id');
	}

}
