<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadEmailCommunication extends Model
{
    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function agent_info(){
        return $this->belongsTo('App\Models\AgentInformation','added_by','agent_id');
    }
}
