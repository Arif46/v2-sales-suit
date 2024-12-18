<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AgentSupportIssueFixed extends Mailable{

    use Queueable, SerializesModels;

    public $ticket, $subject, $info=[], $to_email=NULL;

    public function __construct(\App\Models\ManageTicket $ticket, array $info=[]){

        $this->info=array_merge($this->info, $info);
        $this->ticket=$ticket;

         $ticket_status=convert_title_case(upper_case_token_status($ticket->status));

        $this->subject="Support Token #{$ticket->ticket_number} - SAMS CRM - ({$ticket_status})";

        $this->info['header']="Support Token #{$ticket->ticket_number} issue has been fixed.";
        
        $this->to_email=cn($ticket, 'creator_agent.email', NULL);
        
    }

    public function build(){

        return $this->view(
            'email.sams_email.agent_support_issue_fixed'
        )->subject($this->subject);

    }
}
