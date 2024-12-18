<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginRecords extends Model{

	protected $guarded=['id'];

    public function agent_data(){
        return $this->belongsTo('App\Models\Agent','auth_id','id');
    }

    public function admin_data(){
        return $this->belongsTo('App\Models\Admin','auth_id','id');
    }
    public function applyuser_data(){
        return $this->belongsTo('App\Models\Applyuser','auth_id','id');
    }
    public function company_data(){
        return $this->belongsTo('App\Models\Company','company_id','id');
    }

    public function loginSource(){
        return $this->belongsTo('App\Models\LoginSource','login_source','id');
    }

}
