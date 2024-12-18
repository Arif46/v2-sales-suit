<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentUpdateRequest extends Model
{
    protected $table = "enrollment_update_requests";

    
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
    public function enrollment(){
        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }
    public function creator_agent(){
        return $this->belongsTo('App\Models\Agent', 'created_by');
    }
    public function creator_applyuser(){
        return $this->belongsTo('App\Models\Applyuser', 'created_by');
    }

}
