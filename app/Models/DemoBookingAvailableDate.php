<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoBookingAvailableDate extends Model{

	protected $guarded=['id'];

	public function available_timeslots(){

		return $this->hasMany(
			'App\Models\DemoBookingAvailableTime',
			'available_date_id'
		);

	}

}
