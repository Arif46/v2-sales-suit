<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommsTask extends Model
{
    use SoftDeletes;

    protected $table='comms_tasks';
    protected $guarded=['id'];

    public function added_by_data(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }

    public function task_activity_last(){
        return $this->belongsTo('App\Models\CommsTaskActivity','id','task_id')->orderBy('id', 'ASC');
    }

    public function responsible_person_data(){
        return $this->belongsTo('App\Models\Admin','responsible_person','id');
    }

    public function taskRemarks(){
        return $this->hasMany('App\Models\CommsTaskRemark','task_id')->orderBy('pin_status', 'DESC');
    }

    public function tasktype(){

        return $this->belongsTo('App\Models\CompanyTaskType','task_type','id');
    }
}
