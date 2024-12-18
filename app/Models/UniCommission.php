<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniCommission extends Model
{
     protected $table = 'uni_commissions';
     
    public function university(){
     	return $this->hasOne('App\Models\Universitylist','id','university_id');
    }
    public function uni_level(){
     	return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }
}
