<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadStatus extends Model
{
    use SoftDeletes;

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function parent_data(){
        return $this->belongsTo('App\Models\LeadStatus','parent_id','id');
    }

    public function children(){
        return $this->hasMany('App\Models\LeadStatus','parent_id','id')->orderBy('serial_count','ASC');
    }
}
