<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AgentSupportIssueCreation extends Mailable{

    use Queueable, SerializesModels;

    public $ticket, $subject, $info=[], $agent_admin=NULL;

    public function __construct(\App\Models\ManageTicket $ticket, array $info=[]){

        $this->info=array_merge($this->info, $info);
        $this->ticket=$ticket;

        /*

        $subject="Support Token #{$ticket->ticket_number}";

        if(cn($ticket, 'problem_area.area', NULL)){
            $subject.=" - {$ticket->problem_area->area}";
        }

        if(cn($ticket, 'child_problem_area.area', NULL)){
            $subject.=" - {$ticket->child_problem_area->area}";
        }

        $subject.=" Issue";

        */

         $ticket_status=convert_title_case(upper_case_token_status($ticket->status));

        $subject="Support Token #{$ticket->ticket_number} - SAMS CRM - ({$ticket_status})";

        $this->subject=$subject;

        $this->info['header']="Support Token #{$ticket->ticket_number}";

        if(cn($ticket, 'problem_area.area', NULL)){
            $this->info['header'].=" - {$ticket->problem_area->area}";
        }

        if(cn($ticket, 'child_problem_area.area', NULL)){
            $this->info['header'].=" - {$ticket->child_problem_area->area}";
        }

        $this->info['header'].=" Issue";


        if(isset($this->info['agent_admin'])){

            $this->agent_admin=model('Agent')::where([
                'primary'=>1,
                'status'=>1,
                'company_id'=>$ticket->company_id
            ])->first();

        }
        
    }

    public function build(){

        return $this->view(
            'email.sams_email.agent_support_issue_creation'
        )->subject($this->subject);

    }

}
