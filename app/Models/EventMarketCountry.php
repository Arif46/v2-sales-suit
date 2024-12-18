<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventMarketCountry extends Model{

	protected $guarded=['id'];

	public function country(){

        return $this->belongsTo('App\Models\Country','market_country_id','id');

    }
}
