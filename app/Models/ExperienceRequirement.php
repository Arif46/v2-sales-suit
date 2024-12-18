<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExperienceRequirement extends Model
{
    public function parent(){
        return $this->belongsTo('App\Models\EntryRequirement','entry_id','id');
    }
}
