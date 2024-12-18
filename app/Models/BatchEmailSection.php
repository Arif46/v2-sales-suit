<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchEmailSection extends Model{

	protected $guarded=['id'];

	public function batch_email(){

		return $this->belongsTo(
			'App\Models\BatchEmail', 'batch_email_id'
		);

	}
	
}
