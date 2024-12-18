<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\LeadAccountManager;

class Lead extends Model{
    
    use SoftDeletes;

    protected $guarded=['id'];
    
    protected $casts = [
        'nationalities_id' => 'integer',
    ];

    public function leadAdmissionPreference(){
        return $this->belongsTo('App\Models\LeadAdmissionPreference','admission_preference','id');
    }   
    public function leadDestination(){
        return $this->belongsTo('App\Models\LeadAdmissionPreference','id','lead_id');
    }   
    public function leadContact(){
        return $this->belongsTo('App\Models\LeadContact','contact_info','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }
    
    public function leadEducationalHistory(){
        return $this->hasMany('App\Models\LeadEducationalHistory', 'lead_id')->orderBy('end_year','desc');
    }
    public function leadEducationalHistoryPrevious(){
        return $this->hasMany('App\Models\LeadEducationalHistory', 'lead_id')->where('type',1)->orderBy('end_year','desc');
    }
    public function leadEducationalHistoryPreviousAdd(){
        return $this->hasMany('App\Models\LeadEducationalHistory', 'lead_id')->where('type',0)->orderBy('end_year','desc');
    }

    public function leadStudyGap(){
        return $this->hasMany('App\Models\LeadStudyGap','lead_id');
    }

    public function leadWorkHistory(){
        return $this->hasMany('App\Models\LeadWorkHistory','lead_id')->orderBy('status','desc')->orderBy('end_date','desc');
    }

    public function leadPaymentInformation(){
        return $this->belongsTo('App\Models\LeadPaymentInformation','payment_info','id');
    }

    public function leadUploadedFile(){
        return $this->hasMany('App\Models\LeadDocumentation','lead_id');
    }

    public function leadVisaInformation(){
        return $this->belongsTo('App\Models\LeadVisaInformation', 'visa_details');
    }

    public function leadVisaHistory(){
        return $this->hasMany('App\Models\LeadVisaHistory','lead_id')->orderBy('end_date','desc');
    }

    public function leadVisaRefusal(){
        return $this->hasMany('App\Models\LeadVisaRefusal','lead_id');
    }

    public function leadSource(){
        return $this->belongsTo('App\Models\LeadSource', 'source', 'id');
    }

    public function leadPreviousStudies(){
        return $this->hasMany('App\Models\LeadEducationalHistory','lead_id')->where('type',1)->orderBy('end_year','desc');
    }

    public function leadOtherInformation(){
        return $this->belongsTo('App\Models\LeadOtherInformation','others','id');
    }

    public function leadStatus(){
        return $this->belongsTo('App\Models\LeadStatus','lead_status','id');
    }
    public function leadLastRemarks(){
        return $this->belongsTo('App\Models\LeadRemarks','id','lead_id')->orderBy('id','DESC');
    }

    public function leadLastCrm(){
        //return $this->belongsTo('App\Models\Crm','id','lead_id')->whereNull('enrollment_id')->orderBy('id','DESC');
        return $this->belongsTo('App\Models\Crm', 'last_crm_id');
    }

    public function paymentStatus(){
        return $this->hasOne('App\Models\LeadPaymentInformation','lead_id','id');
    }

    public static function lead($id){
        return Lead::with(['leadContact','leadEducationalHistory','leadAdmissionPreference','leadPaymentInformation','leadVisaInformation','leadSource','leadPreviousStudy','leadAdmissionPreference','leadDocumentation','leadOtherInformation','leadDestination','leadLastRemarks'])->find($id);
    }

    public function nationality(){
        return $this->belongsTo('App\Models\Country','nationalities_id','id');
    }
    public function nationalityPresent(){
        return $this->belongsTo('App\Models\Country','nationality_present','id');
    }

    public function timezone(){
        return $this->belongsTo('App\Models\Office','office_id','id');
    }

    public function leadAdmission(){
        return $this->hasMany('App\Models\LeadAdmission','lead_id');
    }
    public function leadLevel(){
        return $this->hasOne('App\Models\LeadAdmission','lead_id','id');
    }

    public function leadAdmissionIntake(){

         return $this->hasOne('App\Models\LeadAdmission','lead_id','id')->select('level_id','start_date')->where('primary_status',1)->orderBY('id','DESC');
    }
    public function leadAdmissionDocument(){
        return $this->belongsTo('App\Models\LeadAdmission','id','lead_id')->where('primary_status',1);
    }

    public function connections(){
        return $this->hasMany('App\Models\LeadConnection','lead_id');
    }

    public function connection(){
        return $this->hasOne('App\Models\LeadConnection','lead_id');
    }

    public function leadAccountManagers(){
        return $this->hasMany('App\Models\LeadAccountManager','lead_id');
    }
    public function leadAccountManagerOne(){
        return $this->hasOne('App\Models\LeadAccountManager','lead_id');
    }

    public function accountManagers_array(){

        return $this->hasMany('App\Models\LeadAccountManager','lead_id');
    }

    public function leadAdditionalFiles(){
        return $this->hasMany('App\Models\LeadAdditionalFile','lead_id');
    }

    public function added_by(){
        return $this->belongsToMany(Agent::class,'leads',
            'id','added_by')->withPivot('isStarted');
    }

    public function enrollments(){
        return $this->hasMany('App\Models\Enrollment', 'lead_id');
    }

    public function converted(){
        return $this->belongsTo('App\Models\CrudOperation','id','module_id')->where('action_type','converted to file number');
    }
    
    public function subagent_info(){
        return $this->belongsTo('App\Models\SubagentInformation','subagent','id');
    }

    public function office(){
        return $this->belongsTo('App\Models\Office', 'office_id');
    }

    public function supervisors(){

        return $this->belongsToMany(
            'App\Models\Agent',
            'lead_account_managers',
            'lead_id',
            'agent_id'
        );

    }

    public function supervisor(){
        return $this->belongsTo('App\Models\Agent', 'supervisor_id');
    }

    public function passports(){
        return $this->hasMany('App\Models\LeadPassport', 'lead_id');
    }

    public function references(){
        return $this->hasMany('App\Models\LeadReference', 'lead_id');
    }

    public function last_english_tests(){
        return $this->hasOne('App\Models\LeadEnglishTest', 'lead_id')->orderBy('id','DESC');
    } 
    public function english_tests(){
        return $this->hasMany('App\Models\LeadEnglishTest', 'lead_id');
    }

    public function english_test_results(){
        return $this->hasMany('App\Models\LeadEnglishTestResult', 'lead_id');
    }

    public function leadCall(){
        return $this->belongsTo('App\Models\Call', 'lead_id');
    }
    
    public function leadTodayCall(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Call', 'lead_id')->where('date','=',$today);
    }
    public function leadUpcommingCall(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Call', 'lead_id')->where('date','>',$today);
    }
    public function leadArcCall(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Call', 'lead_id')->where('date','<',$today);
    }
    
    //appoinments

    public function lead_appointments(){
        return $this->hasMany('App\Models\Appointment','lead_id');
    }

    public function lead_todays_appointments(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Appointment','lead_id')->where('date','=',$today);
    }
    public function lead_upcomming_appointments(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Appointment','lead_id')->where('date','>',$today);
    }
    public function lead_arc_appointments(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Appointment','lead_id')->where('date','<',$today);
    }
    // remainders notify

    public function lead_todays_reminder(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Notify','lead_id')->where('date','=',$today);
    }
    public function lead_upcomming_reminder(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Notify','lead_id')->where('date','>',$today);
    }
    public function lead_arc_reminder(){
        $today=\Carbon\Carbon::today()->toDateString();
        return $this->hasMany('App\Models\Notify','lead_id')->where('date','<',$today);
    }

    public function editor(){
        return $this->belongsTo('App\Models\Agent', 'updated_by');
    }

    public function company(){
        return $this->hasOne('App\Models\Company', 'id', 'company_id');
    }

    public function note_editor(){
        return $this->belongsTo('App\Models\Agent', 'note_editor_id');
    }

    public function mobile_country(){
        return $this->belongsTo('App\Models\Country', 'mobile_country_id');
    }

    public function leadcountries()
    {
        return $this->hasMany('App\Models\LeadAdmission','lead_id')->whereNotNuLL('country_id');
    }

    public function requirement_maps(){

        return $this->hasMany(
            'App\Models\StudentRequirementMap',
            'lead_id'
        );

    }

    public function leadPreviousStudyAbroads(){

        return $this->hasMany('App\Models\LeadPreviousStudy', 'lead_id');

    }

    public function apply_applications(){

        return $this->hasMany(
            'App\Models\ApplyApplication',
            'lead_id'
        );

    }

    public function sublead_status_editor(){

        return $this->belongsTo(
            'App\Models\Agent',
            'sublead_status_editor_id'
        );

    }

    public function student_portal(){

        return $this->hasOne('App\Models\Student', 'lead_id');

    }

    public function lead_need_visa(){

        return $this->hasMany(
            'App\Models\LeadNeedVisa',
            'lead_id'
        );

    } 

}
