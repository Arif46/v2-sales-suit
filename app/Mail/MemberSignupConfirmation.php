<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;

class MemberSignupConfirmation extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $info=[];

    public function __construct(Agent $agent, $args=[]){

        $this->agent=$agent;
        $this->info=array_merge($this->info, $args);

        $this->info['header']="Please verify your account";
        //$this->info['office_contacts']=json_decode(cn($agent, 'agent_info.office.contact_details', '{}'), TRUE);

    }

    public function build(){

        if(isset($this->info['from'])){

            return $this->from($this->info['from'])->view(
                'email.sams_email.member_signup_confirmation'
            )->subject(
                'Please verify your email and complete your registration'
            );

        }else{

            return $this->view(
                'email.sams_email.member_signup_confirmation'
            )->subject(
                'Please verify your email and complete your registration'
            );

        }

    }

}
