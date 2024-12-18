<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadAccountManager extends Model
{
    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }

    public function agent_info(){
        return $this->belongsTo('App\Models\AgentInformation','agent_id','agent_id');
    }

    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
}
