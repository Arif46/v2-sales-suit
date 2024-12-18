<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;

class AgentPasswordResetNotification extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $info;

    public function __construct(Agent $agent){

        $this->agent=$agent;
        $this->info['header']="Agent Password Reset Notification";

    }

    public function build(){

        return $this->view(
            'email.sams_email.agent_password_reset_notification'
        )->subject('Agent Password Reset Notification');

    }

}
