<?php

namespace App\Mail\SupportToken;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\ManageTicket;

class AssignmentNotification extends Mailable{

    use Queueable, SerializesModels;

    public $ticket, $subject, $info=[], $admin;

    public function __construct(ManageTicket $ticket, array $info=[]){

        $this->info=array_merge($this->info, $info);
        $this->ticket=$ticket;

         $ticket_status=convert_title_case(upper_case_token_status($ticket->status));

         if($ticket->creator_agent_id !=''){ 
            $creator ='CRM';
         }elseif($ticket->creator_applyuser_id !=''){
            $creator ='APPLY';
         }elseif ($ticket->creator_franchise_id !='') {
            $creator ='FRANCHISE';
         }

        // $subject="Support Token #{$ticket->ticket_number} - SAMS CRM - Assignment.";
        $subject="Support Token #{$ticket->ticket_number} - SAMS {$creator} - ({$ticket_status})";

        $this->subject=$subject;

        $this->info['header']="Support Token #{$ticket->ticket_number}";

        // if(cn($ticket, 'problem_area.area', NULL)){
        //     $this->info['header'].=" - {$ticket->problem_area->area}";
        // }

        // if(cn($ticket, 'child_problem_area.area', NULL)){
        //     $this->info['header'].=" - {$ticket->child_problem_area->area}";
        // }

        $this->info['header'].=" - SAMS {$creator} - ({$ticket_status})";
        $this->admin=$ticket->assigned_user;
        
    }

    public function build(){

        return $this->view(
            'email.sams_email.support_token.assignment_notification'
        )->subject($this->subject);

    }

}
