<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model{

    use SoftDeletes;

    protected $guarded=['id'];

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company','company_id','id');
    }

    public function contact(){
        return $this->belongsTo('App\Models\Agent','contact_person','id');
    }
    public function subagent_term(){
        return $this->hasOne('App\Models\SubagentTerm','office_id','id')->where('type',1);
    }
    public function source_term(){
        return $this->hasOne('App\Models\SubagentTerm','office_id','id')->where('type',2);
    }

    public function events(){
        return $this->hasMany('App\Models\Event', 'office_id');
    }

    public function related_company(){
        return $this->belongsTo('App\Models\Company','company_id');
    }

    public function office_manager(){
        return $this->hasMany('App\Models\AgentRole','office_id')->where('role_id', 3);
    }

    public function office_staff(){
        return $this->hasMany('App\Models\AgentRole','office_id');
    }

    public function agent_infos(){
        return $this->hasMany('App\Models\AgentInformation', 'office_id');
    }

    public function email_setting(){

        return $this->hasOne('App\Models\OfficeEmailSetting', 'office_id');
        
    }

    public function email_settings(){

        return $this->hasMany('App\Models\OfficeEmailSetting', 'office_id');
        
    }

    public function email_counter(){

        return $this->hasMany('App\Models\MailCounter', 'office_id');
        
    }

    public function agent_roles(){
        return $this->hasMany('App\Models\AgentRole','office_id');
    }

}
