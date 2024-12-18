<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentUniGroupAgreementTerritory extends Model{

	protected $guarded=['id'];

	public function agent_uni_group_agreement(){

		return $this->belongsTo(
			'App\Models\AgentUniGroupAgreement',
			'agent_uni_agreement_id'
		);

	}

	public function country(){

		return $this->belongsTo(
			'App\Models\Country',
			'country_id'
		);

	}

}
