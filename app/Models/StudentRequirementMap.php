<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRequirementMap extends Model{

	protected $guarded=['id'];

    public function lead(){
        
        return $this->belongsTo(
            'App\Models\Lead',
            'lead_id'
        );

    }

    public function student_requirement(){

        return $this->belongsTo(
        	'App\Models\StudentRequirement',
        	'student_requirement_id'
        );

    }

    public function applyuser_creator(){

        return $this->belongsTo('App\Models\Applyuser', 'creator_id');

    }

    public function agent_creator(){
        return $this->belongsTo('App\Models\Agent', 'creator_id');
    }

    public function enrollment(){

        return $this->belongsTo(
            'App\Models\Enrollment',
            'enrollment_id'
        );

    }

}
