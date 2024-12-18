<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentWiseReportAccess extends Model{

	protected $guarded=['id'];

	public function agent_wise_report(){

		return $this->belongsTo(
			'App\Models\AgentWiseReport',
			'agent_wise_report_id'
		);

	}

	public function agent(){

		return $this->belongsTo(
			'App\Models\Agent',
			'agent_id'
		);

	}

}
