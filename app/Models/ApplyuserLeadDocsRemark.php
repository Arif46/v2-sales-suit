<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyuserLeadDocsRemark extends Model{

	protected $guarded=['id'];

	public function related_document(){		

		if(empty($this->model)){
			$model='App\Models\LeadDocumentFile';
		}else $model=$this->model;

		return $this->belongsTo($model, 'model_id');

	}

	public function creator(){

		return $this->belongsTo(
			'App\Models\Applyuser',
			'creator_id'
		);

	}

	public function editor(){

		return $this->belongsTo(
			'App\Models\Applyuser',
			'editor_id'
		);

	}

}
