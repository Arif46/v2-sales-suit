<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyApplicationStep extends Model{
	
	protected $table = "apply_application_steps";

	public function application(){
		return $this->belongsTo('App\Models\ApplyApplication', 'application_id');
	}
	
	public function assigned(){
		return $this->belongsTo('App\Models\Applyuser', 'assigned_to');
	}
	
}
