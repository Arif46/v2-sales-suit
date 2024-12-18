<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentList extends Model
{
    public function document(){
        return $this->belongsTo('App\Models\Document','document_id','id');
    }
    public function uploadDocument(){
        return $this->belongsTo('App\Models\LeadDocument','id','doc_list_id');
    }
}
