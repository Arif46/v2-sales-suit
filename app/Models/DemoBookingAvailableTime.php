<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoBookingAvailableTime extends Model{

	protected $guarded=['id'];

	public function available_date(){

		return $this->belongsTo(
			'App\Models\DemoBookingAvailableDate',
			'available_date_id'
		);

	}

	public function demo_booking(){

		return $this->hasOne(
			'App\Models\DemoBooking',
			'time_slot_id'
		);

	}

	public function admin(){

		return $this->belongsTo(
			'App\Models\Admin',
			'admin_id'
		);

	}

}
