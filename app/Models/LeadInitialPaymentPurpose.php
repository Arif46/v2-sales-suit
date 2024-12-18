<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadInitialPaymentPurpose extends Model
{
    protected $guarded=['id'];

    public function creator(){
		return $this->belongsTo('App\Models\Admin', 'creator_id');
	}
}
