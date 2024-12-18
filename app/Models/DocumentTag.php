<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class DocumentTag extends Model
{
    public function document_name(){
        return $this->belongsTo('App\Models\DocumentList','document_id');
    }
}
