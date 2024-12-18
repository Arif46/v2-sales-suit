<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;

/*Relation::morphMap([
    'Admin' => 'App\Models\Admin',
    'Agent' => 'App\Models\Agent',
]);*/

class Course extends Model
{
    use SoftDeletes;
    public function level_data(){
        return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }

    public function status_by(){
        return $this->morphTo();
    }

    public function updated_by(){
        return $this->morphTo();
    }

    public function added_by() {
        return $this->morphTo();
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function university(){
        return $this->belongsTo('App\Models\University','university_id','id');
    }

    public function group(){
        return $this->belongsTo('App\Models\UniversityGroup','group_id','id');
    }

    public function course_group(){
        return $this->belongsTo('App\Models\CourseGroup','course_group_id','id');
    }

    public function acc_req_module() {
        return $this->morphMany('App\Models\AccademicRequirement', 'module');
    }

    public function lang_req_module() {
        return $this->morphMany('App\Models\LanguageRequirement', 'module');
    }

    public function exp_req_module() {
        return $this->morphMany('App\Models\ExperienceRequirement', 'module');
    }
}
