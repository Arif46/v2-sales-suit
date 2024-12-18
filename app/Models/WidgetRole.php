<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class WidgetRole extends Model
{
    //use SoftDeletes;
    
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function rolename(){
        return $this->belongsTo('App\Models\Role','role_id','id');
    }
}
