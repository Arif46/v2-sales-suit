<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubagentInformation extends Model
{
    use SoftDeletes;

    public function office(){
        return $this->belongsTo('App\Models\Office','office_id','id');
    }

    public function subagent_users(){
        return $this->hasMany('App\Models\SubagentUser','subagent_id','id');
    }

    public function agreement(){
        return $this->hasMany('App\Models\SubagentAgreement','id','subagent_id');
    }
    public function agreements(){
        return $this->hasMany('App\Models\SubagentAgreement','subagent_id');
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
    public function unreadMessage(){
        return $this->hasMany('App\Models\LeadMessage','subagent','id')->where('status',0)->where('subagent','!=',NULL)->where('agent_read_status',0);
    }
    public function unreadMessageLast(){
        return $this->belongsTo('App\Models\LeadMessage','id','subagent')->where('status',0)->where('subagent','!=',NULL)->orderBy('id','DESC');
    }
    public function subagent_country(){
        return $this->belongsTo('App\Models\Country','country','id');
    }
    public function subagent_director(){
        return $this->hasOne('App\Models\SubagentDirector','subagent_id','id');
    }
    public function key_contacts(){
        return $this->hasmany('App\Models\SubagentKeyContact','subagent_id')->orderBy('is_primary','DESC');
    }
    public function commissions(){
        return $this->hasmany('App\Models\SubagentCommission','subagent_id');
    }
    public function conditional_commissions(){
        return $this->hasmany('App\Models\SubagentConditionalCommission','subagent_id');
    }
    public function banks(){
        return $this->hasmany('App\Models\SubagentBank','subagent_id');
    }
   
    public function lastagreement(){
        return $this->belongsTo('App\Models\SubagentAgreement','id','subagent_id')->orderBy('id','DESC');
    }

    public function leads(){
        return $this->hasMany('App\Models\Lead', 'subagent');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company','company_id');
    }

    //public function subagent_documents(){
        //return $this->hasMany('App\Models\SubagentDocument','subagent_id','id')->where('subagent_id',$id)->orderBy('id','ASC');
    //}

    public function student_targets(){

        return $this->hasMany(
            'App\Models\SubagentStudentTarget',
            'subagent_information_id'
        );
        
    }

    public function phone_country(){

        return $this->belongsTo('App\Models\Country', 'phone_country_id');

    }

    public function mobile_country(){

        return $this->belongsTo('App\Models\Country', 'mobile_country_id');

    }

    public function branch_offices(){
        return $this->hasMany('App\Models\SubagentBranch','subagent_id','id');
    }

}
