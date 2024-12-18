<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentUniversity extends Model{
    
    protected $guarded=['id'];

    public function university(){

    	return $this->belongsTo('App\Models\University','university_id');

    }

    public function company(){

    	return $this->belongsTo('App\Models\Company','company_id');

    }
    
}
