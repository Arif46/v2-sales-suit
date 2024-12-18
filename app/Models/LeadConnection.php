<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadConnection extends Model
{
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function connected_lead(){
        return $this->belongsTo('App\Models\Lead','connected_id','id');
    }
}
