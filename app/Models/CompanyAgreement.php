<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyAgreement extends Model
{
    protected $table = "company_agreements";

    public function added_data(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }
    public function updated_data(){
        return $this->belongsTo('App\Models\Admin','updated_by','id');
    }

}
