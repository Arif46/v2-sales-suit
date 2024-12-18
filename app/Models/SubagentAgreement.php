<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubagentAgreement extends Model
{
    use SoftDeletes; 
    
    public function subagent(){
        return $this->belongsTo('App\Models\SubagentInformation','subagent_id','id')->orderBy('id','DESC');
    }

    public function commissions(){
        return $this->hasMany('App\Models\SubagentCommission','agreement_id','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }
}
