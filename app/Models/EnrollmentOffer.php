<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentOffer extends Model
{
    protected $table = 'enrollment_offer', $guarded=['id'];
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function added_by_applyuser(){
        return $this->belongsTo('App\Models\Applyuser','added_by','id');
    }
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
    public function enrollment(){
        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }
    public function EnrollmentStatus(){
        return $this->belongsTo('App\Models\EnrollmentStatus','purpose','id');
    }
}
