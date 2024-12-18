<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyTaskType extends Model{

    use SoftDeletes;

	protected $table = 'company_task_type';

    public function status_by_data(){
        return $this->belongsTo('App\Models\Admin','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Admin','updated_by','id');
    }

}
