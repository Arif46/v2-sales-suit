<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadOtherInformation extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function budget_currency(){
        return $this->belongsTo('App\Models\Country','currency_country_id','id');
    }

}
