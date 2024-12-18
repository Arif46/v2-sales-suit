<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentStatusHistories extends Model{

    protected $table = 'enrollment_status_history', $guarded=['id'];
    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','changed_by','id');
    }

    public function defer_request_time(){

        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
        
    }

    public function agent(){
    	return $this->belongsTo('App\Models\Agent','changed_by');
    }

}
