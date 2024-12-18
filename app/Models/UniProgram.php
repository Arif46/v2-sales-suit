<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniProgram extends Model{

	protected $guarded=['id'];

	public function level(){
		return $this->belongsTo('App\Models\Level','level_id');
	}

    public function uni_intakes(){
        return $this->hasMany('App\Models\UniIntake','level_id');
    }

}
