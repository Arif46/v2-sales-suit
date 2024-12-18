<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventMarketCategory extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function event_supervisor(){
        return $this->hasMany('App\Models\Event','event_id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }



    public function leadAdmissionPreference(){
        return $this->belongsTo('App\Models\LeadAdmissionPreference','admission_preference','id');
    }
    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }
    
    public function marketActivity(){
        return $this->belongsTo('App\Models\MarketCategory','market_categories_id','id');
    }
    public function assignAgent(){
        return $this->belongsTo('App\Models\Agent','asigned_to_id','id');
    }
    public function participant(){
        return $this->belongsTo('App\Models\Agent','asigned_to_id','id');
    }

    public function related_participant(){

        return $this->belongsTo('App\Models\EventParticipant','participant_id');

    }

}
