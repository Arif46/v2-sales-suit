<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\ContactPreference;

class LeadContact extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function lead(){
        return $this->belongsTo('App\Models\Lead', 'lead_id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function contact_way($id){
        $query = ContactPreference::find($id);
        return $query->name;
    }

    public function mobile_country(){
    	return $this->belongsTo('App\Models\Country', 'mobile_country_id');
    }

    public function alt_mobile_country(){
    	return $this->belongsTo('App\Models\Country', 'alt_mobile_country_id');
    }

    public function emr_mobile_country(){
    	return $this->belongsTo('App\Models\Country', 'emr_mobile_country_id');
    }

}
