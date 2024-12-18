<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;
Use DB;

// Relation::morphMap([
//     'Admin' => 'App\Models\Admin',
//     'Agent' => 'App\Models\Agent',
// ]);

class Universitylist extends Model
{
    protected $table = 'universitylists';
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

    public function nationality(){
        return $this->belongsTo('App\Models\Country','nationality_id','id');
    }

    public static function level_name($id){
        $row = Universitylist::find($id);
        return $row->name;
    }
}
