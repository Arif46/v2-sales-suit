<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class AgentDocument extends Model
{
    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }
}
