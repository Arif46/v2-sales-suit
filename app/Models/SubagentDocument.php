<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubagentDocument extends Model
{
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
}