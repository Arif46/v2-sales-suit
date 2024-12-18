<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminTask extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

    public function related_admins(){

        return $this->hasMany(
        	'App\Models\AdminTaskRelatedAdmin',
        	'admin_task_id'
        );

    }

    public function task_remarks(){

        return $this->hasMany(
            'App\Models\AdminTaskRemark', 'admin_task_id'
        );

    }

    public function last_remark(){

        return $this->hasOne(
        	'App\Models\AdminTaskRemark', 'admin_task_id'
        )->orderBy('id','DESC');

    }

    public function responsible_person(){

        return $this->hasMany(
        	'App\Models\AdminTaskRelatedAdmin',
        	'admin_task_id'
        )->where('type', 'Responsible Person');

    }

    public function creator(){

    	$model='App\Models\Admin';

    	if($this->creator_type=='Admin'){
    		$model='App\Models\Admin';
    	}

        return $this->belongsTo($model, 'creator_id');

    }

    public function sub_tasks(){

        return $this->hasMany(
        	'App\Models\AdminSubTask',
        	'admin_task_id'
        );

    }

    public function assisting(){

        return $this->hasMany(
        	'App\Models\AdminTaskRelatedAdmin', 'admin_task_id'
        )->where('type', 'Assisting');

    }

    public function following(){

        return $this->hasMany(
            'App\Models\AdminTaskRelatedAdmin', 'admin_task_id'
        )->where('type', 'Following');

    }

    public function remark_count(){

        return $this->hasMany(
        	'App\Models\AdminTaskRemark', 'admin_task_id'
        )->whereDate('created_at' ,'>=' , now()->subDays(2)->toDateString());

    }

    public function task_category(){

        return $this->belongsTo(
        	'App\Models\AdminTaskCategory',
        	'task_category_id'
        );

    }

}
