<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentRole extends Model{

	protected $guarded=['id'];

    public function office(){
        return $this->belongsTo('App\Models\Office','office_id','id');
    }

    public function related_role(){
    	return $this->belongsTo('App\Models\Role','role_id');
    }
    public function agent(){
    	return $this->belongsTo('App\Models\Agent','agent_id');
    }

}
