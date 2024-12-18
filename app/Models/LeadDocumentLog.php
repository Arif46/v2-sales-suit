<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadDocumentLog extends Model
{
    public function document(){
        return $this->belongsTo('App\Models\DocumentList','doc_list_id','id');
    }
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    public function agent_info(){
        return $this->belongsTo('App\Models\AgentInformation','added_by','agent_id');
    }
}
