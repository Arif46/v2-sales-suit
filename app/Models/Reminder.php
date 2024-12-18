<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model{
    
    protected $guarded=['id'];

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','created_by','id');
    }

    public function responsible_person(){
        return $this->hasMany('App\Models\AgentReminder','reminder_id');
    }

    public function assigned_user(){
        return $this->hasMany('App\Models\AgentReminder','reminder_id');
    }

    public function enroll(){
        return $this->belongsTo('App\Models\Enrollment', 'enroll_id');
    }

    public function lead(){
        return $this->belongsTo('App\Models\Lead', 'lead_id');
    }

    public function applyuser_creator(){

        return $this->belongsTo(
            'App\Models\Applyuser', 'created_by'
        );

    }

    public function assigned_applyuser(){

        return $this->hasMany(
            'App\Models\ApplyuserReminder', 'reminder_id'
        );

    }

}
