<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DripEmailTemplate extends Model{

	protected $guarded=['id'];

	protected $table = 'drip_email_templates';

	public function sections(){

		return $this->hasMany(
			'App\Models\DripEmailTemplateSection', 'template_id'
		);

	}

	public function template_stage(){
		return $this->belongsTo(
			'App\Models\DripTemplateStage', 'stage_id', 'id'
		);
	}

}
