<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CloseAgentSupportToken extends Command{

    protected $signature = 'support-token:close';

    protected $description = 'To close fixed issue support token if not closed.';

    public function __construct(){

        parent::__construct();

    }

    public function handle(){

        $send_email=TRUE;        

        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>date('Y-m-d H:i:s'),
            'created_at'=>date('Y-m-d H:i:s')
        ]);

        $previous_date=Date('Y-m-d', strtotime('-3 days'));

        $admin_crud_ticket_ids=model('AdminCrudOperation')::where([
            'module_type'=>'Ticket',
            'action_type'=>'fixed'
        ])->whereRaw(
            "DATE(created_at) <= '{$previous_date}'"
        )->pluck('module_id');

        $tokens=model('ManageTicket')::where([
            'status'=>'fixed'
        ])->whereIn(
            'id', $admin_crud_ticket_ids
        )->get();

        foreach($tokens as $token){

            \DB::table('admin_crud_operations')->insert([
                'module_type'=>'Ticket',
                'creator_type'=>'cron_job',
                'summary'=>'Fixed support token #'.$token->ticket_number." status changed to close",
                'action_type'=>'close',
                'module_id'=>$token->id,
                'user_id'=>0,
                'created_at'=>date('Y-m-d H:i:s')
            ]);

            if($send_email){

                try{

                    $notification_mail=new \App\Mail\AgentSupportIssueClosed($token);

                    $notify_admin_email=new \App\Mail\AgentSupportIssueClosed($token, ['agent_admin'=>TRUE]);

                    $agent_email=cn($notification_mail, 'ticket.creator_agent.email', NULL);

                    if($agent_email){

                        \Mail::to(
                            $agent_email
                        )->queue($notification_mail); 
                           

                        $agent_information = model('AgentInformation')::where(['agent_id'=>$token->creator_agent_id])->first();

                        $office = $agent_information->office;

                        if($office){ 
                            mail_counter($office);
                        }
 
                    }

                    if(isset($notify_admin_email->agent_admin)){

                        \Mail::to(
                            $notify_admin_email->agent_admin->email
                        )->queue($notify_admin_email);

                        $agent_information = model('AgentInformation')::where(['agent_id'=>$token->creator_agent_id])->first();

                        $office = $agent_information->office;

                        if($office){ 
                            mail_counter($office);
                        } 

                    }

                }catch(\Exception $ex){

                   info($ex->getMessage());

                }

            } //End of if $send_email

            $token->update([
                'status'=>'close',
                'updated_at'=>date('Y-m-d H:i:s')
            ]);
            
        } //End of foreach($tokens as $token)

    }

}
