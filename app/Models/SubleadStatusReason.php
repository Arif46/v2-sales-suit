<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubleadStatusReason extends Model{

	protected $guarded=['id'];

	public function lead(){
		return $this->belongsTo('App\Models\Lead', 'lead_id');
	}

	public function creator(){
		return $this->belongsTo('App\Models\Agent', 'creator_id');
	}

	public function editor(){
		return $this->belongsTo('App\Models\Agent', 'editor_id');
	}

}
