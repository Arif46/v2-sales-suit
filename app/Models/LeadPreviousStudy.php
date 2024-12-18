<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadPreviousStudy extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    protected $casts=[
        'lead_id'=>'integer',
        'country_id'=>'integer',
        'level_id'=>'integer'
    ];

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function course_level(){
        return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }

}
