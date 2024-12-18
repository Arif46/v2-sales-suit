<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminTaskRemark extends Model{

	protected $guarded=['id'];

	public function admin_task(){

		return $this->belongsTo('App\Models\AdminTask', 'admin_task_id');

	}

    public function creator(){

        return $this->belongsTo('App\Models\Admin', 'creator_id');

    }

    public function editor(){

        return $this->belongsTo('App\Models\Admin', 'editor_id');

    }

}
