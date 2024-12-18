<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileVisitor extends Model
{
   public function visitorByAgent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
   }

   public function visitorByAgentInfo(){
        return $this->belongsTo('App\Models\AgentInformation','agent_id','agent_id');
    }
}
