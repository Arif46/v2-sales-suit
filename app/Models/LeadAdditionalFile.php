<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadAdditionalFile extends Model{

	protected $appends=['document_url'];

    public function lead(){
        return $this->belongsTo('App\Models\Lead','lead_id','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function getDocumentUrlAttribute(){

        if($this->lead()->exists() && $this->filename){

            $folder=\Illuminate\Support\Str::slug(
                $this->lead->query_number.'-'.\Illuminate\Support\Str::replace(' ', '-', $this->lead->given_name),
                '-'
            );

            return asset("uploads/{$folder}/additional_doc/{$this->filename}");

        }

        return NULL;

    }

    public function added_by_applyuser_data(){
        return $this->belongsTo('App\Models\Applyuser', 'applyuser_added_by');
    }

    public function applyuser_remarks(){

        return $this->hasMany(
            'App\Models\ApplyuserLeadDocsRemark', 'model_id'
        )->where([
            'model'=>'App\Models\LeadAdditionalFile'
        ]);

    }

}
