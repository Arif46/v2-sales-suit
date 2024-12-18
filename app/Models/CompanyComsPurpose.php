<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyComsPurpose extends Model{

    use SoftDeletes;

	protected $table = 'company_coms_purpose';

    public function status_by_data(){
        return $this->belongsTo('App\Models\Admin','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Admin','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Admin','updated_by','id');
    }

}
