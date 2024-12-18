<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class AgentCounter extends Model
{
    use SoftDeletes;

    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }

    public function agentinformation(){
        return $this->belongsTo('App\Models\AgentInformation','agent_id','agent_id');
    }

    public function counter(){
        return $this->belongsTo('App\Models\Counter','id','id');
    }
}
