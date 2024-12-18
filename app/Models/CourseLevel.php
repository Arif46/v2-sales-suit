<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;
Use DB;

/*Relation::morphMap([
    'Admin' => 'App\Models\Admin',
    'Agent' => 'App\Models\Agent',
]);*/

class CourseLevel extends Model{

    use SoftDeletes;

    public function status_by(){
        return $this->belongsTo('App\Models\Admin','status_by_id','id');
    }

    public function updated_by(){
        return $this->belongsTo('App\Models\Admin','updated_by_id','id');
    }

    public function added_by() {
        return $this->belongsTo('App\Models\Admin','added_by_id','id');
    } 

    public static function level_name($id){
        $row = CourseLevel::find($id);
        return $row->name;
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function enrollments(){
        return $this->hasMany('App\Models\Enrollment', 'level_id');
    }

}
