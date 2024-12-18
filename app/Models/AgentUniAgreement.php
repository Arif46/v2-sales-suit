<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentUniAgreement extends Model{

	protected $guarded=['id'];

	public function company(){
		return $this->belongsTo('App\Models\Company');
	}

	public function university(){
		return $this->belongsTo('App\Models\University');
	}

	public function agreement_copy(){
		return $this->belongsTo('App\Models\Media', 'agreement_copy_id');
	}

	public function creator(){
		return $this->belongsTo('App\Models\Agent', 'creator_id');
	}

	public function editor(){
		return $this->belongsTo('App\Models\Agent', 'editor_id');
	}

	public function territories(){

		return $this->hasMany(
			'App\Models\AgentUniAgreementTerritory',
			'agent_uni_agreement_id'
		);
		
	}

}
