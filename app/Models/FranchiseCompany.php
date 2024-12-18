<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseCompany extends Model
{
     public function country_name(){
        return $this->belongsTo('App\Models\Country', 'country_id','id');
    }
     
}
