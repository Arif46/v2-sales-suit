<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Widget extends Model
{
    use SoftDeletes;
    
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function widgetrole(){
        return $this->hasMany('App\Models\WidgetRole','widget_id','id');
    }
    
}
