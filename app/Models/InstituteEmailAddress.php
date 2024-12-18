<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteEmailAddress extends Model
{
    protected $table='institute_email_addresses';

    public function updatedBy(){
    	return $this->belongsTo('App\Models\Applyuser','updated_by','id');
    }

    public function courseLevel(){
		return $this->belongsTo('App\Models\CourseLevel','course_level','id');
	}
}
