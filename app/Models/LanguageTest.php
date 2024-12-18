<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;

/*Relation::morphMap([
    'Admin' => 'App\Models\Admin',
    'Agent' => 'App\Models\Agent',
]);*/

class LanguageTest extends Model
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

    public function parent_data(){
        return $this->belongsTo('App\Models\LanguageTest','parent','id');
    }
}
