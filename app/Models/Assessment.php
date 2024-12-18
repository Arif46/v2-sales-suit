<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $table = "assessments";

    public function enrollment(){
		return $this->belongsTo('App\Models\Enrollment', 'enrollment_id');
	}

	public function lead(){
		return $this->belongsTo('App\Models\Lead', 'lead_id');
	}

    public function enrollment_suggestions(){
		return $this->hasMany('App\Models\EnrollmentSuggestion','assessment_id');
	}
}
