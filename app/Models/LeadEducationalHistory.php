<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadEducationalHistory extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function level(){
        return $this->belongsTo('App\Models\Level','level_id','id');
    }
    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }
}
