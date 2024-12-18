<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class UniCourseLevel extends Model
{
	// Auth::guard('agent')->user();

    public function level_details(){
        return $this->belongsTo('App\Models\CourseLevel','course_level_id','id');
    }
    public function application(){
        return $this->belongsTo('App\Models\UniCourseLevelApplication','course_level_id','level_id')->where('university_id',$this->university_id)->where('company_id',Auth::guard('agent')->user()->company_id); 
    }
    public function application_method(){
        return $this->belongsTo('App\Models\UniCourseLevelApplication','course_level_id','level_id')/*->where('company_id',Auth::guard('agent')->user()->company_id)*/; 
    }

}
