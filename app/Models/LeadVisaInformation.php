<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadVisaInformation extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    protected $casts=[
        'lead_id'=>'integer',
        'country'=>'integer'
    ];

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function visaType(){
         return $this->belongsTo('App\Models\VisaType','visa_type','id');
    }

    public function country_data(){
         return $this->belongsTo('App\Models\Country','country','id');
    }
}
