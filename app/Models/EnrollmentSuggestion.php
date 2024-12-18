<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnrollmentSuggestion extends Model
{
    protected $table = "enrollment_suggestions";

    public function subject_data(){
		return $this->hasMany('App\Models\EnrollmentSuggestionSubject','enrollment_suggestion_id');
	}

	public function lead(){
		return $this->belongsTo('App\Models\Lead', 'lead_id');
	}
	
	public function country(){
		return $this->belongsTo('App\Models\Country','destination_id','id');
	}

	public function university(){
		return $this->belongsTo('App\Models\University','university_id','id');
	}

	public function group(){
		return $this->belongsTo('App\Models\UniversityGroup','group_id','id');
	}
	public function level(){
		return $this->belongsTo('App\Models\CourseLevel','level_id','id');
	}
	public function courseGroup(){
		return $this->belongsTo('App\Models\CourseGroup','course_group_id','id');
	}

}
