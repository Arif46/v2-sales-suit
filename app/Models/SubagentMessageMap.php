<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubagentMessageMap extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

	public function subagent_message(){

		return $this->belongsTo(
			'App\Models\SubagentMessage',
			'subagent_message_id'
		);

	}

}
