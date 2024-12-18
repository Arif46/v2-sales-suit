<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniScholarship extends Model{

	protected $table="uni_scholarships";

	public function university(){
		return $this->belongsTo('App\Models\University','university_id', 'id');
	}

    public function group(){
        return $this->belongsTo('App\Models\UniversityGroup','group_id', 'id');
    }

    public function courseLevel(){
        return $this->belongsTo('App\Models\CourseLevel','course_level_id', 'id');
    }

    public function currency(){
        return $this->belongsTo('App\Models\Country','currency_id', 'id');
    }

    public function applyuser_data(){
        return $this->belongsTo('App\Models\Applyuser','updated_by', 'id');
    }

}
