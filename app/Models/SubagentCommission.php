<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubagentCommission extends Model
{
    use SoftDeletes;

    public function agreement_data(){
        return $this->belongsTo('App\Models\SubagentAgreement','agreement_id','id');
    }

    public function level_data(){
        return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }
}
