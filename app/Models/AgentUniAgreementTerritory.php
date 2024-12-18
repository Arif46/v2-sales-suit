<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentUniAgreementTerritory extends Model{

	protected $guarded=['id'];

	public function agent_uni_agreement(){

		return $this->belongsTo(
			'App\Models\AgentUniAgreement',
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
