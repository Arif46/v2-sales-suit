<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRequirement extends Model{

	protected $guarded=['id'];

	public function maps(){

        return $this->hasMany(
            'App\Models\StudentRequirementMap',
            'student_requirement_id'
        );

	}

	public function creator(){
		return $this->belongsTo('App\Models\Admin', 'creator_id');
	}

}
