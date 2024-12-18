<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentAppointment extends Model
{
    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }
}
