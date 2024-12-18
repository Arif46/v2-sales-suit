<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model{

    protected $guarded=['id'];
    protected $appends=['waiting_time'];

    public function service(){
        return $this->belongsTo('App\Models\Service', 'service_id');
    }

    public function assigned(){

        $assigned_user_type=$this->assigned_user_type;

        if(empty($assigned_user_type)){
            $assigned_user_type='App\Models\Agent';
        }

        return $this->belongsTo($assigned_user_type,'assigned_to','id');

    }
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
    public function enrollment(){
        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }
    public function admissionPreference(){
        return $this->belongsTo('App\Models\LeadAdmission','admission_id','id');
    }

    public function assigned_user(){

        $assigned_user_type=$this->assigned_user_type;

        if(empty($assigned_user_type)){
            $assigned_user_type='App\Models\Agent';
        }

        return $this->belongsTo($assigned_user_type,'assigned_to','id');

    }

    public function added_by_data(){

        $creator_type=$this->creator_type;

        if(empty($creator_type)){
            $creator_type='App\Models\Agent';
        }

        return $this->belongsTo($creator_type,'added_by','id');

    }

    /*public function timezone(){
        return $this->belongsTo('App\Models\Office','office_id','id');
    }*/

    public function related_event(){
        return $this->belongsTo('App\Models\Event', 'event_id');
    }

    public function remarks(){
        return $this->hasMany('App\Models\AppointmentRemark', 'appointment_id');
    }

    public function office(){
        return $this->belongsTo('App\Models\Office','office_id','id');
    }

    public function event_query(){
        return $this->belongsTo('App\Models\EventQuery', 'event_query_id');
    }

    public function event_query_participant(){

        return $this->belongsTo(
            'App\Models\EventQueryParticipant',
            'event_query_participant_id'
        );
        
    }

    public function getWaitingTimeAttribute($value){

        if($this->checked_in_at && !$this->attended_at){
            return now()->parse($this->checked_in_at)->diffForHumans();
        }else return NULL;

    }

    public function demo_booking(){

        return $this->hasOne(
            'App\Models\DemoBooking',
            'appointment_id'
        );

    }

    public function clients(){

        return $this->hasMany(
            'App\Models\AppointmentClient',
            'appointment_id'
        );

    }

    public function activity_logs(){

        return $this->hasMany(
            'App\Models\AppointmentActivityLog',
            'appointment_id'
        );

    }

}
