<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupUniversity extends Model{

    protected $guarded=['id'];

    public function university(){
        return $this->belongsTo('App\Models\University','university_id','id');
    }

    public function group(){
        return $this->belongsTo('App\Models\UniversityGroup','group_id','id');
    }
    
    
    /*public function universities(){
        return $this->hasMany('App\Models\UniversityGroup','group_id','id');
    }*/
    public function universityname(){
        return $this->belongsTo('App\Models\University','university_id','id');
    }
    
}
