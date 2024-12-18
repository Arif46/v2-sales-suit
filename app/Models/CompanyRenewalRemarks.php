<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyRenewalRemarks extends Model
{
    protected $table = 'company_renewal_remarks';
    protected $guarded=['id'];

    public function company(){
        return $this->belongsTo('App\Models\Company','company_id','id');
    }
    
    public function admin(){
        return $this->belongsTo('App\Models\Admin','created_by','id');
    }

   
}