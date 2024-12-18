<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeyContact extends Model
{
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function offices(){
        return $this->hasMany('App\Models\KeyContactOffice','key_contact_id');
    }
}
