<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class EventTime extends Model{

    //protected $dates = ["event_start","event_end","event_start_time","event_end_time"];

    use SoftDeletes;

    protected $fillable=[
        'event_start_time',
        'event_end_time',
        'event_supervisor'
    ];

    public function participentsWithGroupUniversity(){

        $instance =$this->hasMany(EventParticipant::class);
        $instance->whereNotNull('universitygroup_id');
        $instance->whereNotNull('universitylist_id');
        return $instance;

    }

    public function universityList(){

        $instance =$this->hasMany(EventParticipant::class);
        $instance->whereNull('universitygroup_id');
        return $instance;

    }

    public function related_event_supervisor(){
        return $this->belongsTo('App\Models\Agent', 'event_supervisor');
    }

    public function related_event(){
        return $this->belongsTo('App\Models\Event', 'event_id');
    }

    public function participants(){

        return $this->hasMany('App\Models\EventParticipant', 'event_time_id');

    }

    public function marketing_categories(){

        return $this->hasMany('App\Models\EventMarketCategory', 'event_time_id');

    }

}
