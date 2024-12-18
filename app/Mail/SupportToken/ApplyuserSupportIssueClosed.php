<?php

namespace App\Mail\SupportToken;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ApplyuserSupportIssueClosed extends Mailable{

    use Queueable, SerializesModels;

    public $ticket, $subject, $info=[], $apply_admin=NULL;

    public function __construct(\App\Models\ManageTicket $ticket, array $info=[]){

        $this->info=array_merge($this->info, $info);
        $this->ticket=$ticket;

        $ticket_status=convert_title_case(upper_case_token_status($ticket->status));

        $this->subject="Support Token #{$ticket->ticket_number} - SAMS APPLY - (CLOSE)";

        $this->info['header']="Support Token #{$ticket->ticket_number} has been closed.";

        if(isset($this->info['apply_admin'])){

            $apply_admin_role = \DB::table('model_has_roles')->where([
                'model_type'=>'App\Models\Applyuser',
                'role_id'=>5
            ])->first();

            if($apply_admin_role){
                $this->apply_admin =model('Applyuser')::find($apply_admin_role->model_id);
            }else{
                $this->apply_admin =NULL;
            }

        }
        
    }

    public function build(){

        return $this->view(
            'email.sams_email.support_token.applyuser_support_issue_closed'
        )->subject($this->subject);

    }

}
