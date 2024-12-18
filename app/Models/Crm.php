<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;


class Crm extends Model{

    use SoftDeletes;
    protected $table = 'crm';
    protected $guarded=['id'];

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','created_by','id');
    }
    public function applyuser_added_by_data(){
        return $this->belongsTo('App\Models\Applyuser','created_by','id');
    }
    public function channel(){
        return $this->belongsTo('App\Models\Crm_Channel','channel_id','id');
    }

    public function lead(){

    	return $this->belongsTo('App\Models\Lead','lead_id','id');

    }

    public function enrollment(){

    	return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }

    public function purpose(){

        return $this->belongsTo('App\Models\CrmPurpose', 'crm_purpose_id');

    }

}
