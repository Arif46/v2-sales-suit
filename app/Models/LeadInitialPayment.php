<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadInitialPayment extends Model
{
    protected $guarded=['id'];

    public function get_currency(){

    	return $this->belongsTo('App\Models\Country','currency');
    }

     public function currency(){
        return $this->belongsTo('App\Models\Country', 'currency', 'id');
    }
}
