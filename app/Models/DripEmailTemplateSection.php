<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DripEmailTemplateSection extends Model{

	protected $guarded=['id'];

	protected $table = 'drip_email_template_sections';

	public function batch_email(){

		return $this->belongsTo(
			'App\Models\DripEmailTemplate', 'template_id'
		);

	}
	
}
