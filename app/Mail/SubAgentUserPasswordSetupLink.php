<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;
use Hashids\Hashids;

class SubAgentUserPasswordSetupLink extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $info;

    public function __construct(Agent $agent){

        $this->agent=$agent;

        $hashids=new Hashids('subagent_user_password_setup', 28);
        $valid_period=now()->addDays(7)->timestamp;

        $subagent_user=model('SubagentUser')::where([
            'agent_id'=>$agent->id
        ])->first();

        $subagent=model('SubagentInformation')::find(
            $subagent_user->subagent_id
        );

        $office=model('Office')::with([
            'country'
        ])->find($subagent->office_id);

        $company=model('Company')::find($office->company_id);

        $this->info['subagent']=$subagent;
        $this->info['office']=$office;
        $this->info['company']=$company;
        $this->info['contacts']=json_decode($office->contact_details);

        $this->info['header']="Sub-Agent User Account Confirmation";
        $this->info['token']=$hashids->encode($agent->id, $subagent->id, $valid_period);
        
    }

    public function build(){

        return $this->view(
            'email.companies_email.subagent_user_password_setup_link'
        )->subject('Sub-Agent User Account Confirmation');

    }

}
