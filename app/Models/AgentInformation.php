<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgentInformation extends Model{

    use SoftDeletes;
    protected $table = 'agent_informations';
    protected $guarded=['id'];

    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }
    public function supervisor_info(){
        return $this->belongsTo('App\Models\Agent','supervisor_id','id');
    }
    public function department(){
        return $this->belongsTo('App\Models\Department','department_id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function office(){
        return $this->belongsTo('App\Models\Office','office_id');
    }

    public function contact_country(){
        return $this->belongsTo('App\Models\Country', 'contact_country_id');
    }
    
}
