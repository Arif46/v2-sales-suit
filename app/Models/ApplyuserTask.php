<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplyuserTask extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

	public function related_applyusers(){

		return $this->hasMany(
			'App\Models\TaskRelatedApplyuser',
			'applyuser_task_id'
		);

	}

    public function last_remark(){
        return $this->hasOne('App\Models\ApplyuserTaskRemark', 'applyuser_task_id')->orderBy('id','DESC');
    }

    public function responsible_person(){

        return $this->hasMany(
        	'App\Models\TaskRelatedApplyuser', 'applyuser_task_id'
        )->where('type', 2);

    }

    public function added_by_data(){

        return $this->belongsTo('App\Models\Applyuser', 'added_by');

    }

    public function task_related_applyusers(){

        return $this->hasMany(
        	'App\Models\TaskRelatedApplyuser',
        	'applyuser_task_id'
        );

    }

    public function sub_tasks(){

        return $this->hasMany(
        	'App\Models\ApplyuserSubTask',
        	'applyuser_task_id'
        );

    }

    public function assisting(){

        return $this->hasMany(
        	'App\Models\TaskRelatedApplyuser', 'applyuser_task_id'
        )->where('type', 3);

    }
    public function following(){

        return $this->hasMany(
            'App\Models\TaskRelatedApplyuser', 'applyuser_task_id'
        )->where('type', 4);

    }

    public function remark_count(){

        return $this->hasMany(
        	'App\Models\ApplyuserTaskRemark', 'applyuser_task_id'
        )->whereDate('created_at' ,'>=' , now()->subDays(2));

    }
    public function leads(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function enrollments(){

        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }
    public function tasktype(){
        return $this->belongsTo('App\Models\TaskCategory','task_categories_id','id');
    }

}
