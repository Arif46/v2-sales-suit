<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversityApplyMode extends Model
{
    public function level_data(){
        return $this->belongsTo('App\Models\Level','level_id','id');
    }

    public function university_data(){
        return $this->belongsTo('App\Models\University','university_id','id');
    }

    public function check_mode($uni, $level){
        return UniversityApplyMode::where('university_id',$uni)->where('level_id',$level)->pluck('status')->first();
    }
}
