<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchEmail extends Model{

	protected $guarded=['id'];

	public function receivers(){

		return $this->hasMany(
			'App\Models\BatchEmailReceiver', 'batch_email_id'
		);

	}

	public function sections(){

		return $this->hasMany(
			'App\Models\BatchEmailSection', 'batch_email_id'
		);

	}

}
