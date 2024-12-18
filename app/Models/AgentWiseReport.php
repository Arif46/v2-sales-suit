<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentWiseReport extends Model{

	protected $guarded=['id'];

	public function details(){

		return $this->hasMany(
			'App\Models\AgentWiseReportDetail',
			'agent_wise_report_id'
		);

	}

	public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }

	public function user_accesses(){

		return $this->hasMany(
			'App\Models\AgentWiseReportAccess',
			'agent_wise_report_id'
		);

	}

}
