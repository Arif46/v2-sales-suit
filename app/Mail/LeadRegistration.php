<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;
use \App\Models\Lead;
use Hashids\Hashids;

class LeadRegistration extends Mailable{

    use Queueable, SerializesModels;
    public $lead, $contact, $subject, $info;

    public function __construct(Lead $lead, $args=[]){

        $this->lead=$lead;
        $this->info=$args;

        $contacts=json_decode(cn($lead, 'office.contact_details', []), TRUE);

        if(isset($contacts['phone_code']) && isset($contacts['phone'])){

            $this->contact=$contacts['phone_code'].' '.$contacts['phone'];

        }elseif(isset($contacts['mob_code']) && isset($contacts['mobile'])){

            $this->contact=$contacts['mob_code'].' '.$contacts['mobile'];

        }else $this->contact='Not Specified';

        //$this->subject="{$lead->query_number}_{$lead->given_name} {$lead->family_name}_Registration Confirmation";

        //$this->subject="Notification From ".cn($lead, 'company.name', 'Not Specified');

        $this->subject='Welcome!';

        if(empty($this->info['header'])){

            $this->info['header']="Registration Confirmation Notification";
            
        }

        $this->info['office_contacts']=json_decode(cn($lead, 'office.contact_details', '{}'), TRUE);

        $lead_email=cn($lead, 'leadContact.email', NULL);

        if(isset($this->info['send_password_reset_link'])){

            $student=model('Student')::where('lead_id', $lead->id)->first();

            if(empty($student) && $lead_email){

                $student=model('Student')::create([
                    'name'=>$lead->given_name.' '.$lead->family_name,
                    'email'=>$lead_email,
                    'password'=>bcrypt('sams_global'),
                    'status'=>0,
                    'lead_id'=>$lead->id
                ]);

            }

            if($student){

                $hashids=new Hashids('lead_registration_info_token', 10);

                $this->info['token']=app('auth.password.broker')->createToken($student);
                $this->info['info_token']=$hashids->encode($lead->id);

                \DB::table('student_password_resets')->updateOrInsert(
                    ['email' => $student->email], [
                        'token' => bcrypt($this->info['token']),
                        'created_at'=>now()
                    ]
                );

            }

        }

        $email_setting=verified_email_setting($lead->office);

        $this->info['from_address']=cn(
            $email_setting, 'sender_email',
            config('mail.from.address', NULL)
        );

        $this->info['from_name']=cn(
            $email_setting, 'sender_name',
            config('mail.from.name', NULL)
        );

    }

    public function build(){

        return $this->view(
            'email.lead_registration'
        )->from(
            $this->info['from_address'],
            $this->info['from_name']
        )->subject($this->subject);

    }

}
