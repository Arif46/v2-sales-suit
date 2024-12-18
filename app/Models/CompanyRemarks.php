<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyRemarks extends Model
{
    use SoftDeletes;
    protected $table = 'company_remarks';

    public function company(){
        return $this->belongsTo('App\Models\Company','company_id','id');
    }
    
    public function admin(){
        return $this->belongsTo('App\Models\Admin','admin_id','id');
    }

   
}
