<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadEnglishTest extends Model{

	protected $guarded=['id'];

	public function language_test(){
		return $this->belongsTo('App\Models\LanguageTest', 'language_test_id');
	}

	public function results(){

		return $this->hasMany('App\Models\LeadEnglishTestResult', 'lead_english_test_id');

	}

}
