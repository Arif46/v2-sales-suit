<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrudOperation extends Model{

	protected $guarded=['id'];

    public function login_data(){
        return $this->belongsTo('App\Models\LoginRecords','login_record','id');
    }
    public function added_by(){
        return $this->belongsTo('App\Models\Applyuser','apply_user','id');
    }
    
    public function lead_info(){
        return $this->belongsTo('App\Models\Lead','module_id','id');
    }

}
