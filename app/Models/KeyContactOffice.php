<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeyContactOffice extends Model
{
    public function key_contact_data(){
        return $this->belongsTo('App\Models\KeyContact','key_contact_id','id');
    }

    public function office(){
        return $this->belongsTo('App\Models\Office','office_id','id');
    }
}
