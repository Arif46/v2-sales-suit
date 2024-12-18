<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadDocumentation extends Model
{
    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function agent_info(){
        return $this->belongsTo('App\Models\AgentInformation','added_by','agent_id');
    }
    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function document(){
        return $this->belongsTo('App\Models\DocumentList','doc_list_id','id');
    }
}
