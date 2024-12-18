<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentClient extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

	public function country(){

		return $this->belongsTo('App\Models\Country', 'country_id');

	}

	public function appointment(){

		return $this->belongsTo('App\Models\Appointment', 'appointment_id');

	}

}
