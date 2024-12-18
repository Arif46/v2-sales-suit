<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnrollmentRemarks extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function applyuser_added_by_data(){
        return $this->belongsTo('App\Models\Applyuser','added_by','id');
    }

    public function enr_last_remarks($id){
    	return EnrollmentRemarks::where('enrollment_id','id')->orderBy('id','DESC')->first();

    }
}
