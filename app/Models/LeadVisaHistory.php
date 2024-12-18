<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadVisaHistory extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    protected $casts=[
        'lead_id'=>'integer',
        'country_id'=>'integer'
    ];

    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function visaType(){
         return $this->belongsTo('App\Models\VisaType','visa_type','id');
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function document_file(){
        return $this->hasOne('App\Models\LeadDocumentFile', 'module_id')->where('module_type', 3);
    }

    public function updatedBy(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }
    
}
