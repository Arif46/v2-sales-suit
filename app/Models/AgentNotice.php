<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class AgentNotice extends Model
{
    use SoftDeletes;

    public function agent(){
        return $this->belongsTo('App\Models\SubagentUser','subagent_id','id');
    }

    public function agentinformation(){
        return $this->belongsTo('App\Models\SubagentInformation','subagent_id','subagent_id');
    }
}
