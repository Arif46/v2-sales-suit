<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminTaskRelatedAdmin extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

    public function admin(){
        return $this->belongsTo('App\Models\Admin', 'admin_id');
    }

    public function related_task(){

    	return $this->belongsTo(
    		'App\Models\AdminTask',
    		'admin_task_id'
    	);
    	
    }

}
