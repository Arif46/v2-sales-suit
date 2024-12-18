<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentUniGroupAgreement extends Model{

	protected $guarded=['id'];

	public function company(){
		return $this->belongsTo('App\Models\Company');
	}

	public function uni_group(){
		return $this->belongsTo('App\Models\UniversityGroup', 'uni_group_id');
	}

	public function uni_list(){
		return $this->hasMany('App\Models\GroupUniversity', 'group_id', 'uni_group_id');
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
			'App\Models\AgentUniGroupAgreementTerritory',
			'agent_uni_group_agreement_id'
		);
		
	}

}
