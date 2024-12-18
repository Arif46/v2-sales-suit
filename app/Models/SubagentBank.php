<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubagentBank extends Model
{
    public function country(){
    	return $this->belongsTo('App\Models\country','country_id','id');
    }
}
