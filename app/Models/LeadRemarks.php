<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadRemarks extends Model
{
    use SoftDeletes;
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function lastremark($id){
        return LeadRemarks::where('lead_id','id')->orderBy('id','DESC')->first();
    }
    
}
