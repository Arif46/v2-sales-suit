<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class LeadDocumentFile extends Model{

    protected $table='lead_document_files', $guarded=['id'], $appends=['document_url'];

    public function lead(){
        return $this->belongsTo('App\Models\Lead', 'lead_id');
    }

    public function documentEdu(){
        return $this->belongsTo('App\Models\LeadEducationalHistory','module_id','id');
    }
    public function documentWorkHistory(){
        return $this->belongsTo('App\Models\LeadWorkHistory','module_id','id');
    }
    public function documentVisaHistory(){
        return $this->belongsTo('App\Models\LeadVisaHistory','module_id','id');
    }
    public function documentVisaRefusal(){
        return $this->belongsTo('App\Models\LeadVisaRefusal','module_id','id');
    }
    public function documentPassport(){
        return $this->belongsTo('App\Models\LeadPassport','module_id','id');
    }
    public function documentPreviousStdy(){
        return $this->belongsTo('App\Models\LeadPreviousStudy','module_id','id');
    }
    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function enrollment(){
        return $this->belongsTo('App\Models\Enrollment', 'enrollment_id');
    }

    public function getDocumentUrlAttribute(){

        if($this->lead()->exists() && $this->file){

            $folder=\Illuminate\Support\Str::slug(
                $this->lead->query_number.'-'.\Illuminate\Support\Str::replace(' ', '-', $this->lead->given_name),
                '-'
            );

            return asset("uploads/{$folder}/all_documents/{$this->file}");

        }

        return NULL;

    }

    public function lead_reference(){

        return $this->belongsTo('App\Models\LeadReference', 'module_id');

    }

    public function lead_english_test(){

        return $this->belongsTo('App\Models\LeadEnglishTest', 'module_id');

    }

    public function added_by_applyuser_data(){
        return $this->belongsTo('App\Models\Applyuser', 'applyuser_added_by');
    }

    public function applyuser_remarks(){

        return $this->hasMany(
            'App\Models\ApplyuserLeadDocsRemark', 'model_id'
        )->where([
            'model'=>'App\Models\LeadDocumentFile'
        ]);

    }
    
}
