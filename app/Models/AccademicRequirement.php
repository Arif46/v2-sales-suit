<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccademicRequirement extends Model
{
    public function level_data(){
    	return $this->belongsTo('App\Models\Level','level_id','id');
    }

    public function parent(){
    	return $this->belongsTo('App\Models\EntryRequirement','entry_id','id');
    }
}
