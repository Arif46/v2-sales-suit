<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CronJobsController extends Controller
{
 
    public function applyuser_support_token_closed(){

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

                    $notification_mail=new \App\Mail\SupportToken\ApplyuserSupportIssueClosed($token);

                    $notify_admin_email=new \App\Mail\SupportToken\ApplyuserSupportIssueClosed($token, ['apply_admin'=>TRUE]);

                    $apply_email=cn($notification_mail, 'ticket.creator_applyuser.email', NULL);

                    if($apply_email){

                        \Mail::to(
                            $apply_email
                        )->queue($notification_mail);  
 
                    }

                    if(isset($notify_admin_email->apply_admin) && $token->creator_applyuser_id !=$notify_admin_email->apply_admin->id){

	                    \Mail::to(
	                        $notify_admin_email->apply_admin->email
	                    )->queue($notify_admin_email); 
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

        return res_msg('Applyuser support token cronjob closed successfully.');

    }



    public function agent_support_token_closed(){ 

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

        return res_msg('Agent support token cronjob closed successfully.');
    }


    public function franchise_support_token_closed(){
    	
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

                    $notification_franchise_mail=new \App\Mail\SupportToken\FranchiseSupportIssueClosed($token); 

	                $franchise_email=cn($notification_franchise_mail, 'ticket.creator_franchise.email', NULL);

	                if($franchise_email){

	                    \Mail::to(
	                        $franchise_email
	                    )->queue($notification_franchise_mail); 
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

        return res_msg('Franchise support token cronjob closed successfully.');
    }

    public function company_lead_login_activity() {
        set_time_limit(100);
        
        $companies = \DB::table('companies')->whereNull('deleted_at')->select('id')->get();
        
        $data = [];
        $data1 = [];

        foreach ($companies as $company) { 
            
            $total_lead = \DB::table('leads')->where('company_id',$company->id)
            ->whereDate('created_at', \Carbon\Carbon::today())
            ->count();

            array_push($data, [
                'company_id' => $company->id,
                'total' => $total_lead,
                'created_at'=>now()
            ]);

            $total_login = \DB::table('login_records')->where('company_id',$company->id)
            ->where('auth_type','agents')
            ->whereDate('created_at', \Carbon\Carbon::today())
            ->groupBy('auth_id')
            ->get();

            array_push($data1, [
                'company_id' => $company->id,
                'total' => count($total_login),
                'created_at'=>now()
            ]);

        }

        
        \DB::table('company_lead_records')->insert($data);
        \DB::table('company_login_records')->insert($data1);

        model('CronjobLog')::create([
            'name'=>'Insert lead record.',
            'time'=>now()
        ]);

        model('CronjobLog')::create([
            'name'=>'Insert login record.',
            'time'=>now()
        ]);

        return res_msg('Data inserted successfully.');
    }
}
