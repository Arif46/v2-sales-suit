<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplyuserTaskRemark extends Model{

    use SoftDeletes;

    public function added_by_data(){

        return $this->belongsTo(
        	'App\Models\Applyuser', 'added_by'
        );

    }

    public function applyuser_task(){

        return $this->belongsTo(
        	'App\Models\Applyuser', 'applyuser_task_id'
        );

    }

}
