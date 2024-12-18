<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Counter extends Model
{
    use SoftDeletes;

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

//    public function user_info(){
//        return $this->belongsTo('App\Models\Agent','agent_id','id');
//    }

    public function assigned_user(){
        return $this->belongsTo('App\Models\Agent','agent_id');
    }


    public function assignUser(){
        return $this->belongsToMany(Agent::class,'agent_counters',
            'token_id','counter_id')->withPivot('read_unread');
    }
}