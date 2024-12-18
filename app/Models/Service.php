<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model{

    public function added_by_data(){

        return $this->belongsTo('App\Models\Agent', 'added_by');

    }

    public function companies(){

		return $this->belongsToMany('App\Models\Company');

    }

}
