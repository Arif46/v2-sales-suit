<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadStudyGap extends Model{

    use SoftDeletes;

    protected $guarded=['id'];
    
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

}
