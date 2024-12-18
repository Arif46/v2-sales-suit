<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;

class AgentPasswordResetLink extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $info;

    public function __construct(Agent $agent){

        $this->agent=$agent;
        $this->info['header']="Agent Password Reset Link";
        $this->info['token']=app('auth.password.broker')->createToken($agent);

        \DB::table('agent_password_resets')->updateOrInsert(
            ['email' => $agent->email], [
                'token' => bcrypt($this->info['token']),
                'created_at'=>now()
            ]
        );

    }

    public function build(){

        return $this->view(
            'email.sams_email.agent_password_reset_link'
        )->subject('Agent Password Reset Link');

    }

}
