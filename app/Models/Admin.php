<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Notifications\AdminResetPassword;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{

    use Notifiable;

    use HasRoles;

    use SoftDeletes;

    protected $guard_name = 'admin';

    protected $table = 'admins';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','attachment_id', 'api_token'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new AdminResetPassword($token));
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

    public function demo_booking_available_countries(){

        return $this->hasMany(
            'App\Models\DemoBookingAvailableCountry',
            'admin_id'
        );

    }

    public function avatar(){
        return $this->belongsTo('App\Models\AwsMedia', 'attachment_id');
    }
     
}
