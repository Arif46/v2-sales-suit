<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;



class LeadDocumentFileLog extends Model{

    protected $table = 'lead_document_file_logs', $guarded=['id'];
    use SoftDeletes;

    
}
