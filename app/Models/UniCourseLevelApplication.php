<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniCourseLevelApplication extends Model
{
    public function course_level(){
        return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }

}
