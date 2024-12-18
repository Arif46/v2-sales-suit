<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubagentUser extends Model
{
    use SoftDeletes;
    
    public function subagent(){
        return $this->belongsTo('App\Models\SubagentInformation','subagent_id','id');
    }

    public function user(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    
}
