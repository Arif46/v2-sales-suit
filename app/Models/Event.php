<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model{

    protected $guarded=[];

    use SoftDeletes;

    public function status_by_data(){
        return $this->belongsTo('App\Models\Agent','status_by','id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','added_by','id');
    }

    public function event_supervisor(){
        return $this->hasMany('App\Models\Event','event_id');
    }

    public function updated_by_data(){
        return $this->belongsTo('App\Models\Agent','updated_by','id');
    }

    public function leadAdmissionPreference(){
        return $this->belongsTo('App\Models\LeadAdmissionPreference','admission_preference','id');
    }

    public function leadContact(){
        return $this->belongsTo('App\Models\LeadContact','contact_info','id');
    }

    public function leadDocumentation(){
        return $this->belongsTo('App\Models\LeadDocumentation','documentation','id');
    }

    public function leadEducationalHistory(){
        return $this->hasMany('App\Models\LeadEducationalHistory','lead_id');
    }

    public function leadStudyGap(){
        return $this->hasMany('App\Models\LeadStudyGap','lead_id');
    }

    public function leadWorkHistory(){
        return $this->hasMany('App\Models\LeadWorkHistory','lead_id');
    }

    public function leadPaymentInformation(){
        return $this->belongsTo('App\Models\LeadPaymentInformation','payment_info','id');
    }


    public function LeadUploadedFile(){
        return $this->belongsTo('App\Models\LeadUploadedFile','documentation','id');
    }

    public function leadVisaInformation(){
        return $this->belongsTo('App\Models\LeadVisaInformation','visa_details','id');
    }

    public function leadSource(){
        return $this->belongsTo('App\Models\LeadSource','source','id');
    }

    public function leadPreviousStudies(){
        return $this->hasMany('App\Models\LeadPreviousStudy','lead_id');
    }

    public function leadOtherInformation(){
        return $this->belongsTo('App\Models\LeadOtherInformation','others','id');
    }

    public function leadStatus(){
        return $this->belongsTo('App\Models\LeadStatus','lead_status','id');
    }
    public function paymentStatus(){
        return $this->hasOne('App\Models\LeadPaymentInformation','lead_id','id');
    }

    public static function lead($id){
        return Lead::with(['leadContact','leadEducationalHistory','leadAdmissionPreference','leadPaymentInformation','leadVisaInformation','leadSource','leadPreviousStudy','leadAdmissionPreference','leadDocumentation','leadOtherInformation'])->find($id);
    }

    public function nationality(){
        return $this->belongsTo('App\Models\Country','nationalities_id','id');
    }

    public function connections(){
        return $this->hasMany('App\Models\LeadConnection','lead_id');
    }


    public function supervisors()
    {
        return $this->belongsToMany(Agent::class,'event_supervisors');
    }

    public function agent(){
        return $this->belongsTo('App\Models\Agent','agent_id','id');
    }
    public function delegets()
    {
        return $this->hasMany(EventDayWiseDelegate::class,'event_id');
    }
    public function participents()
    {
        return $this->hasMany(EventParticipant::class, 'event_id');
    }
    public function eventDate(){

        return $this->hasMany(EventTime::class,'event_id')->orderBy('event_start', 'ASC');
    }

    public function eventSupervisor()
    {
        return $this->hasMany('App\Models\EventSupervisor','event_id');
    }
    public function marketCountryById()
    {
        return $this->hasMany('App\Models\EventMarketCountry','event_id');
    }
    public function officeById()
    {
        return $this->belongsTo('App\Models\Office','office_id','id');
    }
    public function eventTypeById()
    {
        return $this->belongsTo('App\Models\EventType','event_types_id','id');
    }

    public function event_times(){

        return $this->hasMany('App\Models\EventTime');

    }

    public function event_start_end_date(){
        return $this->hasOne('App\Models\EventDate', 'event_id');
    }

    public function appointments(){
        return $this->hasMany('App\Models\Appointment', 'event_id');
    }

}
