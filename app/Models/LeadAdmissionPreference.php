<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\CourseLevel;

class LeadAdmissionPreference extends Model
{
    use SoftDeletes;
    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function course_data($id){
        $query = CourseLevel::find($id);
        return $query->name;
    }
    public function university(){
        return $this->belongsTo('App\Models\Universitylist','university_id','id');
    }
    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }
}
