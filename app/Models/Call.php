<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;


class Call extends Model
{
    use SoftDeletes;

    public function lead()
    {
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }
    public function employee()
    {
        return $this->belongsTo('App\Models\Agent','call_to_emp_id','id');
    }   
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','created_by','id');
    }

    public function employee_receiver(){

        return $this->belongsTo('App\Models\Agent','call_to_emp_id','id');
    }

    public function service(){
        return $this->belongsTo('App\Models\Service','purpose','id');
    }


}
