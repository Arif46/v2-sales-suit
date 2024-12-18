<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountConfirmRemarks extends Model
{
    protected $table = 'account_confirm_remarks';
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
    public function enrollment(){
        return $this->belongsTo('App\Models\Enrollment','enrollment_id','id');
    }
}
