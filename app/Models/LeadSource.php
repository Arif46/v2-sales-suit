<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadSource extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function source_data(){
        return $this->belongsTo('App\Models\SubagentInformation','source_id','id');
    }

    public function channel_data(){
        return $this->belongsTo('App\Models\Channel','channel','id');
    }

}
