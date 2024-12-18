<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeEmailSetting extends Model{

	protected $guarded=['id'];

	public function office(){
		return $this->belongsTo('App\Models\Office', 'office_id');
	}

	public function mail_counter(){

		return $this->hasMany('App\Models\MailCounter', 'email_setting_id');

	}

}
