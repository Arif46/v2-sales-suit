<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommsTaskRemark extends Model
{
    use SoftDeletes;
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function task(){
        return $this->belongsTo('App\Models\CommsTask','task_id','id');
    }

    public function admin_task(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }
}
