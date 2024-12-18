<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Country extends Model{

    public function status_by_data(){
        return $this->belongsTo('App\Models\Admin','status_by','id');
    }

    public static function country_name($id){
        $row = Country::find($id);
        return $row->name;
    }

    public function related_universities(){
    	return $this->hasMany('App\Models\University', 'country_id');
    }

    public function enrollments(){
        return $this->hasMany('App\Models\Enrollment', 'destination_id');
    }


    public function companies(){

        return $this->belongsToMany(
            'App\Models\Company',
            'nationalities',
            'country_id',
            'company_id'
        );

    }

    public function market_companies(){

        return $this->belongsToMany(
            'App\Models\Company',
            'market_countries',
            'country_id',
            'company_id'
        );

    }

    public function offices(){
        $agent = Auth::guard('agent')->user();
        return $this->hasMany('App\Models\Office', 'country_id')->where('company_id', $agent->company_id)->orderBy('id','desc');
    }


}
