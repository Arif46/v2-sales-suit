<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VisaType extends Model
{
    use SoftDeletes;

    public function status_by_data(){
        return $this->belongsTo('App\Models\Admin','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Admin','updated_by','id');
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }
}
