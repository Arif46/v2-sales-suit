<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoBooking extends Model{

	protected $guarded=['id'];

	public function country(){

		return $this->belongsTo(
			'App\Models\Country', 'country_id'
		);

	}

	public function time_slot(){

		return $this->belongsTo(
			'App\Models\DemoBookingAvailableTime',
			'time_slot_id'
		);

	}

	public function appointment(){

		return $this->belongsTo(
			'App\Models\Appointment',
			'appointment_id'
		);

	}

	public function assigned_admin(){

		return $this->belongsTo(
			'App\Models\Admin', 'assigned_admin_id'
		);

	}

	public function phone_country(){

		return $this->belongsTo(
			'App\Models\Country', 'phone_country_id'
		);

	}

}
