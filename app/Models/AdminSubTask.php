<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminSubTask extends Model{

	use SoftDeletes;
	protected $guarded=['id'];

	public function editor(){
		return $this->belongsTo('App\Models\Admin', 'updated_by');
	}
	
}
