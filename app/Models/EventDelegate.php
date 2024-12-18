<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventDelegate extends Model
{
   use SoftDeletes;
    public function delegateNameById(){
        return $this->belongsTo('App\Models\EventDayWiseDelegate','delegate_id','id');
    }
    public function eventDateTime(){
        return $this->belongsTo('App\Models\EventTime','event_time_id','id');
    }
    public function eventParticipant(){
        return $this->belongsTo('App\Models\EventParticipant','participant_id','id');
    }
    public function delegateInfo(){
        return $this->belongsTo('App\Models\EventDayWiseDelegate','delegate_id','id');
    }
}
