<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRequirementGroup extends Model{

	protected $guarded=['id'];

	public function maps(){

		return $this->hasMany(
			'App\Models\StudentRequirementMap',
			'group_id'
		);

	}

}
