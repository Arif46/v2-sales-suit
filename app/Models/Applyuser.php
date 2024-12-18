<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Applyuser extends Authenticatable{
	use HasRoles, Notifiable;

    protected $guard_name = 'applyuser';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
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
        $this->notify(new ApplyuserResetPassword($token));
    }

	public function market_countries(){
		return $this->hasMany('App\Models\ApplyuserMarketCountry', 'user_id');
	}

    public function officeCountry(){
        return $this->belongsTo('App\Models\Country', 'office_country', 'id');
    }

	public function user_type_name($value)
    {
        $data = array(
            '1' => 'SAMS User',
            '3' => 'Country Office'
        );
        return $data[$value];
    }

    public function company(){
        return $this->belongsTo('App\Models\Company', 'company_id');
    }

    public function aws_media_photo(){
        return $this->belongsTo('App\Models\AwsMedia', 'photo');
    }

    public function fanchise_company(){
        return $this->belongsTo('App\Models\FranchiseCompany', 'company_id');
    }

}
