<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniIntake extends Model{

	protected $guarded=['id'];

	public function level(){
		return $this->belongsTo('App\Models\Level', 'level_id');
	}

	public function university(){
		return $this->belongsTo('App\Models\University', 'uni_id');
	}

}
