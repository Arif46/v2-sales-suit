<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class EventParticipant extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }

    public function supervisor(){
        return $this->belongsTo('App\Models\Agent', 'supervisor_id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }
    public function eventTime(){
        return $this->belongsTo('App\Models\EventTime','event_time_id','id');
    }
    public function countryName(){
        return $this->hasOne('App\Models\Country','id','destination');
    }
    public function university(){
        return $this->hasOne('App\Models\University','id','universitylist_id');
    }

    public function universityGroup(){
        return $this->hasOne('App\Models\UniversityGroup','id','universitygroup_id');
    }
    
    public function assignStaff(){
        return $this->hasMany('App\Models\EventDayWiseStaff','participant_id');
    }
    public function assignAgent(){
        return $this->hasMany('App\Models\EventMarketCategory','participant_id');
    }
    public function todo(){
        return $this->hasMany('App\Models\EventTodo','participant_id');
    }
    public function delegates(){
        return $this->hasMany('App\Models\EventDelegate','participant_id');
    }

    public function related_university_group(){

        return $this->belongsTo(
            'App\Models\UniversityGroup',
            'universitygroup_id'
        );
        
    }

    public function market_categories(){
        return $this->hasMany('App\Models\EventMarketCategory','participant_id');
    }

    public function related_university(){

        return $this->belongsTo(
            'App\Models\University',
            'universitylist_id'
        );

    }

}
