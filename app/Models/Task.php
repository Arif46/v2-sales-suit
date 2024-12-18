<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $guarded=['id'];

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function task_activity_last(){
        return $this->belongsTo('App\Models\TaskActivity','id','task_id')->orderBy('id', 'ASC');
    }

    public function assigned_user(){
        return $this->hasMany('App\Models\AgentTask','task_id');
    }

    public function responsible_person(){
        return $this->hasMany('App\Models\AgentTask','task_id')->where('type', 2);
    }

    public function ongoing_agent_task(){
        return $this->hasMany('App\Models\AgentTask','task_id');
    }

    public function agent_task(){
        return $this->hasMany('App\Models\AgentTask','task_id','id');
    }

    public function agent_tasks(){
        return $this->hasMany('App\Models\AgentTask','task_id','id');
    }

    public function assisting(){
        return $this->hasMany('App\Models\AgentTask','task_id')->where('type',3);
    }

    public function following(){
        return $this->hasMany('App\Models\AgentTask','task_id')->where('type',4);
    }

    public function taskRemarks(){
        return $this->hasMany('App\Models\TaskRemark','task_id')->orderBy('pin_status', 'DESC');
    }

    public function last_remark(){
        return $this->hasOne('App\Models\TaskRemark', 'task_id')->orderBy('id','DESC');
    }

    public function remark_count(){
        return $this->hasMany('App\Models\TaskRemark', 'task_id')->whereDate('created_at' ,'>=' , now()->subDays(2) );
    }

    public function taskFiles(){
        return $this->hasMany('App\Models\TaskFile','task_id');
    }

    public function assignUser(){
        return $this->belongsToMany(Agent::class,'agent_tasks',
            'task_id','agent_id')->withPivot('isStarted');
    }

    public function leads(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function enrollments(){

        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }

    public function tasktype(){

        return $this->belongsTo('App\Models\TaskCategory','task_categories_id','id');
    }

    public function task_checklists(){
             return $this->hasMany('App\Models\TaskChecklist','task_id');

    }

    public function timezone(){
            return $this->belongsTo('App\Models\Office','office_id','id');
    }

    public function office(){

        return $this->belongsTo('App\Models\Office','office_id','id');
    }

    public function event(){

        return $this->belongsTo('App\Models\Event','task_event','id');
    }


    public function admin_task(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }
}
