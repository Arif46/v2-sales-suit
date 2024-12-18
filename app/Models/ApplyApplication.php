<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyApplication extends Model{

	protected $guarded=['id'];

	public function enrollment(){
		return $this->belongsTo('App\Models\Enrollment', 'enrollment_id');
	}

	public function lead(){
		return $this->belongsTo('App\Models\Lead', 'lead_id');
	}
	
	public function supervisor_info(){
		return $this->belongsTo('App\Models\Applyuser', 'supervisor_id');
	}
	
	public function sams_approval_by_data(){
		return $this->belongsTo('App\Models\Applyuser', 'sams_approval_by');
	}
	

    public function dpt_data(){
        return $this->belongsTo('App\Models\ApplyApplicationStep', 'dpt', 'id');
    }

    public function app_data(){
        return $this->belongsTo('App\Models\ApplyApplicationStep', 'app', 'id');
    }

    public function uct_data(){
        return $this->belongsTo('App\Models\ApplyApplicationStep', 'uct', 'id');
    }

    public function conversion_data(){
        return $this->belongsTo('App\Models\ApplyApplicationStep', 'conversion', 'id');
    }
	
}
