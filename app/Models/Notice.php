<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use SoftDeletes;

    public function added_by_data(){
        return $this->belongsTo('App\Models\SubagentUser','added_by','id');
    }

    public function assigned_user(){
        return $this->hasMany('App\Models\AgentNotice','notice_id');
    }


    public function assignUser(){
        return $this->belongsToMany(SubagentUser::class,'agent_notices',
            'notice_id','subagent_id')->withPivot('read_unread');
    }



    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }



    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }
}
