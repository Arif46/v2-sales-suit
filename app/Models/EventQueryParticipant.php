<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventQueryParticipant extends Model{
	
	protected $guarded=['id'];

	public function event_query(){

		return $this->belongsTo('App\Models\EventQuery', 'event_query_id');

	}

	public function event_participant(){

		return $this->belongsTo(
			'App\Models\EventParticipant',
			'event_participant_id'
		);

	}

	public function appointment(){

		return $this->hasOne(
			'App\Models\Appointment',
			'event_query_participant_id'
		);

	}

}
