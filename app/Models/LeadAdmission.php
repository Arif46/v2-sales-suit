<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\CourseLevel;

class LeadAdmission extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function course_data($id){
        $query = CourseLevel::find($id);
        return $query->name;
    }
    public function university(){
        return $this->belongsTo('App\Models\University','university_id','id');
    }
    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }
    public function course(){
        return $this->belongsTo('App\Models\CourseGroup','course_id','id');
    }
    public function level(){
        return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }
}
