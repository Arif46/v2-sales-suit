<?php

namespace App\Models;

use App\Notifications\StudentResetPassword;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable{

    use Notifiable;

    protected $guard_name = 'student';

    protected $fillable = [
        'name', 'email', 'password', 'login_record_id', 'api_token', 'lead_id', 'status'
    ];

    protected $hidden = [
        'password', 'remember_token', 'api_token', 'pin_number'
    ];

    public function sendPasswordResetNotification($token){

        $this->notify(new StudentResetPassword($token));

    }

    public function lead(){

        return $this->belongsTo('App\Models\Lead', 'lead_id');

    }

    public function rollApiKey(){

        if($this->api_token) return $this->api_token;

        do{
            $token=\Illuminate\Support\Str::random(123);
            //$this->api_token=hash('sha256', $token);
            $this->api_token=$token;
        }while($this->where('api_token', $this->api_token)->exists());

        $this->save();

        return $token;

    }

}
