<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Crm_Channel extends Model
{
    use SoftDeletes;
    protected $table = "crm_channel";

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function companies(){

        return $this->belongsToMany(
            'App\Models\Company',
            'company_crm_channel',
            'crm_channel_id',
            'company_id'
        );

    }

}
