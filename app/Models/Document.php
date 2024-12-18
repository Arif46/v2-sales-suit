<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;

/*Relation::morphMap([
    'Admin' => 'App\Models\Admin',
    'Agent' => 'App\Models\Agent',
]);*/

class Document extends Model
{
    use SoftDeletes;

    public function status_by(){
        return $this->morphTo();
    }

    public function updated_by(){
        return $this->morphTo();
    }

    public function added_by() {
        return $this->morphTo();
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function nationality(){
        return $this->belongsTo('App\Models\Country','nationalities_id','id');
    }

    public function level(){
        return $this->belongsTo('App\Models\CourseLevel','level_id','id');
    }

    public function document_lists(){
        return $this->hasMany('App\Models\DocumentList','document_id');
    }
}
