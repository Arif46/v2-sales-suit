<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubagentMessage extends Model{

	//use SoftDeletes;

	protected $guarded=['id'];

	public function office(){

		return $this->belongsTo('App\Models\Office', 'office_id');

	}

	public function maps(){

		return $this->hasMany(
			'App\Models\SubagentMessageMap',
			'subagent_message_id'
		);

	}

	public function creator(){

		return $this->belongsTo('App\Models\Agent', 'create_by');

	}

	public function child_messages(){

		return $this->hasMany(
			'App\Models\SubagentMessage',
			'parent_id'
		);

	}

	public function attachments(){

		return $this->hasMany(
			'App\Models\Media', 'model_id'
		)->where(
			'model', get_class($this)
		);

	}

}
