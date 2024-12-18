<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventTodo extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function event(){
    	return $this->belongsTo('App\Models\Event', 'event_id');
    }

    public function event_time(){
    	return $this->belongsTo('App\Models\EventTime', 'event_time_id');
    }

    public function participant(){
    	return $this->belongsTo('App\Models\EventParticipant', 'participant_id');
    }

    public function assigned_to(){
    	return $this->belongsTo('App\Models\Agent', 'assigned_to_id');
    }

}
