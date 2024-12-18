<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;

// Relation::morphMap([
//     'Admin' => 'App\Models\Admin',
//     'Agent' => 'App\Models\Agent',
// ]);

class University extends Model{

    protected $guarded=['id'], $table='universities';
    use SoftDeletes;

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function group(){
        return $this->belongsTo('App\Models\UniversityGroup','group_id','id');
    }

    public function status_by(){
        return $this->morphTo();
    }

    public function updated_by(){
        return $this->morphTo();
    }

    public function added_by() {
        return $this->morphTo();
    }
    public function added_by_agent() {
         return $this->belongsTo('App\Models\Agent','added_by_id','id');
    }

    public function acc_req_module() {
        return $this->morphMany('App\Models\AccademicRequirement', 'module');
    }

    public function lang_req_module() {
        return $this->morphMany('App\Models\LanguageRequirement', 'module');
    }

    public function exp_req_module() {
        return $this->morphMany('App\Models\ExperienceRequirement', 'module');
    }

    public function entry_requirement(){
        return $this->hasMany('App\Models\EntryRequirement','university_id','id');
    }

    public function courses(){
        return $this->hasMany('App\Models\Course','university_id');
    }

    public function course_level(){
        return $this->hasMany('App\Models\UniCourseLevel','university_id');
    }
    public function applicationUniversity(){
        return $this->hasMany('App\Models\UniCourseLevelApplication','university_id','id');
    }

    public function uni_intakes(){
        return $this->hasMany('App\Models\UniIntake','uni_id');
    }

    public function uni_programs(){
        return $this->hasMany('App\Models\UniProgram','uni_id');
    }

    public function university_scholarships(){
        return $this->hasMany('App\Models\UniScholarship','university_id');
    }

    public function university_valid_scholarships(){
        return $this->hasMany('App\Models\UniScholarship','university_id')->whereDate('deadline', '>=', now()->toDateString());
    }

    public function university_archived_scholarships(){
        return $this->hasMany('App\Models\UniScholarship','university_id')->whereDate('deadline', '<', now()->toDateString());
    }

     public function apply_status(){
        return $this->hasMany('App\Models\AgentUniversity','university_id');
    }
    public function agent_uni_agreements(){

        return $this->hasMany(
            'App\Models\AgentUniAgreement',
            'university_id'
        );

    }

    public function agent_valid_uni_agreements(){
        return $this->hasMany(
            'App\Models\AgentUniAgreement',
            'university_id'
        )->whereDate(
            'expiry_date', '>=', now()->toDateString()
        );
    }

    public function valid_uni_agreement(){
        return $this->belongsTo('App\Models\AgentUniAgreement', 'id','university_id')->whereDate('expiry_date', '>=', now()->toDateString());
    }

    public function latest_uni_agreement(){
        return $this->hasMany(
            'App\Models\AgentUniAgreement','university_id'
        )->orderBy('id', 'desc')->limit(1);
    }

    public function applyuser_uni_course_level(){
        $applyuser=auth_user('applyuser');

        return $this->hasMany('App\Models\UniCourseLevel','university_id')->where('company_id', $applyuser->company_id);
    }


    public function aws_media_logo(){
        return $this->belongsTo('App\Models\AwsMedia', 'logo_id');
    }

    public function market_country(){
        return $this->belongsTo('App\Models\MarketCountry', 'country_id');
    }

    public function uni_type() {
        return $this->belongsTo('App\Models\UniType', 'uni_type_id');
    }

}
