<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

/*Relation::morphMap([
    'University' => 'App\Models\University',
    'Group' => 'App\Models\UniversityGroup',
    'Course' => 'App\Models\Course',
]);*/

class EntryRequirement extends Model
{
    public function university(){
        return $this->belongsTo('App\Models\University','university_id','id');
    }

    public function nationality(){
        return $this->belongsTo('App\Models\Country','nationality_id','id');
    }

    public function module(){
        return $this->morphTo();
    }
}
