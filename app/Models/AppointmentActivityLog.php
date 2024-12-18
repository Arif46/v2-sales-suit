<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentActivityLog extends Model{

	protected $guarded=['id'];

	public function appointment(){
		return $this->belongsTo('App\Models\Appointment', 'appointment_id');
	}

	public function creator(){

		if($this->creator_type=='admin'){
			$model='App\Models\Admin';
		}elseif($this->creator_type=='agent'){
			$model='App\Models\Agent';
		}else{
			$model='App\Models\Agent';
		}

		return $this->belongsTo($model, 'creator_id');

	}

}
