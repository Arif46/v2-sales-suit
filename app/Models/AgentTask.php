<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Auth;
class AgentTask extends Model
{
    use SoftDeletes;

    protected $guarded=['id'];

    public static function notifications(){
        $agent_id = Auth::guard('agent')->user()->id;
        return AgentTask::with('agent')->where('agent_id',$agent_id)->where('seen_status',0)->get();
    }
    
    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }

    public function agentinformation(){
        return $this->belongsTo('App\Models\AgentInformation','agent_id','agent_id');
    }
    public function agent_for_task(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }
    public function taskInfo(){
        return $this->belongsTo('App\Models\Task','task_id','id');
    }
    public function agent_info(){
        return $this->belongsTo('App\Models\AgentInformation','agent_id','agent_id');
    }
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
}
