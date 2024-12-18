<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Token extends Model
{
    use SoftDeletes;

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function assigned_user(){
        return $this->hasMany('App\Models\AgentToken','token_id');
    }


    public function assignUser(){
        return $this->belongsToMany(Agent::class,'agent_tokens',
            'token_id','agent_id')->withPivot('read_unread');
    }


    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }



    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','nationalities_id','id');
    }

    public function department(){
        return $this->belongsTo('App\Models\TokenCategory','token_categories_id','id');
    }

    public function counter(){
        return $this->belongsTo('App\Models\Counter','counter_id','id');
    }
}
