<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\UniScholarship;

class Enrollment extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

	public function lead(){
		return $this->belongsTo('App\Models\Lead','lead_id','id');
	}

	public function country(){
		return $this->belongsTo('App\Models\Country','destination_id','id');
	}

	public function university(){
		return $this->belongsTo('App\Models\University','university_id','id');
	}

	public function group(){
		return $this->belongsTo('App\Models\UniversityGroup','group_id','id');
	}
	public function courseGroup(){
		return $this->belongsTo('App\Models\CourseGroup','course_group_id','id');
	}

	public function paymentStatus(){
		return $this->hasOne('App\Models\LeadPaymentInformation','lead_id','id');
	}
	
	public function level(){
		return $this->belongsTo('App\Models\CourseLevel','level_id','id');
	}
	public function enrollment_credential(){
		return $this->hasOne('App\Models\EnrollmentCredential','enrollment_id');
	}

	public function added_by_data(){
		return $this->belongsTo('App\Models\Agent','added_by','id');
	}

	public function updated_by_data(){
		return $this->belongsTo('App\Models\Agent','updated_by','id');
	}

	public function app_status(){
		return $this->belongsTo('App\Models\EnrollmentStatus','application_status','id');
	}

	public function university_decision(){
		return $this->belongsTo('App\Models\EnrollmentStatus','uni_decision','id');
	}

	public function student_decision(){
		return $this->belongsTo('App\Models\EnrollmentStatus','stud_decision','id');
	}

	public function pinned_remarks(){
		return $this->hasMany('App\Models\EnrollmentRemarks','enrollment_id')->where('pin_status','=', 1);
	}

	public function remarks_all(){
		return $this->hasMany('App\Models\EnrollmentRemarks','enrollment_id')->orderBy('pin_status','DESC')->orderBy('created_at','DESC');
	}
	public function applyuser_remarks_all(){
		return $this->hasMany('App\Models\EnrollmentRemarks','apply_application_id')->where('is_partner',0)->orderBy('pin_status','DESC')->orderBy('created_at','DESC');
	}
	public function applyuser_partner_remarks_all(){
		return $this->hasMany('App\Models\EnrollmentRemarks','apply_application_id')->where('is_partner','!=',0)->orderBy('pin_status','DESC')->orderBy('created_at','DESC');
	}
	public function last_remarks(){
		return $this->belongsTo('App\Models\EnrollmentRemarks','id','enrollment_id')->orderBy('id','DESC');
	}
	public function enroll_activity(){
		return $this->hasMany('App\Models\CrudOperation','module_id')->where('module_type','Enrollment')->orderBy('id', 'desc');
	}
	public function applyuser_enroll_activity(){
		return $this->hasMany('App\Models\CrudOperation','module_id')->where('apply_user','!=',NULL)->where('module_type','Application')->orderBy('id', 'desc');
	}
	public function applyuser_both_activity(){
		return $this->hasMany('App\Models\CrudOperation','module_id')->where('module_type','Applyuser')->orderBy('id', 'desc');
	}
	public function enroll_crm(){
		return $this->hasMany('App\Models\Crm','enrollment_id')->orderBy('id', 'desc');
	}
	public function applyuser_crm(){
		return $this->hasMany('App\Models\Crm','apply_application_id')->where('is_partner',0)->orderBy('id', 'desc');
	}
	public function applyuser_partner_crm(){
		return $this->hasMany('App\Models\Crm','apply_application_id')->where('is_partner','!=',0)->orderBy('id', 'desc');
	}
	public function enrollment_task(){
		return $this->hasMany('App\Models\Task','enrollment_id')->whereDate('task_date', '>=', date('Y-m-d'))->take(3);
	}
	public function enrollment_task_pending(){
		return $this->hasMany('App\Models\Task','enrollment_id')->where('task_status',0)->whereDate('task_date', '>=', date('Y-m-d'))->orderBy('date','ASC')->take(1);
	}
	public function enrollment_appointment(){
		return $this->hasMany('App\Models\Appointment','enrollment_id')->whereDate('date', '>=', date('Y-m-d'))->orderBy('date','ASC')->take(3);
	}
	public function enrollment_last_appointment(){
		return $this->belongsTo('App\Models\Appointment','id','enrollment_id')->whereDate('date', '>=', date('Y-m-d'))->orderBy('date','ASC');
	}
	public function enrollment_notify(){
		return $this->hasMany('App\Models\Notify','enrollment_id')->whereDate('date', '>=', date('Y-m-d'))->orderBy('date','ASC')->take(3);
	}
	public function enrollment_last_notify(){
		return $this->hasMany('App\Models\Notify','enrollment_id')->whereDate('date', '>=', date('Y-m-d'))->orderBy('id','DESC')->take(1);
	}
	public function enrollment_calls(){
		return $this->hasMany('App\Models\Call', 'enrollment_id')->whereDate('date', '>=', date('Y-m-d'))->orderBy('date','ASC')->take(3);
	}

	public function conditions(){

		return $this->hasMany(
			'App\Models\EnrollmentCondition',
			'enrollment_id'
		);
		
	}

	public function offer(){
		return $this->hasMany('App\Models\EnrollmentOffer','enrollment_id');
	}
	public function child_enrollment(){
		return $this->hasMany('App\Models\Enrollment','child')->orderBy('start_date','DESC')->where('child','!=',0);
	}
	public function document_tag(){
		return $this->hasMany('App\Models\DocumentTag','enrollment_id');
	}
	public function enroll_condition(){
		return $this->hasMany('App\Models\EnrollmentCondition','enrollment_id');
	}
	public function application_send_date(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->orderBy('id','ASC');
	}
	public function getstatuscount(){
		return $this->hasMany('App\Models\EnrollmentStatusHistories','enrollment_id','id');
	}
	public function application_last_update(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->orderBy('id','ASC');
	}
	public function application_last_update_last(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->orderBy('id','DESC');
	}
	public function studentdecision_last_update(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',2)->orderBy('id','DESC');
	}
	public function unidecision_last_update(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',3)->orderBy('id','DESC');
	}
	public function application_send(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',3)->orderBy('id','DESC');
	}
	public function defer_request_send(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',4)->orderBy('id','DESC');
	}

	public function application_ready(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',2)->orderBy('id','DESC');
	}

	public function decision_received(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',5)->orderBy('id','DESC');
	}

	public function offer_received(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',6)->orderBy('id','DESC');
	}

	public function application_terminated(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',7)->orderBy('id','DESC');
	}

	public function application_status_none(){
		return $this->belongsTo('App\Models\EnrollmentStatusHistories','id','enrollment_id')->where('status_type',1)->where('cur_status',9)->orderBy('id','DESC');
	}

	public function tasks(){
		return $this->hasMany('App\Models\Task', 'enrollment_id');
	}

	public function remarks(){
		return $this->hasMany('App\Models\EnrollmentRemarks', 'enrollment_id');
	}

	public function crm(){
		return $this->hasMany('App\Models\Crm', 'enrollment_id');
	}

	public function appointments(){
		return $this->hasMany('App\Models\Appointment', 'enrollment_id');
	}

	public function remainders(){
		return $this->hasMany('App\Models\Notify', 'enrollment_id');
	}

	public function last_urm(){

		return $this->belongsTo(
			'App\Models\Crm',
			'id',
			'enrollment_id'
		)->where(
			'crm_type', 'urm'
		)->orderBy(
			'id', 'DESC'
		);

	}

	public function student_requirements(){
		return $this->hasMany('App\Models\StudentRequirementMap', 'enrollment_id');
	}

	public function visa_application_info(){
		return $this->hasOne('App\Models\VisaApplicationInfo', 'enrollment_id');
	}

	public function sams_apply_status(){

		return $this->hasOne('App\Models\ApplyApplication', 'enrollment_id');

	}
	public function accountConfirm(){
		return $this->hasOne('App\Models\AccountConfirm', 'enrollment_id');
	}

	public function check_scholarship($enrollment){
		$today = date('Y-m-d', time());
		$university = $enrollment->university_id;
		$level = $enrollment->level_id;
		$scholarships = UniScholarship::where('university_id', $university)->where('course_level_id', $level)->whereDate('deadline','>=', $today)->get();

		return $scholarships;
	}

	public function parent_enroll(){

		return $this->belongsTo('App\Models\Enrollment', 'child');

	}

}
