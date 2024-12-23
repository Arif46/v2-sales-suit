<?php
namespace App\Models;

use App\Notifications\AgentResetPassword;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

use Tymon\JWTAuth\Contracts\JWTSubject;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Agent extends Authenticatable implements JWTSubject{

    use HasRoles, Notifiable, SoftDeletes;

    protected $guard_name = 'agent';

    protected $table = 'agents';

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'type',
        'company_id',
        'verified',
        'token',
        'primary',
        'last_logged_timezone',
        'active_status'
    ];

    protected $hidden = [
        'password', 'remember_token','token',
    ];
    
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function sendPasswordResetNotification($token){

        $this->notify(new AgentResetPassword($token));

    }

    public function agent_info(){
        return $this->belongsTo('App\Models\AgentInformation','id','agent_id');
    }
    public function agent_role(){
        return $this->belongsTo('App\Models\AgentRole','id','agent_id');
    }
    public function agent_office() {
        return $this->hasMany('App\Models\AgentRole','agent_id','id')->whereNotNuLL('office_id');
    }

    public function agent_document() {
        return $this->hasMany('App\Models\AgentDocument','agent_id','id');
    }

    public function subuser_parent(){
        return $this->belongsTo('App\Models\SubagentUser','id','agent_id');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company', 'company_id');
    }

    public function subagent_date(){
        return $this->belongsTo('App\Models\SubagentUser','agent_id','id');
    }

    public function level_added_by() {
        return $this->morphMany('App\Models\Level', 'added_by');
    }

    public function level_status_by() {
        return $this->morphMany('App\Models\Level', 'status_by');
    }

    public function level_updated_by() {
        return $this->morphMany('App\Models\Level', 'updated_by');
    }

    /*--------------------------------------*/    

    public function language_test_added_by() {
        return $this->morphMany('App\Models\LanguageTest', 'added_by');
    }

    public function language_test_status_by() {
        return $this->morphMany('App\Models\LanguageTest', 'status_by');
    }

    public function language_test_updated_by() {
        return $this->morphMany('App\Models\LanguageTest', 'updated_by');
    }

    /*--------------------------------------*/
    
    public function course_added_by() {
        return $this->morphMany('App\Models\Course', 'added_by');
    }

    public function course_status_by() {
        return $this->morphMany('App\Models\Course', 'status_by');
    }

    public function course_updated_by() {
        return $this->morphMany('App\Models\Course', 'updated_by');
    }

    /*--------------------------------------*/

    public function course_group_added_by() {
        return $this->morphMany('App\Models\CourseGroup', 'added_by');
    }

    public function course_group_status_by() {
        return $this->morphMany('App\Models\CourseGroup', 'status_by');
    }

    public function course_group_updated_by() {
        return $this->morphMany('App\Models\CourseGroup', 'updated_by');
    }

    /*--------------------------------------*/    

    public function document_added_by() {
        return $this->morphMany('App\Models\Document', 'added_by');
    }

    public function document_status_by() {
        return $this->morphMany('App\Models\Document', 'status_by');
    }

    public function document_updated_by() {
        return $this->morphMany('App\Models\Document', 'updated_by');
    }

    /*--------------------------------------*/    

    public function university_added_by() {
        return $this->morphMany('App\Models\University', 'added_by');
    }

    public function university_status_by() {
        return $this->morphMany('App\Models\University', 'status_by');
    }

    public function university_updated_by() {
        return $this->morphMany('App\Models\University', 'updated_by');
    }

    /*--------------------------------------*/    

    public function university_group_added_by() {
        return $this->morphMany('App\Models\UniversityGroup', 'added_by');
    }

    public function university_group_status_by() {
        return $this->morphMany('App\Models\UniversityGroup', 'status_by');
    }

    public function university_group_updated_by() {
        return $this->morphMany('App\Models\UniversityGroup', 'updated_by');
    }

    public function assigned_leads(){

        return $this->belongsToMany(
            'App\Models\Lead',
            'lead_account_managers',
            'agent_id',
            'lead_id'
        );

    }

    public function sub_agents(){

        return $this->belongsToMany(
            'App\Models\SubagentInformation',
            'subagent_users',
            'agent_id',
            'subagent_id'
        );

    }

    public function quick_remarks(){

        return $this->hasMany('App\Models\AgentQuickRemark', 'agent_id');

    }

    public function last_login()
    {
        return $this->hasOne('App\Models\LoginRecords','auth_id')->orderBy('id','DESC')->limit(1);
    }

    public function rollApiKey(){

        if($this->token) return $this->token;

        do{
            $token=\Illuminate\Support\Str::random(123);
            $this->token=$token;
        }while($this->where('token', $this->token)->exists());

        $this->save();

        return $token;

    }

    public function last_login_datetime()
    {
        return $this->hasOne('App\Models\LoginRecords','auth_id')->where('auth_type', 'agents')->orderBy('id','DESC');
    }

}
