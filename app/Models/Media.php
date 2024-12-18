<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model{
    
    protected $guarded=['id'];

    public function attachment_by(){

    	return $this->belongsTo('App\Models\ManageTicket','model_id','id');
    }

}
