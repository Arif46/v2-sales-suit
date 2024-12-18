<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class StudentPasswordResetLink extends Mailable{

    use Queueable, SerializesModels;
    public $lead, $contact, $subject, $info;

    public function __construct(\App\Models\Lead $lead, $args=[]){

        $this->lead=$lead;
        $this->info=$args;

        $contacts=json_decode(cn($lead, 'office.contact_details', []), TRUE);

        if(isset($contacts['phone_code']) && isset($contacts['phone'])){

            $this->contact=$contacts['phone_code'].' '.$contacts['phone'];

        }elseif(isset($contacts['mob_code']) && isset($contacts['mobile'])){

            $this->contact=$contacts['mob_code'].' '.$contacts['mobile'];

        }else $this->contact='Not Specified';

        //$this->subject="{$lead->query_number}_{$lead->given_name} {$lead->family_name}_Registration Confirmation";

        $this->subject="Notification From ".cn($lead, 'company.name', 'Not Specified');

        $this->info['header']="Password Reset Link";

        $this->info['office_contacts']=json_decode(cn($lead, 'office.contact_details', '{}'), TRUE);

        $student=model('Student')::where('lead_id', $lead->id)->first();

        $this->info['token']=app('auth.password.broker')->createToken($student);

        \DB::table('student_password_resets')->updateOrInsert(
            ['email' => $student->email], [
                'token' => bcrypt($this->info['token']),
                'created_at'=>now()
            ]
        );

    }

    public function build(){

        return $this->view(
            //'email.lead_registration'
            'email.student_password_reset_link'
        )->subject($this->subject);

    }

}
