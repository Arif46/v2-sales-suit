<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventQuery extends Model{

	protected $guarded=['id'];

	public function participants(){

		return $this->hasMany('App\Models\EventQueryParticipant', 'event_query_id');

	}

	public function creator(){

		return $this->belongsTo('App\Models\Agent', 'creator_id');

	}

	public function editor(){

		return $this->belongsTo('App\Models\Agent', 'editor_id');

	}

	public function event(){
		return $this->belongsTo('App\Models\Event', 'event_id');
	}

	public function mobile_country(){
		return $this->belongsTo('App\Models\Country', 'mobile_country_id');
	}

	public function course_level(){
		return $this->belongsTo('App\Models\CourseLevel', 'level_id');
	}

	public function nationality(){
		return $this->belongsTo('App\Models\Country', 'nationalities_id');
	}

	public function event_time(){
		return $this->belongsTo('App\Models\EventTime', 'event_time_id');
	}

	public function notes_editor(){

		return $this->belongsTo('App\Models\Agent', 'notes_editor_id');

	}

}
