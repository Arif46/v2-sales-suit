<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRemark extends Model{

	protected $guarded=['id'];

	public function added_by_data(){

        return $this->belongsTo('App\Models\Agent','added_by');

    }
    
}
