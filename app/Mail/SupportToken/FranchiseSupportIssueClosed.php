<?php

namespace App\Mail\SupportToken;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class FranchiseSupportIssueClosed extends Mailable{

    use Queueable, SerializesModels;

    public $ticket, $subject, $info=[], $franchise_admin=NULL;

    public function __construct(\App\Models\ManageTicket $ticket, array $info=[]){

        $this->info=array_merge($this->info, $info);
        $this->ticket=$ticket;

         $ticket_status=convert_title_case(upper_case_token_status($ticket->status));

        $this->subject="Support Token #{$ticket->ticket_number} - SAMS FRANCHISE - ({$ticket_status})";

        $this->info['header']="Support Token #{$ticket->ticket_number} has been closed.";

        // if(isset($this->info['apply_admin'])){

        //     $this->apply_admin=model('Applyuser')::where([
        //         'type'=>1,
        //         'status'=>1 
        //     ])->first();

        // }
        
    }

    public function build(){

        return $this->view(
            'email.sams_email.support_token.franchise_support_issue_closed'
        )->subject($this->subject);

    }

}
