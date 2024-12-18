<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadPassport extends Model{

	protected $guarded=['id'];

	public function creator(){

		return $this->belongsTo('App\Models\Agent', 'create_by');

	}

	public function editor(){

		return $this->belongsTo('App\Models\Agent', 'edit_by');

	}

	public function document(){

		return $this->hasOne(
			'App\Models\LeadDocumentFile', 'module_id'
		)->where('module_type', 5);

	}

	public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

}
