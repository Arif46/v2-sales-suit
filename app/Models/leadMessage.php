<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadMessage extends Model
{
    use SoftDeletes;
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function attachments(){
    	return $this->hasMany('App\Models\MessageAttachment','msg_id');
    }
}
