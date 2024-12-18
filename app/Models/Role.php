<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends \Spatie\Permission\Models\Role{

    public function get_permissions(){
        return $this->hasMany('App\Models\Permission');
    }

    public function default_permissions(){

    	return $this->hasMany(
    		'App\Models\DefaultPermission',
    		'user_role_id'
    	);
    	
    }

    public function applyuser_type()
    {
        return $this->belongsTo('App\Models\ApplyuserRoleType','id','role_id');
    }

}
