<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventQueryRemark extends Model{
    
    protected $guarded=['id'];

    public function creator(){
    	return $this->belongsTo('App\Models\Agent', 'creator_id');
    }

    public function editor(){
    	return $this->belongsTo('App\Models\Agent', 'editor_id');
    }

}
