<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskRemark extends Model
{
    use SoftDeletes;
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function task(){
        return $this->belongsTo('App\Models\Task','task_id','id');
    }
}
