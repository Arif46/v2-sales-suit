<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketCountry extends Model
{
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function company(){
        return $this->belongsTo('App\Models\Agent','company_id','id');
    }

    public function related_univiersities(){

        return $this->hasMany('App\Models\University', 'country_id', 'country_id');

    }

    public function university_groups(){
        return $this->hasMany('App\Models\UniversityGroup', 'country_id', 'country_id');
    }

}
