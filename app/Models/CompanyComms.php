<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;


class CompanyComms extends Model{

    use SoftDeletes;
    protected $table = 'company_coms';
    protected $guarded=['id'];

    public function added_by_data(){
        return $this->belongsTo('App\Models\Admin','created_by','id');
    }

    public function channel(){
        return $this->belongsTo('App\Models\Crm_Channel','channel_id','id');
    }

    public function company(){
    	return $this->belongsTo('App\Models\Company','company_id','id');
    }

    public function purpose(){
        return $this->belongsTo('App\Models\CompanyComsPurpose', 'purpose_id');
    }

}
