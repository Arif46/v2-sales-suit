<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;

class AgentVarify extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $contact, $subject, $info;

    public function __construct(Agent $agent){

        $this->agent=$agent;


        $contacts=json_decode(cn($agent, 'agent_info.office.contact_details', []), TRUE);

        if(isset($contacts['phone_code']) && isset($contacts['phone'])){

            $this->contact=$contacts['phone_code'].' '.$contacts['phone'];

        }elseif(isset($contacts['mob_code']) && isset($contacts['mobile'])){

            $this->contact=$contacts['mob_code'].' '.$contacts['mobile'];

        }else $this->contact='Not Specified';

        $this->subject=cn($agent, 'company.name', 'Not Specified')."has invited you to join the team.";
        $this->info['header']="Account Verification";
        $this->info['office_contacts']=json_decode(cn($agent, 'agent_info.office.contact_details', '{}'), TRUE);

    }

    public function build(){

        return $this->view(
            'email.agent_varify'
        )->subject($this->subject);

    }

}
