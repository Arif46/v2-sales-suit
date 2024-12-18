<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentSamsApplyStatus extends Model{

	protected $guarded=['id'];

	public function enrollment(){

		return $this->belongsTo('App\Models\Enrollment', 'enrollment_id');

	}
	
}
