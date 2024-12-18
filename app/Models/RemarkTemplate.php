<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemarkTemplate extends Model{

	protected $guarded=['id'];

	public function creator(){
		return $this->belongsTo('App\Models\Admin', 'created_by');
	}

}
