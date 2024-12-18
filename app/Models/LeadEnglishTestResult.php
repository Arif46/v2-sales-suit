<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadEnglishTestResult extends Model{

	protected $guarded=['id'];

	public function language_test(){
		return $this->belongsTo('App\Models\LanguageTest', 'child_language_test_id');
	}

}
