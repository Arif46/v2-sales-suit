<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskRelatedApplyuser extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

    public function applyuser(){
        return $this->belongsTo('App\Models\Applyuser', 'applyuser_id');
    }

    public function related_task(){

    	return $this->belongsTo(
    		'App\Models\ApplyuserTask',
    		'applyuser_task_id'
    	);
    	
    }

}
