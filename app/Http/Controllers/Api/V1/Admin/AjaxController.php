<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use App\Helpers\Postmark\PostmarkClient;
use File; 
use Excel;
use DB;
use Config;
class AjaxController extends Controller{

	public function get(Request $req, $name){

    $auth_admin=auth_user('admin_api');
    $carbon=new \Carbon\Carbon;

    if($name=="admin_task_remarks"){

      $remarks=[];

      $admin_task_remarks=model('AdminTaskRemark')::with(
        'creator'
      )->where([
        'admin_task_id'=>$req->admin_task_id
      ])->latest()->get()->toArray();

      foreach($admin_task_remarks as $row){

        $row['edit']=FALSE;
        $row['temp_remarks']=$row['remarks'];

        array_push($remarks, $row);
        
      }

      $data['admin_task_remarks']=$remarks;

      return res_msg('Admin task related remarks.', 200, $data);

    }elseif($name=='fetch_demo_booking_available_dates'){

      $start_of_month=$carbon->createFromFormat(
        'n-Y', "{$req->current_month}-{$req->current_year}"
      )->startOfMonth();

      $end_of_month=$carbon->createFromFormat(
        'n-Y', "{$req->current_month}-{$req->current_year}"
      )->endOfMonth();

      return [
        'msg'=>'Demo booking available date fetched successffully!.',
        'selected_dates'=>model('DemoBookingAvailableDate')::where([
          'country_id'=>$req->country_id,
          //'added_by'=>$auth_admin->id
        ])->whereBetween(
          'available_date', [
            $start_of_month->toDateString(), $end_of_month->toDateString()
          ]
        )->selectRaw("DATE_FORMAT(available_date, '%Y-%m-%d') AS date")->pluck('date')
      ];

    }elseif($name=="marketing_suits_countries"){

      $country_ids=model('Company')::pluck('country_id')->unique();

      return res_msg('Countries list', 200, [
        'countries'=>model('Country')::whereIn(
          'id', $country_ids
        )->select('id AS code', 'name AS label')->orderBy('name')->get()
      ]);

    }elseif($name=="count_member_users"){

      if($req->country){

        $company_ids=model('Company')::where([
          'country_id'=>$req->country,
          'status'=>1
        ])->whereIn('apply_preference_status',[1,3])->pluck('id');

      }else{

        $company_ids=model('Company')::where([
          'status'=>1
        ])->whereIn('apply_preference_status',[1,3])->pluck('id');

      }

      if($req->company_status){

        $cs=$req->company_status;
        $cs_company_ids=collect([]);

        //Possible statuses all, trial, paid, incomplete

        if($cs=='trial'){

          $cs_company_ids=model('Company')::where([
            'is_trial'=>1
          ])->whereIn('apply_preference_status',[1,3])
          ->whereIn(
            'id', $company_ids
          )->pluck('id');

        }elseif($cs=='paid'){

          $cs_company_ids=model('Company')::where([
            'is_trial'=>0
          ])->whereDate(
            'expired_date', '>=', now()->toDateString()
          )->whereIn('apply_preference_status',[1,3])
          ->whereIn(
            'id', $company_ids
          )->pluck('id');

        }elseif($cs=='incomplete'){

          $cs_company_ids=model('InitialSetupStatus')::where(function($q){
            $q->whereNull('overall_setup_status')->orWhere('overall_setup_status', 0);
          })
          ->whereIn(
            'company_id', $company_ids
          )->pluck('company_id');

        }elseif($cs=='not_renewed'){

          $cs_company_ids=model('Company')::whereDate(
            'expired_date', '<', now()->toDateString()
          )->whereIn('apply_preference_status',[1,3])
          ->whereIn('membership', [2, 3, 6])
          ->whereIn(
            'id', $company_ids
          )->pluck('id');

        }elseif($cs=='expired'){

            $cs_company_ids=model('Company')::whereDate(
              'expired_date', '<', now()->toDateString()
            )->whereIn('apply_preference_status',[1,3])
            ->whereIn('membership', [2, 3, 6])->whereIn(
              'id', $company_ids
            )->pluck('id');
  
        }

        $company_ids=$cs_company_ids;

      }

      $admin=model('Agent')::where([
        'type'=>1,
        'status'=>1,
        'primary'=>1
      ])->whereIn('company_id', $company_ids)->count();

      $user=model('Agent')::where([
        'type'=>1,
        'status'=>1,
        ['primary', '!=', 1]
      ])->whereIn('company_id', $company_ids)->count();

      $all_user=model('Agent')::where([
        'type'=>1,
        'status'=>1
      ])->whereIn('company_id', $company_ids)->count();

      $email_subscribers=model('EmailSubscriber')::where([
        'subscriber_group'=>'admin_batch_email',
        'active'=>1
      ])->count();

      return res_msg('Member\'s user count result', 200, [
        'admin'=>$admin,
        'user'=>$user,
        'all_user'=>$all_user,
        'email_subscribers'=>$email_subscribers,
        'list'=>[]
      ]);

    }elseif($name=="show_member_users"){

        $user_type=$req->user_type;

        if($req->country){

            $company_ids=model('Company')::where([
            'country_id'=>$req->country,
            'status'=>1
            ])->whereIn('apply_preference_status', [1, 3])
            ->pluck('id');

        }else{

            $company_ids=model('Company')::where([
            'status'=>1
            ])->whereIn('apply_preference_status', [1, 3])
            ->pluck('id');

        }

        if($req->company_status){

            $cs=$req->company_status;
            $cs_company_ids=collect([]);

            //Possible statuses all, trial, paid, incomplete

            if($cs=='trial'){

                $cs_company_ids=model('Company')::where([
                    'is_trial'=>1
                ])->whereIn('apply_preference_status', [1, 3])->whereIn(
                    'id', $company_ids
                )->pluck('id');

            }elseif($cs=='paid'){

                $cs_company_ids=model('Company')::where([
                    'is_trial'=>0
                ])->whereDate(
                    'expired_date', '>=', now()->toDateString()
                )->whereIn('apply_preference_status', [1, 3])
                ->whereIn(
                    'id', $company_ids
                )->pluck('id');

            }elseif($cs=='incomplete'){

                $cs_company_ids=model('InitialSetupStatus')::where(function($q){
                    $q->whereNull('overall_setup_status')->orWhere('overall_setup_status', 0);
                })
                ->whereIn(
                    'company_id', $company_ids
                )->pluck('company_id');

            }elseif($cs=='not_renewed'){

                $cs_company_ids=model('Company')::whereDate(
                    'expired_date', '<', now()->toDateString()
                )->whereIn('apply_preference_status', [1, 3])
                ->whereIn('membership', [2, 3, 6])->whereIn(
                    'id', $company_ids
                )->pluck('id');

            }elseif($cs=='expired'){

                $cs_company_ids=model('Company')::whereDate(
                'expired_date', '<', now()->toDateString()
                )->whereIn('apply_preference_status', [1, 3])->whereIn(
                'id', $company_ids
                )->pluck('id');
    
            }

            $company_ids=$cs_company_ids;

        }

      $qb=model('Agent')::where([
        'type'=>1,
        'status'=>1
      ])->whereIn('company_id', $company_ids);

      if($user_type=="members_admin"){

        $list=$qb->where('primary', 1)->select(
          'id', 'name', 'email'
        )->orderBy('name')->get();

      }elseif($user_type=="members_user"){

        $list=$qb->where('primary', '!=', 1)->select(
          'id', 'name', 'email'
        )->orderBy('name')->get();

      }elseif($user_type=="members_all_user"){

        $list=$qb->select(
          'id', 'name', 'email'
        )->orderBy('name')->get();

      }elseif($user_type=="email_subscribers"){

        $list=model('EmailSubscriber')::where([
          'subscriber_group'=>'admin_batch_email',
          'active'=>1
        ])->select(
          'id', 'name', 'email'
        )->orderBy('name')->get();

      }else{

        $list=[];

      }

      return res_msg('Marketing suits mail receivers list', 200, [
        'list'=>$list
      ]);

    }elseif($name=="mail_recevier_list"){

      $batch_email_id=$req->batch_email_id;

      $list=model('BatchEmailReceiver')::where([
        'batch_email_id'=>$batch_email_id
      ])->select(
        'id', 'name', 'email'
      )->get();

      return res_msg('Batch email receivers list', 200, [
        'list'=>$list
      ]);

    }elseif($name=="batch_mail_list"){

      $batch_emails=model('BatchEmail')::where([
        'type'=>'admin'
      ]);

      if($auth_admin->type!=1){

        $batch_emails->where([
          'creator_id'=>$auth_admin->id
        ]);

      }

      return res_msg("Batch email list", 200, [
        'batch_emails'=>$batch_emails->latest()->get()
      ]);

    }elseif($name=="batch_email_sections"){

      $list=model('BatchEmailSection')::where([
          'batch_email_id'=>$req->batch_email_id
      ])->get()->toArray();

      $email_sections=[];

      foreach($list as $row){

        $row['img_url']=media_url($row['img_id']);
        array_push($email_sections, $row);
        
      }

      return res_msg('Batch email sections', 200, [
        'email_sections'=>$email_sections
      ]);

    } elseif($name=="drip_email_sections"){

      $list=model('DripEmailTemplateSection')::where([
          'template_id'=>$req->batch_email_id
      ])->get()->toArray();

      $email_sections=[];

      foreach($list as $row){

        $row['img_url']=media_url($row['img_id']);
        array_push($email_sections, $row);
        
      }

      return res_msg('Batch email sections', 200, [
        'email_sections'=>$email_sections
      ]);

    } 
    elseif($name=="drip_template_list"){

      $query = model('DripEmailTemplate')::with('template_stage')->whereNotNull('stage_id')->where('type', 'pre-defined');

      if(!empty($req->stage_id)) $query->where('stage_id', $req->stage_id);
      
      $list = $query->orderBy('id', 'DESC')->get();

      return res_msg("Batch email list", 200, [
          'batch_emails' => $list,
          'template_stages'=>\DB::table("drip_template_stages")->where('status',1)->get()
      ]);

    }elseif($name=="drip_template_sections"){

      $list=model('DripEmailTemplateSection')::with('template')->where([
          'template_id'=>$req->batch_email_id
      ])->get()->toArray();

      $email_sections=[];

      foreach($list as $row){

        $row['img_url']=aws_media_url($row['img_id']);
        array_push($email_sections, $row);
        
      }

      return res_msg('Batch email sections', 200, [
        'email_sections'=>$email_sections
      ]);

    } elseif($name=="admin_batch_mail_sample"){

      $batch_email=model('BatchEmail')::find($req->batch_email_id);

      if(empty($batch_email)){
        return res_msg('Found no email sample', 403);
      }

      $mail=new \App\Mail\Admin\AdminBatchEmail($batch_email);

      return res_msg('Batch email sample', 200, [
        'mail_sample_body'=>$mail->render()
      ]);

    }elseif($name == 'profile_init_data'){
       $id = $req->id;
      // $id = 1;
      $company_details= model('Company')::with(
        'company_leads_statistics',
        'company_country',
        'apply_agreement',
        'supervisor',
        'supervisor.admin_data',
        'assistances',
        'assistances.admin_data',
        'package'
      )->where('id', $id)->first();

      $package = model('CompanyPackage')::where('company_id', $company_details->id)->first();

      $total_sent_mail = model('MailCounter')::whereMonth('created_at', $package->billing_month)
                        ->whereYear('created_at', $package->billing_year)
                        ->where('company_id', $company_details->id)
                        ->sum('email_sent');

      
      $logo_url = company_logo($company_details);
      
      // $logo_url = media_url($company_details->logo->id);

      $users_storage = model('AwsMedia')::where('company_id', $id)->sum('size');
      // info($users_storage);

      // $director= model('Agent')::where('company_id',$id)->where('primary',$id)->first();

      // $director_contacts = model('AgentInformation')::with('contact_country')->where(
      //     'agent_id', $director->id
      // )->first();

      // $agents= model('Agent')::where('company_id', $id)->pluck('id')->toArray();
      // $added_uni = model('University')::with('country')->where('added_by_type','Agent')->whereIn('added_by_id',$agents)->get();
      
      $last_invoice=model('SamsInvoice')::with('package')->where('company_id', $id)->OrderBy(
          'id', 'DESC'
      )->first();

      $now = \Carbon\Carbon::now();
      // echo $now->year;
      // echo $now->month;
      $user_limit = model('CompanyPackage')::where('company_id', $company_details->id)
      ->where('billing_month', $now->month)
      ->where('billing_year', $now->year)
      ->select('id', 'num_of_user', 'num_of_email')
      ->orderBy('id','desc')
      ->first();

      $total_user = model('Agent')::where('company_id', $company_details->id)->where('type',1)->where('status',1)->count();
      $active_user = model('Agent')::where('company_id', $company_details->id)->where('status',1)->count();
      $inactive_user = model('Agent')::where('company_id', $company_details->id)->where('status',0)->count();

      $old_date = \Carbon\Carbon::parse($company_details->expired_date);
      $now = \Carbon\Carbon::now();
      $expired_package = $now->gt($old_date);

      $company_current_pkg='Loading...';

      if(now()->lt(now()->parse($company_details->expired_date))){

        if($company_details->membership > 1){
          $company_current_pkg=cn($company_details, 'package.name');
        }elseif($company_details->is_trial==1){
          $company_current_pkg='Trial';
        }

      }else $company_current_pkg='Expired';
      

      return res_msg('Member profile init data', 200, [
        'auth_admin'=> $auth_admin,
        'company_details' => $company_details,
        // 'director_contacts' => $director_contacts,
        // 'director' => $director,
        'last_invoice' => $last_invoice,
        // 'added_uni' => $added_uni,
        'users_storage' => $users_storage > 0 ? round($users_storage / 1000000000) : 0,
        'logo_url' => $logo_url,
        'user_limit' => $user_limit,
        'total_user' => $total_user,
        'inactive_user' => $inactive_user,
        'active_user' => $active_user,
        'expired_package' => $expired_package,
        'total_sent_mail' => $total_sent_mail,
        'company_current_pkg'=>$company_current_pkg
      ]);

    }elseif($name == 'fetch_remarks_data'){
      // $company=model('Company')::find($company_id);
        if ($auth_admin->type ==2) {
            $adminIds = model('Admin')::where('type',2)->pluck('id');

            $company_remarks = model('CompanyRemarks')::with('admin')->where('company_id', $req->company_id)->whereIn('admin_id',$adminIds)->orderBy('pin_status', 'DESC')->orderBy('id', 'desc')->get();
        }else{
            $company_remarks = model('CompanyRemarks')::with('admin')->where('company_id', $req->company_id)->orderBy('pin_status', 'DESC')->orderBy('id', 'desc')->get();
        }

        return res_msg('Fetch remarks data', 200, [
          'remarks'=> $company_remarks,
        ]);
    }elseif($name == 'fetch_comms_data'){
      if (auth_user('admin')->type ==2) {
          $adminIds = model('Admin')::where('type',2)->pluck('id');
          $company_comms = model('CompanyComms')::with('added_by_data','channel', 'purpose', 'company')->where('company_id', $req->company_id)->whereIn('created_by',$adminIds)->orderBy('id', 'desc')->get();
      }else{
          $company_comms = model('CompanyComms')::with('added_by_data','channel', 'purpose', 'company')->where('company_id', $req->company_id)->orderBy('id', 'desc')->get();
      }

      return res_msg('Fetch comms data', 200, [
        'comms'=> $company_comms
      ]);
    }elseif($name == 'fetch_countries'){
      // $company=model('Company')::with('market_countries')->where($req->company_id)->first();
      $market_countries=model('MarketCountry')::where('company_id',$req->company_id)
      ->select('id','country_id')
      ->get();

      $countries = model('Country')::select('id','name','iso_3166_2')->orderBy(
        'name'
      )->get();

      return res_msg('Fetch country data', 200, [
        'countries'=> $countries,
        'market_countries'=> $market_countries
      ]);
    }elseif($name == 'fetch_invoice'){
      $invoice = model('SamsInvoice')::with('company.company_country','package','invoice_details')->find($req->invoice_id);
      
      return res_msg('Fetch invoice data', 200, [
        'invoice'=> $invoice,
      ]);

    }elseif($name=="fetch_create_invoice_init_data"){

        $packages = model('Package')::where([
            'status'=>1
        ])->where('id','!=',1)->orderBy('id')->select('id', 'name as label')->get();

        $companies = model('Company')::orderBy(
            'name'
        )->select('id', 'name as label')->get();
        
        return res_msg('Fetch create invoice init data', 200, [
          'packages'=> $packages,
          'companies'=> $companies
        ]);
    }elseif($name == 'fetch_package'){
        $package = model('Package')::find($req->package_id);
        $pricing_periods = model('PricingPeriod')::where('status',1)->orderBy('value','asc')->get();

        return res_msg('Fetch package data', 200, [
          'package'=> $package,
          'pricing_periods'=> $pricing_periods
        ]);
    }elseif($name == 'fetch_comms_init_data'){
      $channels = model('Crm_Channel')::where('status', 1)->orderBy('name', 'asc')->select('id', 'name as label')->get();
      $purposes = model('CompanyComsPurpose')::where('status', 1)->orderBy('name', 'asc')->select('id', 'name as label')->get();
      $company_comms = model('CompanyComms')::find($req->comms_id);

      return res_msg('Fetch company comms data', 200, [
        'channels'=> $channels,
        'purposes'=> $purposes,
        'company_comms'=> $company_comms
      ]);
    }elseif($name == 'fetch_token_details'){
        $ticket = model('ManageTicket')::with('company','ticketTags','problem_area','child_problem_area')->where('id', $req->token_id)->first();
        $users =model('Admin')::where('status',1)->select('id', 'name as label')->orderBy('name','ASC')->get();
        //$products = TicketProduct::where('status',1)->orderBy('name','ASC')->get();
        $priority = model('TicketPriority')::where('status',1)->orderBy('name','ASC')->get();
        $department = model('TicketDepartment')::where('status',1)->orderBy('department','ASC')->get();

        $ticket_tags = model('TkTag')::select('id', 'title as label')->orderBy('title','ASC')->get();
        $tag_count = model('TicketTag')::where('ticket_id', $req->token_id)->count();

        if($req->ticketTags){
            $tags_array = $req->ticketTags->pluck('t_tag_id')->toArray();
        }else{
            $tags_array =[];
        } 

        $comments = model('TicketComment')::with('comment_media', 'comment_by_admin', 'comment_by_franchise')->where('ticket_id',$req->token_id)->orderBy('id', 'DESC')->get(); 

        foreach ($comments as $key => $value) {
          $value['media_url'] = tmp_aws_media($value['comment_media']);
        }

        $total_comment = model('TicketComment')::where('ticket_id',$req->token_id)->count(); 
      
        
        $activity_logs = model('AdminCrudOperation')::with(
          'activity_user',
          'activity_user_agent',
          'activity_user_applyuser',
          'activity_user_franchise'
        )
        ->where('module_type','Ticket')
        ->where('module_id',$req->token_id)
        ->orderBy('id','DESC')
        ->get(); 

        $last_activity =model('AdminCrudOperation')::where('module_type','Ticket')->where('module_id',$req->token_id)->orderBy('id','DESC')->first();

        // $count_attachment = Media::where('model_id',$id)->where('model','App\Models\ManageTicket')->count();

         $count_attachment = model('AwsMedia')::where('model_id',$req->token_id)->where('model','App\Models\ManageTicket')->count();
 

         // Token Duration Summery 

        $create_time=model('AdminCrudOperation')::where('module_type','Ticket')->where('action_type','created')->where('module_id',$req->token_id)->first();


        $open_time = Carbon::parse($create_time->created_at);

         //$start_time_create = new DateTime($create_time->created_at); 


        $assigned_time=model('AdminCrudOperation')::where('module_type','Ticket')->where('action_type','assigned')->where('module_id',$req->token_id)->first();


        if($assigned_time !=NULL){
             //$assign_time_create = new DateTime($assigned_time->created_at);  
            $start_assigned_time = Carbon::parse($assigned_time->created_at);

            if($start_assigned_time){
              $assign_time_duration = $open_time->diff($start_assigned_time); 
            }  
        } 
  
        $start_time=model('AdminCrudOperation')::where('module_type','Ticket')->where('action_type','in_process')->where('module_id',$req->token_id)->first();

        if($start_time !=NULL){
             //$start_time_create = new DateTime($start_time->created_at); 
            $start_working_time = Carbon::parse($start_time->created_at); 

            if($start_working_time && $start_assigned_time ){
                 $start_time_duration = $start_assigned_time->diff($start_working_time);
            } 
        }  

        $fixed_time=model('AdminCrudOperation')::where('module_type','Ticket')->where('action_type','fixed')->where('module_id',$req->token_id)->first();

        if($fixed_time !=NULL){
            //$fixed_time_create = new DateTime($fixed_time->created_at); 
            $start_fixed_time = Carbon::parse($fixed_time->created_at); 

            if($start_fixed_time && $start_working_time){
                $fixed_time_duration = $start_working_time->diff($start_fixed_time);
            }  
        }  

        $reopen_time=model('AdminCrudOperation')::where('module_type','Ticket')->where('action_type','reopen')->where('module_id',$req->token_id)->first();

        $close_time=model('AdminCrudOperation')::where('module_type','Ticket')->where('action_type','close')->where('module_id',$req->token_id)->first();

        if($close_time !=NULL){ 
            //$close_time_create = new DateTime($close_time->created_at);
            $start_close_time = Carbon::parse($close_time->created_at);
            
            if($start_close_time && $start_fixed_time){
              $close_time_duration = $start_fixed_time->diff($start_close_time);
            }  
        }  

        $comment_ids = model('TicketComment')::where('ticket_id',$ticket->id)->whereNotNull('attachment')->pluck('attachment')->toArray();
        $aws_medias = model('AwsMedia')::with(
          'attachment_by.created_by_requester',
          'attachment_by.created_by_admin',
          'attachment_by.creator_agent',
          'attachment_by.creator_applyuser',
          'attachment_by.creator_franchise'
        )->where('model_id', $ticket->id)->whereNotIn('id',$comment_ids)->get();

        foreach ($aws_medias as $key => $value) {
          $value['media_url'] = tmp_aws_media($value);
        }

         // $total_time_calculation = ($assign_time_duration + $start_time_info + $fixed_time_info + $close_time_info);
         //dd($total_time_calculation);

        $token = "token";  

        return res_msg('Token details', 200, [
          'auth_admin' => $auth_admin,
          'auth_admin_permission' => $auth_admin->can('token_active:154'),
          'ticket' => $ticket,
          'comments' => $comments,
          'activity_logs' => $activity_logs,
          'priority' => $priority,
          'department' => $department,
          'last_activity' => $last_activity,
          'count_attachment' => $count_attachment,
          'ticket_tags' => $ticket_tags,
          'tags_array' => $tags_array,
          'total_comment' => $total_comment,
          'tag_count' => $tag_count,
          'users' => $users,
          'create_time' => $create_time,
          'assign_time_duration' => $assign_time_duration,
          'start_time_duration' => $start_time_duration,
          'fixed_time_duration' => $fixed_time_duration,
          'reopen_time' => $reopen_time,
          'close_time_duration' => $close_time_duration,
          'token' => $token,
          'aws_medias' => $aws_medias
        ]); 

    }elseif($name == 'update_profile_init_data'){
      // $company_details= model('Company')::with(
      //   'supervisor',
      //   'company_country',
      //   'package',
      //   'company_calling_code',
      //   // 'company_agreements',
      //   'email_counter',
      //   'company_leads_statistics'
      // )->find($req->company_id);

      $company=model('Company')::with('franchise')->find($req->company_id);

      $admin_list = model('Admin')::where('status', 1)->where('for_account_manager',1)->orderBy('name','ASC')
      ->select('id', 'name as label')
      ->get();

      $director= model('Agent')::where('company_id', $req->company_id)->where('primary', 1)->first();

      $director_contacts = model('AgentInformation')::with('contact_country')->where(
          'agent_id', $director->id
      )->first();

      $lead_sources = \DB::table('lead_source_stats')->where('company_id', $req->company_id)->get();

      $ls_map=[
        'q_form'=>\DB::table('leads')->join(
            'lead_sources', 'lead_sources.lead_id', '=', 'leads.id'
        )->where([
            'leads.company_id'=>$req->company_id,
            'lead_sources.channel'=>19, //channels id 19 -> Q Form
            'leads.deleted_at'=>NULL
        ])->select('leads.id')->distinct()->count(),

        'total_leads'=>\DB::table('leads')->where([
          'company_id'=>$req->company_id, 'deleted_at'=>NULL
        ])->count(),


        'student_portal'=>\DB::table('leads')->join(
          'students', 'students.lead_id', '=', 'leads.id'
        )->where([
            'leads.company_id'=>$req->company_id,
            'leads.deleted_at'=>NULL,
            'students.status'=>1
        ])->select('leads.id')->distinct()->count(),

        'sub_agent'=>\DB::table('subagent_informations')->where(['company_id'=>$req->company_id, 'type' => 1, 'deleted_at' => NULL])->count(),        

        'sub_agent_portal'=>\DB::table('leads')->join(
              'lead_sources', 'lead_sources.lead_id', '=', 'leads.id'
          )->where([
              'leads.company_id'=>$req->company_id,
              'lead_sources.channel'=>3, //channels id 19 -> Sub Agent
              'leads.deleted_at'=>NULL
          ])->select('leads.id')->distinct()->count(),

          'referrals'=>\DB::table('subagent_informations')->where(['company_id'=>$req->company_id, 'type' => 2, 'deleted_at' => NULL])->count()

      ];

      $countries = model('Country')::select('id','name as label', 'calling_code')->get();

      $aaa=model('ApplyAgentAgreement')::where([
        'company_id'=>$req->company_id
      ])->first();

      if(empty($aaa)){
        $aaa_status='N/A';
      }elseif($aaa){

        $parsed_end_date=now()->parse($aaa->end_date);

        if(now()->gt($parsed_end_date)){
          $aaa_status='Expired';
        }else{
          $aaa_status='Active';
        }

      }else{
        $aaa_status='N/A';
      }

      if($company->franchise) $franchise=$company->franchise->name;
      else $franchise=NULL;
      
      $company_current_pkg='Loading...';

      if(now()->lt(now()->parse($company->expired_date))){

        if($company->membership > 1){
          $company_current_pkg=cn($company, 'package.name');
        }elseif($company->is_trial==1){
          $company_current_pkg='Trial';
        }

      }else $company_current_pkg='Expired';

      $can_extend_expire_date=$auth_admin->type==1?TRUE:FALSE;

      return res_msg('Fetch company comms data', 200, [
        'countries'=> $countries,
        'admin_list'=> $admin_list,
        'director_contacts' => $director_contacts,
        'director' => $director,
        'lead_sources' => $lead_sources,
        'ls_map'=>$ls_map,
        'aaa_status'=>$aaa_status,
        'franchise'=>$franchise,
        'company_current_pkg'=>$company_current_pkg,
        'can_extend_expire_date'=>$can_extend_expire_date
      ]);

    }elseif($name == 'agent_lead_statistics'){
      $statistics = model('AgentLeadStatistics')::with('country')->where('company_id', $req->company_id)->get();

      return res_msg('Member profile init data', 200, [
        'statistics' => $statistics
      ]);
    }elseif($name == 'fetch_destination'){
      $company = model('Company')::with('market_countries')->where('id', $req->company_id)->first();

      $mkc = $company->market_countries;
      $data = [];
      $result=[];
      $offices = model('Office')::where('company_id', $req->company_id)->pluck('id')->toArray(); 
      
      foreach($mkc as $row)
      {
          $uni = model('AgentUniversity')::join('universities', 'agent_universities.university_id','=','universities.id')
          ->where('agent_universities.company_id', $req->company_id)->where('universities.country_id',$row->id)->where('uni_type','university')->count();
          $college = model('AgentUniversity')::join('universities', 'agent_universities.university_id','=','universities.id')
          ->where('agent_universities.company_id', $req->company_id)->where('universities.country_id',$row->id)->where('uni_type','college')->count();
          $pathway = model('AgentUniversity')::join('university_groups', 'agent_universities.uni_group_id','=','university_groups.id')
          ->where('agent_universities.company_id', $req->company_id)->where('university_groups.country_id',$row->id)->count();
            
          $total_leads = model('Lead')::join('lead_admissions', 'leads.id','=','lead_admissions.lead_id')->whereIn('office_id', $offices)->where('country_id',$row->id)->count();
          
          if ($uni != 0) {
            array_push($data, [
                'total_university' => $uni,
                'total_leads' => $total_leads,
                'country_id' => $row->id,
                'company_id' => $company->id
            ]);
          }
          $result['uni'][$row->id] = $uni;
          $result['college'][$row->id] = $college;
          $result['pathway'][$row->id] = $pathway;
          // $result['sams'][$row->id] = $sams;
          $result['enr'][$row->id] = $total_leads;  
      }

      return res_msg('Fetch destination', 200, [
        'mkc' => $mkc,
        'result' => $result
      ]);

    }elseif($name == 'fetch_agents'){

      // $agentIds= model('AgentRole')::where('company_id',$req->company_id)
      //           ->where('office_id', $req->office_id)
      //           ->pluck('agent_id')->toArray();

      // $agents = model('Agent')::with('agent_role.related_role','last_login_datetime')
      //         ->whereIn('id',$agentIds)
      //         ->where('type',1)->orderBy('name', 'ASC')->get();

      $company_info = model('Company')::find($req->company_id);

      $now = \Carbon\Carbon::now();

      $user_limit = model('CompanyPackage')::where('company_id', $req->company_id)->where('package_id', $company_info->membership)
      ->where('billing_month', $now->month)
      ->where('billing_year', $now->year)
      ->select('id', 'num_of_user')
      ->first();

      $total_user = model('Agent')::where('company_id', $req->company_id)->where('type',1)->count();
      $active_user = model('Agent')::where('company_id', $req->company_id)->where('type',1)->where('status',1)->count();
      $inactive_user = model('Agent')::where('company_id', $req->company_id)->where('type',1)->where('status',0)->count();

      if($req->filter_type == 'active'){
        $agents = model('Agent')::with('agent_role.related_role','agent_office.office','last_login_datetime')
        ->where('company_id',$req->company_id)
        ->where('type',1)->where('status', 1)->orderBy('name', 'ASC')->get();
      }

      if($req->filter_type == 'inactive'){
        $agents = model('Agent')::with('agent_role.related_role','agent_office.office','last_login_datetime')
        ->where('company_id',$req->company_id)
        ->where('type',1)->where('status', 0)->orderBy('name', 'ASC')->get();
      }

      if($req->filter_type == 'all'){
        $agents = model('Agent')::with('agent_role.related_role','agent_office.office','last_login_datetime')
        ->where('company_id',$req->company_id)
        ->where('type',1)->orderBy('name', 'ASC')->get();
      }

      return res_msg('Fetch agents', 200, [
        'agents' => $agents,
        'user_limit' => $user_limit,
        'total_user' => $total_user,
        'inactive_user' => $inactive_user,
        'active_user' => $active_user,
      ]);

    }elseif($name == 'fetch_offices'){
      $offices= model('Office')::with('country','email_counter')->where('company_id', $req->company_id)->orderBy('name','ASC')->get();
      return res_msg('Fetch offices', 200, [
        'offices' => $offices
      ]);
    }elseif($name == 'fetch_invoices'){
      $complete_token_count = model('ManageTicket')::where('company_id', $req->company_id)->where('status','!=','open')->where('status','!=','assigned')->where('status','!=','in_process')->count();
      $paid_invoices = model('SamsInvoice')::with('package','invoice_details')
                    ->where('company_id',$req->company_id)
                    ->where('payment_status','Paid')
                    // ->where('invoice_type','Package')
                    ->OrderBy(
                        'id', 'DESC'
                    )->get();

      $due_invoices = model('SamsInvoice')::with('package')
                    ->where('company_id',$req->company_id)
                    ->where('payment_status','Due')
                    // ->where('invoice_type','Package')
                    ->OrderBy(
                        'id', 'DESC'
                    )->get();

      return res_msg('Fetch invoices', 200, [
        'paid_invoices' => $paid_invoices,
        'due_invoices' => $due_invoices,
        'complete_token_count' => $complete_token_count
      ]);

    }elseif($name == 'fetch_token'){
      $open_token = model('ManageTicket')::where('company_id', $req->company_id)->where('status','!=','close')->where('status','!=','fixed')->orderBy('id','DESC')->get();
      $complete_token = model('ManageTicket')::where('company_id', $req->company_id)->where('status','!=','open')->where('status','!=','assigned')->where('status','!=','in_process')->orderBy('id','DESC')->take(5)->get();
    
      return res_msg('Fetch token', 200, [
        'open_token' => $open_token,
        'complete_token' => $complete_token
      ]);

    }elseif($name == 'fetch_institutes'){
      $agents= model('Agent')::where('company_id', $req->company_id)->pluck('id')->toArray();
      $added_uni = model('University')::with('country')->where('added_by_type','Agent')->whereIn('added_by_id',$agents)->orderBy('name','ASC')->get();
      return res_msg('Fetch institutes', 200, [
        'added_uni' => $added_uni
      ]);
    }elseif($name == 'fetch_company_offices'){
      $offices = model('Office')::where('company_id', $req->company_id)->orderBy('name', 'ASC')->get();

      foreach ($offices as $office) {

        $agentIds = model('AgentInformation')::where('office_id', $office->id)->pluck('agent_id');
        // $agentIds = model('AgentRole')::where('office_id', $office->id)->pluck('agent_id');
        $office->related_agents = model('Agent')::whereIn('id', $agentIds)->where('type',1)->where('status', 1)->count();

        // $office->show_agents=false;

      }

      return res_msg('Fetch company offices', 200, [
        'offices' => $offices
      ]);

    }elseif($name=='get_company_info'){

      $company=model('Company')::find($req->company_id);

      if($company){

        return res_msg('Company related information', 200, [
          'company'=>$company
        ]);

      }else{

        return res_msg('Company information not found.', 403);

      }

    }elseif($name == 'change_company_white_labling'){

      $company = model('Company')::where('id', $req->company_id)->first();

      model('Company')::where('id', $req->company_id)->update([
        'has_white_labelling' => $req->labling_status
      ]);

      return res_msg('Status Updated Successfully', 200, [
        'company' => $company
      ]);

    }elseif($name == 'company_initial_setup_statuses'){

      $company = model('Company')::with(['white_labling'])->where('id', $req->company_id)->first();

      $setup_statuses=model('InitialSetupStatus')::whereHas('company', function($q) use($req){
        $q->where('id', $req->company_id)->where('apply_preference_status','!=',2);
      })->first();

      return res_msg('Initial Setup Statuses', 200, [
        'setup_statuses' => $setup_statuses,
        'company' => $company
      ]);

    }elseif($name == 'change_company_approval_status'){
      $company = model('Company')::where('id', $req->company_id)->first();

      model('Company')::where('id', $req->company_id)->update([
        'approval_status' => $req->approval_status
      ]);

      return res_msg('Status Updated Successfully', 200, [
        'company' => $company
      ]);
    }elseif($name=="sales_admin_batch_mail_list"){

      $batch_emails=model('BatchEmail')::where([
        'type'=>'sales_admin_campaigns'
      ]);

      if($auth_admin->type!=1){

        $batch_emails->where([
          'creator_id'=>$auth_admin->id
        ]);

      }

      return res_msg("Batch email list", 200, [
        'batch_emails'=>$batch_emails->latest()->get()
      ]);

    }elseif($name=="sales_admin_batch_email_sections"){

      $batch_email=model('BatchEmail')::find($req->batch_email_id);

      $list=model('BatchEmailSection')::where([
          'batch_email_id'=>$req->batch_email_id
      ])->get()->toArray();

      $email_sections=[];

      foreach($list as $row){

        $row['img_url']=media_url($row['img_id']);
        array_push($email_sections, $row);
        
      }

      return res_msg('Batch email sections', 200, [
        'email_sections'=>$email_sections,
        'batch_email'=> $batch_email
      ]);

    }elseif($name == "fetch_roles"){
      $roles = model('Role')::select('id','name as label')->take(4)->get();

      $company_role_ids = model('CompanyRole')::where('company_id', $req->company_id)->pluck('role_id');
      $company_roles = model('Role')::whereIn('id',$company_role_ids)->select('id','name as label')->get();

      return res_msg('Roles list', 200, [
        'roles'=>$roles,
        'company_roles'=>$company_roles
      ]);

    }elseif($name=="fetch_permissions"){
      $permissions = model('Permission')::with(['child_crm','child_crm_important','child_crm_permissions','child_crm_features'])->where(
          'guard_name', 'agent'
        )->where(
          'status',1
        )->where(
          'is_crm',1
        )->where('parent_id', 0)->get(); 
      if(empty($req->role_id)){

      }else{
        $role = model('Role')::find($req->role_id);
        $data['assigned_permission'] = \DB::table('role_has_permissions')->where('role_id',$req->role_id)->pluck('permission_id')->toArray();
      }

      return res_msg('Pemissions list', 200, [ 
        'permissions'=>$permissions
      ]);
    }elseif($name=="get_company_role_list"){
      $roles=model('Role')::where(
        'guard_name','agent'
      )->where('company_id',0)
      ->OrWhere(
        'company_id',$req->company_id
      )->orderBy(
        'company_id','ASC'
      )->orderBy('id','DESC')->get();
      
      $company_roles = model('CompanyRole')::where('company_id',$req->company_id)->pluck('role_id')->toArray();

      return res_msg('Pemissions list', 200, [ 
        'roles'=>$roles,
        'company_roles'=>$company_roles
      ]);
    
    }elseif($name=="edit_permissions"){
      $role = model('Role')::find($req->role);
      $assigned_permission = \DB::table('role_has_permissions')->where('role_id',$req->role)->pluck('permission_id')->toArray();

      return res_msg('Pemissions list', 200, [ 
        'role'=>$role,
        'assigned_permission'=>$assigned_permission
      ]);
    }elseif($name == "get_all_admin_user") {
      $datas = model('Admin')::get();
       return res_msg('All Admin Data', 200, [
        'data' => $datas
      ]);
    }

		return response(['msg'=>'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_admin=auth_user('admin_api');
		$carbon=new \Carbon\Carbon;

		if($name=="add_edit_admin_appointment"){

      //info($req->all());         
      //return response(['msg'=>'Success.'], 403);

      $validator=\Validator::make($req->all(), [
      	'service'=>'required',
        'user'=>'required',
        'date'=>'required',
        'hour'=>'required',
        'minute'=>'required',
        'am_pm'=>'required',
        'length'=>'required',
        //'type'=>'required',
        'resource'=>'required',
        'clients'=>'nullable|array',
        'clients.*.name'=>'required',
        'clients.*.email'=>'required',
        'clients.*.country_id'=>'required'
      ], [
          'resource.required'=>'Meeting URL field is required.',
          'clients.*.name.required'=>'Insert all client name.',
          'clients.*.email.required'=>'Insert all client email address.',
          'clients.*.email.country_id'=>'Insert all client country.',
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      if($auth_admin->last_logged_timezone){
        $timezone=$auth_admin->last_logged_timezone;
      }else $timezone='UTC';

      $start_time=$req->hour.':'.$req->minute.' '.$req->am_pm;

      $start_datetime=$carbon->parse(
          $req->date.' '.$start_time, $timezone
      )->setTimezone('UTC');

      $end_datetime=clone $start_datetime;

      $end_datetime->addMinutes(
          $req->length
      );

      $date=$carbon->parse($req->date)->toDateString();

      $user_type=get_class($auth_admin);

      $appointment_check=model('Appointment')::where([
          'assigned_user_type'=>$user_type,
          'assigned_to'=>$req->user
      ])->whereBetween('start_datetime', [
          $start_datetime->toDateTimeString(),
          $end_datetime->toDateTimeString()
      ]);

      if($req->id){
          $appointment_check->where('id', '!=', $req->id);
      }

      if($appointment_check->exists()){

          return response(['msg'=>'This date time slot already allocated for another appointment.'], 403);

      }

      \DB::beginTransaction();

      if($req->id){

          $appointment=model('Appointment')::find($req->id);

          $msg=['msg'=>'Appointment information updated successfully!.'];

      }else{

          $appointment=new \App\Models\Appointment;

          $msg=['msg'=>'Appointment created successfully!.'];

      }

      $appointment->fill([
          'module_type'=>'Regular',
          'service_id'=>$req->service,
          'office_id'=>NULL,
          'event_id'=>NULL,
          'company_id'=>NULL,
          'creator_type'=>$user_type,
          'added_by'=>$auth_admin->id,
          //'preference'=>$req->preference,
          'summary'=>$req->summary,
          'date'=>$date,
          'start_time'=>$start_time,
          'length'=>$req->length,
          'end_time'=>$end_datetime->format('g:i A'),
          //'type'=>$req->type,
          'resource'=>$req->resource,
          'start_datetime'=>$start_datetime->toDateTimeString(),
          'end_datetime'=>$end_datetime->toDateTimeString(),
          'auto_email'=>empty($req->auto_email)?0:1,
          'assigned_user_type'=>$user_type,
          'assigned_to'=>$req->user
      ]);

      if(empty($req->id)){

        /*if($auth_admin->last_logged_timezone){
          $timezone=$auth_admin->last_logged_timezone;
        }else $timezone='UTC';*/

      	 $appointment->fill([
      	 	'status'=>'Pending',
          'timezone'=>'UTC' //$timezone
      	 ]);

      }

      $appointment->save();

      if($req->clients){

        $clients=collect($req->clients);

        $client_ids=$clients->pluck('id');

        model('AppointmentClient')::where([
          'appointment_id'=>$appointment->id
        ])->whereNotIn(
          'id', $client_ids
        )->whereNotNull('id')->delete();

        foreach($clients as $client){

          $country=model('Country')::find(
            $client['country_id']
          );

          $client_timezone=countries_timezone(
            cn($country, 'iso_3166_2', 'GB')
          );

          if(empty($client['id'])){

            $new_client=model('AppointmentClient')::create([
              'appointment_id'=>$appointment->id,
              'country_id'=>$client['country_id'],
              'name'=>$client['name'],
              'email_address'=>$client['email'],
              'appointment_status'=>'Pending',
              'timezone'=>$client_timezone,
              'emailed'=>1
            ]);

            try{

              $mail=new \App\Mail\Appointment\AppointmentNotificationToClient($new_client);

              \Mail::to($new_client->email_address)->queue($mail);

              model('AppointmentActivityLog')::create([
                'appointment_id'=>$appointment->id,
                'type'=>'email',
                'description'=>"Appointment email sent to {$new_client->name}.",
                'creator_type'=>'admin',
                'creator_id'=>$auth_admin->id
              ]);
             
            }catch(\Exception $ex){
              info($ex->getMessage());
            }

          }else{

            model('AppointmentClient')::where(
              'id', $client['id']
            )->update([
              'name'=>$client['name'],
              'email_address'=>$client['email'],
              'country_id'=>$client['country_id'],
              'timezone'=>$client_timezone
            ]);

          }

        } //End of foreach

      }

      if(empty($req->id)){

          model('CrudOperation')::create([
              'module_type'=>'Appointment',
              'summary'=>'Regular',
              'action_type'=>'created',
              'module_id'=>$appointment->id,
              'login_record'=>NULL
          ]);

      }

      \DB::commit();

      if(empty($req->id)){

         try{

          $mail=new \App\Mail\Appointment\AppointmentNotificationToAdmin(
            $appointment
          );

          \Mail::to($mail->admin->email)->cc(
            config(
              'mail.from.appointment_address',
              'appointment@samsglobal.co.uk'
            )
          )->queue($mail);
         
         }catch(\Exception $ex){
           info($ex->getMessage());
         }

      }

      model('AppointmentActivityLog')::create([
        'appointment_id'=>$appointment->id,
        'type'=>'email',
        'description'=>"Appointment email sent to {$mail->admin->name}.",
        'creator_type'=>'admin',
        'creator_id'=>$auth_admin->id
      ]);

      return $msg;

		}elseif($name=="change_admin_appointment_status"){

      $validator=\Validator::make($req->all(), [
          'appointment_status'=>'required',
          'id'=>'required|exists:appointments'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $appointment=model('Appointment')::find($req->id);

      if($req->appointment_status=='Rescheduled'){

          $validator=\Validator::make($req->all(), [
              'user'=>'required',
              'date'=>'required',
              'start_time'=>'required',
              'length'=>'required',
              'resource'=>'required'
          ], [
              'resource.required'=>'Meeting URL field is required.'
          ]);

          if($validator->fails()){
              
              $errors=$validator->errors()->all();
              return response(['msg'=>$errors[0]], 422);

          }

          $start_datetime=$carbon->parse(
              $req->date.''.$req->start_time
          );

          $end_datetime=clone $start_datetime;

          $end_datetime->addMinutes(
              $req->length
          );

          $date=$carbon->parse($request->date)->toDateString();

          $user_type=get_class($auth_admin);

          $appointment_check=model('Appointment')::where([
              'assigned_user_type'=>$user_type,
              'assigned_to'=>$req->user
          ])->whereBetween('start_datetime', [
              $start_datetime->toDateTimeString(),
              $end_datetime->toDateTimeString()
          ]);

          if($req->id){
              $appointment_check->where('id', '!=', $req->id);
          }

          if($appointment_check->exists()){

              return response(['msg'=>'This date time slot already allocated for another appointment.'], 403);

          }

          $appointment->fill([
              'status'=>'Pending',
              'creator_type'=>$user_type,
              'added_by'=>$auth_admin->id,
              'preference'=>$req->preference,
              'date'=>$date,
              'start_time'=>$req->start_time,
              'length'=>$req->length,
              'end_time'=>$end_datetime->format('g:i A'),
              'resource'=>$req->resource,
              'start_datetime'=>$start_datetime->toDateTimeString(),
              'end_datetime'=>$end_datetime->toDateTimeString(),
              'assigned_user_type'=>$user_type,
              'assigned_to'=>$req->user
          ]);

          $appointment->update();

      }else{

          $appointment->status=$req->appointment_status;
          $appointment->update();

      }

      model('AppointmentActivityLog')::create([
        'appointment_id'=>$appointment->id,
        'type'=>'status_changed',
        'description'=>"Appointment status changed to {$req->appointment_status}.",
        'creator_type'=>'admin',
        'creator_id'=>$auth_admin->id
      ]);

      return ['msg'=>'Appointment status updated successfully!.'];

		}elseif($name=="change_admin_client_appointment_status"){

      $validator=\Validator::make($req->all(), [
        'appointment_status'=>'required',
        'id'=>'required|exists:appointment_clients'
      ]);

      if($validator->fails()){
        
        $errors=$validator->errors()->all();
        return response(['msg'=>$errors[0]], 422);

      }

      $client=model('AppointmentClient')::find($req->id);
      $client->appointment_status=$req->appointment_status;
      $client->update();

      model('AppointmentActivityLog')::create([
        'appointment_id'=>$client->appointment_id,
        'type'=>'status_changed',
        'description'=>"Client appointment status changed to {$req->appointment_status}.",
        'creator_type'=>'admin',
        'creator_id'=>$auth_admin->id
      ]);

      return ['msg'=>'Client appointment status updated successfully!.'];

    }elseif($name=="resend_appointment_client_email"){

      $validator=\Validator::make($req->all(), [
        'client_id'=>'required|exists:appointment_clients,id'
      ]);

      if($validator->fails()){
        
        $errors=$validator->errors()->all();
        return response(['msg'=>$errors[0]], 422);

      }

      $client=model('AppointmentClient')::find($req->client_id);
      $client->client_status='Pending';
      $client->increment('emailed');
      $client->save();

      try{

        $mail=new \App\Mail\Appointment\AppointmentNotificationToClient($client);

        \Mail::to($client->email_address)->queue($mail);

        model('AppointmentActivityLog')::create([
          'appointment_id'=>$client->appointment_id,
          'type'=>'email',
          'description'=>"Appointment email sent to {$client->name}.",
          'creator_type'=>'admin',
          'creator_id'=>$auth_admin->id
        ]);
       
      }catch(\Exception $ex){
        info($ex->getMessage());
      }

      return ['msg'=>'Appointment notification resend successfully!.'];

    }elseif($name=="add_edit_admin_task"){

      //info($req->all());
      //return response(['msg'=>'Not working...'], 403);

      $validator=\Validator::make($req->all(), [
          'title' => 'required',
          'start_date'=>'required',
          'start_time'=>'required',
          'deadline' => 'required',
          'time'=>'required',
          //'task_end_time' => 'required',
          'description' => 'required',
          'responsible_person'=>'required',
          'sub_tasks'=>'nullable|array',
          'sub_tasks.*.title'=>'required'
      ], [
          'sub_tasks.*.title.required'=>'Sub task title can not be empty.'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $start_date_time=now()->parse($req->start_date.' '.$req->start_time);
      $task_date=now()->parse($req->deadline.' '.$req->time);

      \DB::beginTransaction();

      try{

          if($req->id){

              $admin_task=model('AdminTask')::find($req->id);
              $admin_task->related_admins()->forceDelete();
              //$admin_task->sub_tasks()->forceDelete();
              $msg=['msg'=>'Task updated successfully!.'];
              $summary = 'task update';
              $action_type = 'Update';

          }else{
              $admin_task=new \App\Models\AdminTask;
              $msg=['msg'=>'Task created successfully!.'];
              $summary = 'task create';
              $action_type = 'Create';
          }

          $admin_task->fill([
              'title'=>$req->title,
              'priority'=>$req->get('important', 0),
              'start_date_time'=>$start_date_time,
              'task_date_time'=>$task_date,
              'task_category_id'=>$req->taskcategory,
              'description'=>$req->description,
              //'task_end'=>$req->task_end_time,
              'task_status'=>1,
              'creator_id'=>$auth_admin->id
          ]);

          $admin_task->save();

          if($req->taskfile instanceof \Illuminate\Http\UploadedFile){

              if($admin_task->task_file){
                  delete_aws_media($admin_task->task_file);
              }

              $aws_media=upload_aws_media($req->taskfile);
              $admin_task->task_file=$aws_media->id;
              $admin_task->update();

          }

          /*To register task creator*/

          \App\Models\AdminTaskRelatedAdmin::create([
              'type'=>'Creator',
              'admin_task_id'=>$admin_task->id,
              'admin_id'=>$auth_admin->id
          ]);

          /*To register responsible persons*/
          $responsible_persons=$req->responsible_person;

          if($responsible_persons){

              foreach($responsible_persons as $admin_id){

                  \App\Models\AdminTaskRelatedAdmin::create([
                      'type'=>'Responsible Person',
                      'admin_task_id'=>$admin_task->id,
                      'admin_id'=>$admin_id
                  ]);

              }

          }

          /*To register assiting persons*/
          $assisting_persons=$req->assisting;

          if($assisting_persons){

              foreach($assisting_persons as $admin_id){

                  \App\Models\AdminTaskRelatedAdmin::create([
                      'type'=>'Assisting',
                      'admin_task_id'=>$admin_task->id,
                      'admin_id'=>$admin_id
                  ]);

              }

          }

          /*To register assiting persons*/
          $following_persons=$req->following;

          if($following_persons){

              foreach($following_persons as $admin_id){

                  \App\Models\AdminTaskRelatedAdmin::create([
                      'type'=>'Following',
                      'admin_task_id'=>$admin_task->id,
                      'admin_id'=>$admin_id
                  ]);

              }

          }

          if($req->sub_tasks){

              $sub_tasks=collect($req->sub_tasks);
              $sub_task_ids=$sub_tasks->pluck('id');

              model('AdminSubTask')::where([
                'admin_task_id'=>$admin_task->id
              ])->whereNotIn(
                'id', $sub_task_ids
              )->forceDelete();

              foreach($sub_tasks as $row){

                if(empty($row['id'])){

                  model('AdminSubTask')::create([
                    'admin_task_id'=>$admin_task->id,
                    'title'=>$row['title'],
                    'weight'=>$row['weight']
                  ]);

                }else{

                  model('AdminSubTask')::where([
                    'id'=>$row['id']
                  ])->update([
                    'title'=>$row['title'],
                    'weight'=>$row['weight']
                  ]);

                }

              }

          }

          /*model('CrudOperation')::create([
              'module_type'=>'Applyuser Tasks',
              'description'=>'Tasks',
              'summary'=>$summary,
              'action_type'=>$action_type,
              'module_id'=>$admin_task->id,
              'company_id'=>$applyuser->company_id,
              'apply_user'=>$applyuser->id
          ]);*/


          //Notification

          $user_task_info = model('AdminTask')::where('id',$admin_task->id)->first();

          $userToNotify = model('Admin')::find($auth_admin->id); 
          if(!empty($userToNotify)){
            \Notification::send($userToNotify, new \App\Notifications\AdminTaskNotification($admin_task,"Create",$auth_admin));  
          } 

          $responsive_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Responsible Person'
                  )->get();



          if(count($responsive_person)>0){

              foreach ($responsive_person as $responsive) { 
                  $userToNotifyResponsible =model('Admin')::where(
                         'id',$responsive->admin_id
                         )->first();  
                 
                  \Notification::send($userToNotifyResponsible, new \App\Notifications\AdminTaskNotification($admin_task,"Create",$auth_admin)); 
              }   
          }


          $assisting_person = model('AdminTaskRelatedAdmin')::where(
            'admin_task_id',$user_task_info->id
          )->where(
            'type','Assisting'
          )->get();

          if(count($assisting_person)>0){

              foreach ($assisting_person as $assisting) { 
                  $userToNotifyAssisting =model('Admin')::where(
                         'id',$assisting->admin_id
                         )->first();  
                  \Notification::send($userToNotifyAssisting, new \App\Notifications\AdminTaskNotification($admin_task,"Create",$auth_admin)); 
                    
              }   
          }

          

          $following_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Following'
                  )->get(); 

          if(count($following_person)>0){

              foreach ($following_person as $following) { 
                  $userToNotifyFollowing =model('Admin')::where(
                         'id',$following->admin_id
                         )->first();  
                  \Notification::send($userToNotifyFollowing, new \App\Notifications\AdminTaskNotification($admin_task,"Create",$auth_admin));
                    
              }   
          } 
          
      }catch(\Exception $ex){

        \DB::rollBack();
        return response(['msg'=>$ex->getMessage()], 403);
          
      }

      \DB::commit();

      return $msg;

    }elseif($name=="delete_admin_task"){

      $validator=\Validator::make($req->all(), [
          'admin_task_id' => 'required|exists:admin_tasks,id'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $admin_task=model('AdminTask')::find($req->admin_task_id);
      $admin_task->related_admins()->delete();
      $admin_task->delete();

      return ['msg'=>'Task deleted successfully!.'];

    }elseif($name=="accept_admin_viewed_task"){

      $result=\DB::table('admin_tasks')->where([
          'id'=>$req->task_id
      ])->update([
          'accepted'=>1
      ]);

      if($result){
          //task_notification($request->task_id,'Accepted','has accepted a task');
          return ['msg'=>'Task considered as accepted!.'];
      }else{
          return response(['msg'=>'Request failed to process. please! try again later.'], 403);
      }

    }elseif($name=="update_admin_task_status"){

      $auth_admin=model('Admin')::where(
        'api_token', $req->api_token
      )->first();


      $admin_task=model('AdminTask')::find($req->task_id);

      $task_status=$req->task_status;

      $current_time=now()->toDateTimeString();

      $task_activity=model('AdminTaskActivity')::where(
          'admin_task_id', $admin_task->id
      )->orderBy('id', 'DESC')->first();

      // info($task_activity);

      $user_task_info = model('AdminTask')::where('id',$admin_task->id)->first();

      if($task_status=='Start' && $admin_task->task_status=='Created'){

          model('AdminTaskActivity')::create([
              'admin_task_id'=>$admin_task->id,
              'start_time'=>$current_time,
              'task_time'=>0
          ]);

          $status = 'In Process';
          //task_notification($task->id,'Started','has started a task');  

          $userToNotify = model('Admin')::where('id',$admin_task->creator_id)->first(); 

          if(!empty($userToNotify)){
            \Notification::send($userToNotify, new \App\Notifications\AdminTaskNotification($admin_task,"Start",$auth_admin));  
          }


          $responsive_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Responsible Person'
                  )->get();



          if(count($responsive_person)>0){

              foreach ($responsive_person as $responsive) { 
                  $userToNotifyResponsible =model('Admin')::where(
                         'id',$responsive->admin_id
                         )->first();  
                 
                  \Notification::send($userToNotifyResponsible, new \App\Notifications\AdminTaskNotification($admin_task,"Start",$auth_admin)); 
              }   
          }


          $assisting_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Assisting'
                  )->get();



          if(count($assisting_person)>0){

              foreach ($assisting_person as $assisting) { 
                  $userToNotifyAssisting =model('Admin')::where(
                         'id',$assisting->admin_id
                         )->first();  
                  \Notification::send($userToNotifyAssisting, new \App\Notifications\AdminTaskNotification($admin_task,"Start",$auth_admin)); 
                    
              }   
          }

          

          $following_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Following'
                  )->get(); 

          if(count($following_person)>0){

              foreach ($following_person as $following) { 
                  $userToNotifyFollowing =model('Admin')::where(
                         'id',$following->admin_id
                         )->first();  
                  \Notification::send($userToNotifyFollowing, new \App\Notifications\AdminTaskNotification($admin_task,"Start",$auth_admin));
                    
              }   
          } 

         

      }elseif($task_activity && $task_status=='Pause'){


        $task_activity->end_time = $current_time;
        $start  = new \Carbon\Carbon($task_activity->start_time);
        $end    = new \Carbon\Carbon($task_activity->end_time);
        $waste_time = $end->diffInMinutes($start);
        $c_time = $task_activity->task_time + $waste_time;
        $task_activity->task_time = $c_time;
        $task_activity->update();
        
        $status = 'Paused';
        //task_notification($task->id,'Paused','has paused a task');

      }elseif($task_activity && $task_status=='Start' && $admin_task->task_status=='Pause'){

          model('AdminTaskActivity')::create([
              'admin_task_id'=>$admin_task->id,
              'start_time'=>$current_time,
              'task_time'=>$task_activity->task_time
          ]);

          $status = 'Paused Start';
          //task_notification($task->id,'Restarted','has restarted a task');

      }elseif($task_activity && $task_status=='Finish'){

          $task_activity->end_time = $current_time;
          $start  = new \Carbon\Carbon($task_activity->start_time);
          $end    = new \Carbon\Carbon($task_activity->end_time);
          $waste_time = $end->diffInMinutes($start);
          $c_time = $task_activity->task_time + $waste_time;
          $task_activity->task_time = $c_time;
          $task_activity->update();

          $status = 'Completed';
          //task_notification($task->id,'Completed','has finished a task');

          $userToFinishNotify = model('Admin')::where('id',$admin_task->creator_id)->first(); 

          if(!empty($userToFinishNotify)){
            \Notification::send($userToFinishNotify, new \App\Notifications\AdminTaskNotification($admin_task,"Finish",$auth_admin));  
          }


          $responsive_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Responsible Person'
                  )->get();



          if(count($responsive_person)>0){

              foreach ($responsive_person as $responsive) { 
                  $userToNotifyResponsible =model('Admin')::where(
                         'id',$responsive->admin_id
                         )->first();  
                 
                  \Notification::send($userToNotifyResponsible, new \App\Notifications\AdminTaskNotification($admin_task,"Finish",$auth_admin)); 
              }   
          }


          $assisting_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Assisting'
                  )->get();



          if(count($assisting_person)>0){

              foreach ($assisting_person as $assisting) { 
                  $userToNotifyAssisting =model('Admin')::where(
                         'id',$assisting->admin_id
                         )->first();  
                  \Notification::send($userToNotifyAssisting, new \App\Notifications\AdminTaskNotification($admin_task,"Finish",$auth_admin)); 
                    
              }   
          }

          

          $following_person = model('AdminTaskRelatedAdmin')::where(
                  'admin_task_id',$user_task_info->id
                  )->where(
                      'type','Following'
                  )->get(); 

          if(count($following_person)>0){

              foreach ($following_person as $following) { 
                  $userToNotifyFollowing =model('Admin')::where(
                         'id',$following->admin_id
                         )->first();  
                  \Notification::send($userToNotifyFollowing, new \App\Notifications\AdminTaskNotification($admin_task,"Finish",$auth_admin));
                    
              }   
          }
      }

      $admin_task->task_status=$task_status;
      $admin_task->update();

      model('AdminCrudOperation')::create([
          'module_type'=>'Task',
          'module_id'=>$admin_task->id,
          'action_type'=>$status,
          'summary'=>'Task status updated to '.$status,
          'creator_type'=>'admin',
          'created_by'=>$auth_admin->id
      ]);

      return res_msg('Task status updated successfully!.');

    }elseif($name=="update_admin_task_remarks"){

      $validator=\Validator::make($req->remarks, [
          'id'=>'required|exists:admin_task_remarks,id',
          'remarks'=>'required'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $remarks=$req->remarks;

      $task_remarks=model('AdminTaskRemark')::find($remarks['id']);
      $task_remarks->remarks=$remarks['remarks'];
      $task_remarks->editor_id=$auth_admin->id;
      $task_remarks->update();

      model('AdminCrudOperation')::create([
          'module_type'=>'Task',
          'module_id'=>$task_remarks->admin_task_id,
          'action_type'=>'Updated',
          'summary'=>'Task remarks updated',
          'creator_type'=>'admin',
          'created_by'=>$auth_admin->id
      ]);

      return res_msg('Task comment updated successfully!.');

    }elseif($name=="toggle_admin_remarks_pin"){

      $validator=\Validator::make($req->remarks, [
          'id'=>'required|exists:admin_task_remarks,id',
          'pin_status'=>'required'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $remarks=collect($req->remarks);

      model('AdminTaskRemark')::where(
        $remarks->only('id')->toArray()
      )->update(
        $remarks->only('pin_status')->toArray()
      );

      return res_msg('Task comment pin status updated successfully!.');

    }elseif($name=="add_admin_task_remarks"){

      $validator=\Validator::make($req->all(), [
          'admin_task_id'=>'required|exists:admin_tasks,id',
          'remarks'=>'required'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $admin_task_remarks = model('AdminTaskRemark')::create([
        'remarks'=>$req->remarks,
        'admin_task_id'=>$req->admin_task_id,
        'creator_id'=>$auth_admin->id
      ]);


      //Notification

      $user_task_info = model('AdminTask')::find($req->admin_task_id);

      $userToNotify = model('Admin')::find($auth_admin->id); 
      if(!empty($userToNotify)){
        \Notification::send($userToNotify, new \App\Notifications\AdminTaskNotification($admin_task_remarks,"Comment",$auth_admin));  
      } 

      $responsive_person = model('AdminTaskRelatedAdmin')::where(
              'admin_task_id',$user_task_info->id
              )->where(
                  'type','Responsible Person'
              )->get();



      if(count($responsive_person)>0){

          foreach ($responsive_person as $responsive) { 
              $userToNotifyResponsible =model('Admin')::where(
                     'id',$responsive->admin_id
                     )->first();  
             
              \Notification::send($userToNotifyResponsible, new \App\Notifications\AdminTaskNotification($admin_task_remarks,"Comment",$auth_admin)); 
          }   
      }


      $assisting_person = model('AdminTaskRelatedAdmin')::where(
              'admin_task_id',$user_task_info->id
              )->where(
                  'type','Assisting'
              )->get();



      if(count($assisting_person)>0){

          foreach ($assisting_person as $assisting) { 
              $userToNotifyAssisting =model('Admin')::where(
                     'id',$assisting->admin_id
                     )->first();  
              \Notification::send($userToNotifyAssisting, new \App\Notifications\AdminTaskNotification($admin_task_remarks,"Comment",$auth_admin)); 
                
          }   
      }

      

      $following_person = model('AdminTaskRelatedAdmin')::where(
              'admin_task_id',$user_task_info->id
              )->where(
                  'type','Following'
              )->get(); 

      if(count($following_person)>0){

          foreach ($following_person as $following) { 
              $userToNotifyFollowing =model('Admin')::where(
                     'id',$following->admin_id
                     )->first();  
              \Notification::send($userToNotifyFollowing, new \App\Notifications\AdminTaskNotification($admin_task_remarks,"Comment",$auth_admin));
                
          }   
      }

      return res_msg('Task comment added successfully!.');

    }elseif($name=="update_admin_subtask_status"){

      $validator=\Validator::make($req->all(), [
          'id'=>'required|exists:admin_sub_tasks',
          'status'=>'required'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      if($req->status==1){
        $status=0;
      }else $status=1;

      $sub_task=model('AdminSubTask')::find($req->id);
      $sub_task->subtask_status=$status;
      $sub_task->updated_by=$auth_admin->id;
      $sub_task->update();

      return res_msg('Sub task status updated successfully!.', 200, [
        'status'=>$sub_task->subtask_status,
        'editor'=>$auth_admin->name
      ]);

    }elseif($name=="upload_company_logo"){
        
        if($req->img instanceof \Illuminate\Http\UploadedFile){

            $media=upload_media($req->img);
            $company=model('Company')::find($req->company_id);
            $company->logo_media_id=$media->id;
            $company->save();

        }

        return res_msg('Company logo uploded successfully!.');

    }elseif($name=="delete_demo_booking"){

      $validator=\Validator::make($req->all(), [
          'id'=>'required|exists:demo_bookings'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $demo_booking=model('DemoBooking')::find($req->id);
      $appointment=$demo_booking->appointment;
      $time_slot=$demo_booking->time_slot;

      if($appointment){
        $appointment->delete();
      }

      if($time_slot){
        $time_slot->status="available";
        $time_slot->demo_booking_id=NULL;
        $time_slot->save();
      }

      $demo_booking->delete();

      return ['msg'=>'Demo booking deleted successfully!.'];

    }elseif($name=="delete_appointment"){

      $validator=\Validator::make($req->all(), [
          'id'=>'required|exists:appointments'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $appointment=model('Appointment')::find($req->id);
      $demo_booking=$appointment->demo_booking;

      if($demo_booking){

        $time_slot=$demo_booking->time_slot;

        if($time_slot){
          $time_slot->status="available";
          $time_slot->demo_booking_id=NULL;
          $time_slot->save();
        }

        $demo_booking->delete();

      }
      
      $appointment->clients()->delete();
      $appointment->activity_logs()->delete();
      $appointment->delete();

      return ['msg'=>'Appointment deleted successfully!.'];

    } elseif ($name == "drip_email_templete_save") {

           
            // \Log::info($req->all());
           
            $validator = \Validator::make($req->all(), [
                'template_name' => 'required',
                'stage_id' => 'required'
            ],[
              'stage_id.required'=>'Stage field is required!'
            ]);

            if ($validator->fails()) {

                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            // \Log::info('test');

            \DB::beginTransaction();
            
            try {

                // \Log::info('test 2');
                if ($req->id) {

                    $email_templete = model('DripEmailTemplate')::find($req->id);

                    $email_templete->fill([
                        'stage_id' => $req->stage_id,
                        'template_name' => $req->template_name,
                        'img_id'        => $req->img_id,
                        'img_url'       => $req->img_url,
                        'type'          => 'pre-defined'
                    ]);

                    $email_templete->update();

                    $section_ids = collect($req->sections)->pluck('id');
                    $email_templete->sections()->whereNotIn(
                        'id',
                        $section_ids
                    )->delete();

                    foreach ($req->sections as $row) {

                        $collected_row = collect($row);

                        if (empty($row['id'])) {

                            $section = new \App\Models\DripEmailTemplateSection;
                            $section->stage_id = $req->stage_id;
                            $section->template_id = $email_templete->id;
                            $section->type = 'pre-defined';

                            $section->fill($collected_row->only(
                                'title',
                                'img_id',
                                'img_url',
                                'btn',
                                'url',
                                'txt'
                            )->toArray());

                            $section->save();
                        } else {

                            $section = model('DripEmailTemplateSection')::find($row['id']);

                            if (empty($row['img_id']) && $section->img_id) {
                                delete_aws_media($section->img_id);
                            }

                            $section->stage_id = $req->stage_id;
                            $section->type = 'pre-defined';
                            $section->fill($collected_row->only(
                                'title',
                                'img_id',
                                'img_url',
                                'btn',
                                'url',
                                'txt'
                            )->toArray());

                            $section->update();
                        }
                    }

                    \DB::commit();
                    return res_msg('Template create successfully.');
                } else {
                    
                    // \Log::info('test 3');

                    $email_templete = model('DripEmailTemplate')::create([
                        'stage_id' => $req->stage_id,
                        'template_name' => $req->template_name,
                        'img_id'        => $req->img_id,
                        'img_url'       => $req->img_url,
                        'type'       => 'pre-defined'
                    ]);

                    foreach ($req->sections as $row) {

                        $section = new \App\Models\DripEmailTemplateSection;
                        $section->stage_id = $req->stage_id;
                        $section->template_id = $email_templete->id;
                        $section->type = 'pre-defined';
                        $section->fill($row);
                        $section->save();
                    }

                    \DB::commit();
                    return res_msg('Template create successfully.');
                }

            } catch (\Exception $e) {
                \DB::rollback();
                info($ex->getMessage());
                
                return res_msg(
                    'Unable to process this request please try again later.', 403
                );
            }
      } elseif($name=="send_simple_batch_email"){

        $validator=\Validator::make($req->all(), [
            'subject'=>'required',
            //'body'=>'required',
            'send_to'=>'required|in:members_admin,members_user,members_all_user,email_subscribers',
            'sections'=>'required|array|min:1',
            'sections.*.txt'=>'required'
        ], [
          'sections.*.txt.required'=>'Email sections text field is required'
        ]);

        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);

        }

        //info($req->all());
        //return res_msg('working...', 403);

        $batchmail_api_token=env('BATCHMAIL_API_TOKEN', NULL);

        if(empty($batchmail_api_token)){
          return res_msg('Batch email api credential is missing.', 403);
        }else{
          $postmark_client=new PostmarkClient($batchmail_api_token);
        }

        if($req->country && isset($req->country)){

          $country=model('Country')::find($req->country);

        }else $country=NULL;

        $send_to=$req->send_to;

        if($country){

          $company_ids=model('Company')::where([
            'country_id'=>$country->id,
            'status'=>1
          ])->pluck('id');

        }else{

          $company_ids=model('Company')::where([
            'status'=>1
          ])->pluck('id');

        }

        $filter_query=NULL;

        if($req->company_status){

          $cs=$req->company_status;
          $cs_company_ids=collect([]);

          //Possible statuses all, trial, paid, incomplete

          if($cs=='trial'){

            $cs_company_ids=model('Company')::where([
              'is_trial'=>1
            ])->whereIn(
              'id', $company_ids
            )->pluck('id');

          }elseif($cs=='paid'){

            $cs_company_ids=model('Company')::where([
              'is_trial'=>0
            ])->whereDate(
              'expired_date', '>', now()->toDateString()
            )->whereIn(
              'id', $company_ids
            )->pluck('id');

          }elseif($cs=='incomplete'){

            $cs_company_ids=model('InitialSetupStatus')::where(function($q){
              $q->whereNull('overall_setup_status')->orWhere('overall_setup_status', 0);
            })->whereIn(
              'company_id', $company_ids
            )->pluck('company_id');

          }elseif($cs=='not_renewed'){

            $cs_company_ids=model('Company')::whereDate(
              'expired_date', '<', now()->toDateString()
            )->whereIn('membership', [2, 3, 6])->whereIn(
              'id', $company_ids
            )->pluck('id');

          }elseif($cs=='expired'){

            $cs_company_ids=model('Company')::whereDate(
              'expired_date', '<', now()->toDateString()
            )->whereIn('membership', [2, 3, 6])->whereIn(
              'id', $company_ids
            )->pluck('id');

          }

          $company_ids=$cs_company_ids;

          $filter_query=json_encode([
            'company_status'=>$cs
          ]);

        }

        $old_send_to=NULL;

        if($req->id){

          $batch_email=model('BatchEmail')::find($req->id);

          $old_send_to=$batch_email->send_to;

          $batch_email->fill([
            'subject'=>$req->subject,
            'send_to'=>$send_to,
            'country_id'=>$req->country,
            'filter_query'=>$filter_query,
            'editor_type'=>get_class($auth_admin),
            'editor_id'=>$auth_admin->id
          ]);

          $batch_email->update();

          $section_ids=collect($req->sections)->pluck('id');
          $batch_email->sections()->whereNotIn(
            'id', $section_ids
          )->delete();

          foreach($req->sections as $row){

            $collected_row=collect($row);

            if(empty($row['id'])){

              $section=new \App\Models\BatchEmailSection;
              $section->batch_email_id=$batch_email->id;
              
              $section->fill($collected_row->only(
                'title', 'img_id', 'btn', 'url', 'txt'
              )->toArray());

              $section->save();

            }else{

              $section=model('BatchEmailSection')::find($row['id']);

              $section->fill($collected_row->only(
                'title', 'img_id', 'btn', 'url', 'txt'
              )->toArray());

              $section->update();

            }

          }

        }else{

          $batch_email=model('BatchEmail')::create([
            'subject'=>$req->subject,
            //'body'=>$req->body,
            'send_to'=>$send_to,
            'country_id'=>cn($country, 'id', NULL),
            'filter_query'=>$filter_query,
            'creator_type'=>get_class($auth_admin),
            'creator_id'=>$auth_admin->id
          ]);

          foreach($req->sections as $row){

            $section=new \App\Models\BatchEmailSection;
            $section->batch_email_id=$batch_email->id;
            $section->fill($row);
            $section->save();

          }

        }

        $qb=model('Agent')::where([
          'type'=>1,
        
        'status'=>1
        ])->whereIn('company_id', $company_ids);

        $source_model="App\Models\Agent";

        if($send_to=='members_admin') $qb->where('primary', 1);
        elseif($send_to=='members_user') $qb->where('primary', '!=', 1);      
        $qb->select(
            'id', 'name', 'email'
        );

        $mail_array=[];
        $data_array=[];
        $batch_email_id=$batch_email->id;
        $subject=$batch_email->subject;

        $mail_view=new \App\Mail\Admin\AdminBatchEmail($batch_email);

        $mail_from='newsletter@samsglobal.co.uk';
        $date_time=now()->toDateTimeString();

        $test_email=env(
          'BATCH_TEST_EMAIL',
          'asraful3161@gmail.com'
        );

        if($req->save_as_draft=='true'){

          foreach($qb->cursor() as $row){

            array_push($data_array, [
              'batch_email_id'=>$batch_email_id,
              'model'=>$source_model,
              'model_id'=>$row->id,
              'name'=>$row->name,
              'email'=>$row->email,
              'status'=>'pending'
            ]);

          }

        }else{

          foreach($qb->cursor() as $key=>$row){

            array_push($data_array, [
              'batch_email_id'=>$batch_email_id,
              'model'=>$source_model,
              'model_id'=>$row->id,
              'name'=>$row->name,
              'email'=>$row->email,
              'status'=>'sent',
              'sent_at'=>$date_time
            ]);

            if($test_email===FALSE){
              $to_email=$row->email;
            }else{

              if($key > 1) continue;
              $to_email=$test_email;

            }

            $html_body=$mail_view->with([
              'to_email'=>$to_email
            ])->render();

            array_push($mail_array, [
              //'To'=>'rafat.samsg@gmail.com',
              'To'=>$to_email,
              //'Cc'=>'Not Specified',
              'Subject'=>$subject,
              'HtmlBody'=>$html_body,
              'From'=>$mail_from,
              'MessageStream'=>'batch-email'
            ]);

          }

        }

        /*Code to send one email to adib vai*/
        $html_body=$mail_view->with([
          'to_email'=>'adib.samsglobal@gmail.com'
        ])->render();

        array_push($mail_array, [
          //'To'=>'rafat.samsg@gmail.com',
          'To'=>'adib.samsglobal@gmail.com',
          //'Cc'=>'Not Specified',
          'Subject'=>$subject,
          'HtmlBody'=>$html_body,
          'From'=>$mail_from,
          'MessageStream'=>'batch-email'
        ]);
        /*End of code to send one email to adib vai*/

        if($req->save_as_draft=='true'){

        // if($old_send_to && $old_send_to!=$send_to){

            $batch_email->receivers()->delete();
            $batch_email->total_receiver=count($data_array);
            $batch_email->draft_at=$date_time;
            $batch_email->update();
            

            model('BatchEmailReceiver')::insert($data_array);
  /* 
      //   }elseif(empty($old_send_to)){

            $batch_email->draft_at=$date_time;
            $batch_email->total_receiver=count($data_array);
            $batch_email->update();

            model('BatchEmailReceiver')::insert($data_array);

      //   }*/ 

          return res_msg('Batch email saved as draft email.');

        }else{

          $collect_mail_array=collect($mail_array);

          foreach($collect_mail_array->chunk(400) as $chunk){
            $postmark_client->sendEmailBatch($chunk->toArray());
          }

          //$responses=$postmark_client->sendEmailBatch($mail_array);

          /*foreach($responses as $row){
            \Log::debug((Array) $row);
          }*/

          if($old_send_to && $old_send_to!=$send_to){

            $batch_email->receivers()->delete();
            $batch_email->total_receiver=count($data_array);
            $batch_email->update();

            model('BatchEmailReceiver')::insert($data_array);

          }elseif(empty($old_send_to)){

            $batch_email->draft_at=$date_time;
            $batch_email->total_receiver=count($data_array);
            $batch_email->update();

            model('BatchEmailReceiver')::insert($data_array);

          }

          return res_msg('Batch email sent to all selected receivers.');

        }

    }elseif($name=="delete_batch_email"){

      $validator=\Validator::make($req->all(), [
          'batch_email_id'=>'required|exists:batch_emails,id'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $batch_email=model('BatchEmail')::find($req->batch_email_id);

      $media_ids=$batch_email->sections->pluck('img_id');

      foreach($media_ids as $id){
        delete_media($id);
      }

      $batch_email->receivers()->delete();
      $batch_email->sections()->delete();
      $batch_email->delete();

      return res_msg('Batch email deleted successfully!.');

    } elseif ($name == "delete_drip_email_template") {

            $validator = \Validator::make($req->all(), [
                'batch_email_id' => 'required|exists:drip_email_templates,id'
            ]);

            if ($validator->fails()) {

                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            $batch_email = model('DripEmailTemplate')::find($req->batch_email_id);

            if ($batch_email && $batch_email->sections) {
                $media_ids = $batch_email->sections->pluck('img_id');
           
                if($media_ids->isNotEmpty()) {
                    foreach ($media_ids as $id) {
                        delete_media($id);
                    }
                }
                
                $batch_email->sections()->delete();
            }


            $batch_email->delete();

            return res_msg('Drip Email deleted successfully!.');
      } elseif($name=="resend_batch_email"){

      $validator=\Validator::make($req->all(), [
          'batch_email_id'=>'required|exists:batch_emails,id'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $batch_email=model('BatchEmail')::find($req->batch_email_id);

      $batchmail_api_token=env('BATCHMAIL_API_TOKEN', NULL);

      if(empty($batchmail_api_token)){
        return res_msg('Batch email api credential is missing.', 403);
      }else{
        $postmark_client=new PostmarkClient($batchmail_api_token);
      }

      $mail_array=[];
      $batch_email_id=$batch_email->id;
      $subject=$batch_email->subject;

      $mail_view=new \App\Mail\Admin\AdminBatchEmail($batch_email);
      //$html_body=$mail_view->render();

      // $mail_from='newsletter@samsglobal.co.uk';
      $mail_from='sales@samscrm.co.uk';
      $date_time=now()->toDateTimeString();

      $test_email=env(
        'BATCH_TEST_EMAIL',
        'asraful3161@gmail.com'
      );

      foreach($batch_email->receivers()->cursor() as $key=>$row){

        if($test_email===FALSE){
          $to_email=$row->email;
        }else{

          if($key > 1) continue;
          $to_email=$test_email;
          
        }

        $html_body=$mail_view->with([
          'to_email'=>$to_email
        ])->render();

        array_push($mail_array, [
          //'To'=>'rafat.samsg@gmail.com',
          'To'=>$to_email,
          //'Cc'=>'Not Specified',
          'Subject'=>$subject,
          'HtmlBody'=>$html_body,
          'From'=>$mail_from,
          'MessageStream'=>'batch-email'
        ]);

      }

      /*Code to send one email to adib vai*/
      $html_body=$mail_view->with([
        'to_email'=>'adib.samsglobal@gmail.com'
      ])->render();

      array_push($mail_array, [
        //'To'=>'rafat.samsg@gmail.com',
        'To'=>'adib.samsglobal@gmail.com',
        //'Cc'=>'Not Specified',
        'Subject'=>$subject,
        'HtmlBody'=>$html_body,
        'From'=>$mail_from,
        'MessageStream'=>'batch-email'
      ]);
      /*End of code to send one email to adib vai*/

      $collect_mail_array=collect($mail_array);

      foreach($collect_mail_array->chunk(400) as $chunk){
        $postmark_client->sendEmailBatch($chunk->toArray());
      }

      //$responses=$postmark_client->sendEmailBatch($mail_array);

      $batch_email->sent_at=$date_time;
      $batch_email->update();

      /*foreach($responses as $row){
        \Log::debug((Array) $row);
      }*/

      return res_msg('Batch email sent to all selected receivers.');

    }elseif($name=="upload_batch_email_img"){

      $validator=\Validator::make($req->all(), [
          'file'=>'required|file|mimes:jpg,bmp,png,jpeg|max:2048'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $aws_media=upload_aws_media($req->file);

      return res_msg('Image added to email section.', 200, [
        'media_id'=>$aws_media->id,
        'img_url'=>aws_media_url($aws_media->id)
      ]);


    }elseif($name=="add_sales_admin_appointment"){

      //info($req->all());         
      //return response(['msg'=>'Success.'], 403);

      $validator=\Validator::make($req->all(), [
        'service'=>'required',
        'user'=>'required',
        'date'=>'required',
        'hour'=>'required',
        'minute'=>'required',
        'am_pm'=>'required',
        'length'=>'required', 
        'resource'=>'required',
         
      ], [
          'resource.required'=>'Meeting URL field is required.' 

      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      if($auth_admin->last_logged_timezone){
        $timezone=$auth_admin->last_logged_timezone;
      }else $timezone='UTC';

      $start_time=$req->hour.':'.$req->minute.' '.$req->am_pm;

      $start_datetime=$carbon->parse(
          $req->date.' '.$start_time, $timezone
      )->setTimezone('UTC');

      $end_datetime=clone $start_datetime;

      $end_datetime->addMinutes(
          $req->length
      );

      $date=$carbon->parse($req->date)->toDateString();

      $user_type=get_class($auth_admin);

      $appointment_check=model('Appointment')::where([
          'assigned_user_type'=>$user_type,
          'assigned_to'=>$req->user
      ])->whereBetween('start_datetime', [
          $start_datetime->toDateTimeString(),
          $end_datetime->toDateTimeString()
      ]);

      if($req->id){
          $appointment_check->where('id', '!=', $req->id);
      }

      if($appointment_check->exists()){

          return response(['msg'=>'This date time slot already allocated for another appointment.'], 403);

      }

      \DB::beginTransaction();

      if($req->id){

          $appointment=model('Appointment')::find($req->id);

          $msg=['msg'=>'Appointment information updated successfully!.'];

      }else{

          $appointment=new \App\Models\Appointment;

          $msg=['msg'=>'Appointment created successfully!.'];

      }

      $appointment->fill([
          'module_type'=>'Sales_Suits',
          'service_id'=>$req->service,
          'office_id'=>NULL,
          'event_id'=>NULL,
          'company_id'=>NULL,
          'creator_type'=>$user_type,
          'added_by'=>$auth_admin->id,
          //'preference'=>$req->preference,
          'summary'=>$req->summary,
          'date'=>$date,
          'start_time'=>$start_time,
          'length'=>$req->length,
          'end_time'=>$end_datetime->format('g:i A'),
          //'type'=>$req->type,
          'resource'=>$req->resource,
          'start_datetime'=>$start_datetime->toDateTimeString(),
          'end_datetime'=>$end_datetime->toDateTimeString(),
          'auto_email'=>empty($req->auto_email)?0:1,
          'assigned_user_type'=>$user_type,
          'assigned_to'=>$req->user,
          'sales_lead_id'=>$req->sales_suite_id
      ]);

      if(empty($req->id)){

        /*if($auth_admin->last_logged_timezone){
          $timezone=$auth_admin->last_logged_timezone;
        }else $timezone='UTC';*/

         $appointment->fill([
          'status'=>'Pending',
          'timezone'=>'UTC' //$timezone
         ]);

      }

      $appointment->save();

      if($req->clients){

        $clients=collect($req->clients);

        $client_ids=$clients->pluck('id');

        model('AppointmentClient')::where([
          'appointment_id'=>$appointment->id
        ])->whereNotIn(
          'id', $client_ids
        )->whereNotNull('id')->delete();

        foreach($clients as $client){

          $country=model('Country')::find(
            $client['country_id']
          );

          $client_timezone=countries_timezone(
            cn($country, 'iso_3166_2', 'GB')
          );

          if(empty($client['id'])){

            $new_client=model('AppointmentClient')::create([
              'appointment_id'=>$appointment->id,
              'country_id'=>$client['country_id'],
              'name'=>$client['name'],
              'email_address'=>$client['email'],
              'appointment_status'=>'Pending',
              'timezone'=>$client_timezone,
              'emailed'=>1
            ]);

            try{

              $mail=new \App\Mail\Appointment\AppointmentNotificationToClient($new_client);

              \Mail::to($new_client->email_address)->queue($mail);

              model('AppointmentActivityLog')::create([
                'appointment_id'=>$appointment->id,
                'type'=>'email',
                'description'=>"Appointment email sent to {$new_client->name}.",
                'creator_type'=>'admin',
                'creator_id'=>$auth_admin->id
              ]);
             
            }catch(\Exception $ex){
              info($ex->getMessage());
            }

          }else{

            model('AppointmentClient')::where(
              'id', $client['id']
            )->update([
              'name'=>$client['name'],
              'email_address'=>$client['email'],
              'country_id'=>$client['country_id'],
              'timezone'=>$client_timezone
            ]);

          }

        } //End of foreach

      }

      if(empty($req->id)){

          model('AdminCrudOperation')::create([
              'module_type'=>'Appointment',
              'summary'=>'Sales Suits',
              'action_type'=>'created',
              'module_id'=>$appointment->id,
              'user_id'=>$auth_admin->id
          ]);

      }

      \DB::commit();

      if(empty($req->id)){

         try{

          $mail=new \App\Mail\Appointment\AppointmentNotificationToAdmin(
            $appointment
          );

          \Mail::to($mail->admin->email)->cc(
            config(
              'mail.from.appointment_address',
              'appointment@samsglobal.co.uk'
            )
          )->queue($mail);
         
         }catch(\Exception $ex){
           info($ex->getMessage());
         }

      }

      model('AppointmentActivityLog')::create([
        'appointment_id'=>$appointment->id,
        'type'=>'email',
        'description'=>"Appointment email sent to {$mail->admin->name}.",
        'creator_type'=>'admin',
        'creator_id'=>$auth_admin->id
      ]);

      return $msg;

    }elseif($name=="assign_franchise_to_company"){

      $validator=\Validator::make($req->all(), [
          'company_id'=>'required|exists:companies,id',
          'franchise'=>'required|exists:franchise_companies,id'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $company=model('Company')::find($req->company_id);
      $company->franchise_id=$req->franchise;
      $company->save();

      return res_msg('Selected franchise assigned with this company.');

    }elseif($name == 'add_market_country'){

        $validator=\Validator::make($req->all(), [
            'company_id'=>'required',
            'country_ids'=>'required|array'
        ]);

        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);

        }

        $company=model('Company')::find($req->company_id);
        $company->market_countries()->sync($req->country_ids);

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Destination';
        $operation->summary     ='destination market country created';
        $operation->action_type ='add';
        $operation->module_id   = $company->id; 
        $operation->user_id     = $auth_admin->id;
        $operation->save();

        return res_msg('Market countries updated successfully!.', 200);
    }elseif($name=="create_billing_invoice"){

      $validator = \Validator::make($req->all(), [
          'company_id'=>'required|exists:companies,id',
          'package_id'=>'required|exists:packages,id',
          'num_of_user'=>'nullable|digits_between:1,10',
          'pricing_period'=>'required|digits_between:1,10'
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }
      // return $req->all();
      $company=model('Company')::find($req->company_id);
      $package=model('Package')::find($req->package_id);

      if($req->num_of_user < $package->num_of_user){
          return response(['msg'=>'Invalid user quantity.'], 403);
      }

      if(!empty($package)){

          $add_user = $req->num_of_user - $package->num_of_user;
          $net_total = ($package->per_user_price * $req->num_of_user) * $req->pricing_period;
          $discount = 0;
          if ($req->pricing_period >=6 && $req->pricing_period < 12) {
              $discount = ($net_total*$package->semi_annually_discount)/100; 
          }elseif ($req->pricing_period >= 12) {
              $discount = ($net_total*$package->annually_discount)/100;
          }

          if($req->spacal_discount){
              $discount = $discount + (float)$req->spacal_discount;
          }

          $invoice = new \App\Models\SamsInvoice;
          $invoice->company_id = $company->id;
          $invoice->package_id = $package->id;
          $invoice->pricing_period = $req->pricing_period;
          $invoice->invoice_type = 'Package';
          $invoice->net_total = $net_total;
          $invoice->discount = $discount;
          $invoice->grand_total = $net_total -$discount;
          if($company->country_id==826){
              $invoice->vat_amount = $invoice->grand_total*20/100;
              $invoice->grand_total = $invoice->grand_total+$invoice->vat_amount;
          }
          $invoice->invoice_date = now();
          $invoice->payment_status = 'Due';
          $invoice->created_by = 0;
          $invoice->save();
          $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$auth_admin->company_id.''.$invoice->id;
          
          // if(!empty($company->company_package_current)) {
          //    $invoice->is_adjustment = 1;
          // }

          $invoice->update();

          $invoice_details = new \App\Models\SamsInvoiceDetail;
          $invoice_details->invoice_id = $invoice->id;
          $invoice_details->company_id = $company->id;
          $invoice_details->type = 'Package';
          $invoice_details->amount = $package->num_of_user*$package->per_user_price;
          $invoice_details->unit_price = $package->per_user_price;
          $invoice_details->unit = $package->num_of_user;
          $invoice_details->num_of_office = $package->num_of_office;
          $invoice_details->num_of_user = $package->num_of_user;
          $invoice_details->num_of_leads = $package->num_of_leads;
          $invoice_details->num_of_email = $package->num_of_email;
          $invoice_details->num_of_storage = $package->num_of_storage;
          $invoice_details->created_by = $auth_admin->id;
          $invoice_details->save();

          if ($add_user) {
              $per_user_email = $package->num_of_email/$package->num_of_user;
              $ide = new \App\Models\SamsInvoiceDetail;
              $ide->invoice_id = $invoice->id;
              $ide->company_id = $company->id;
              $ide->type = 'Extra';
              $ide->unit_price = $package->per_user_price;
              $ide->unit = $add_user;
              $ide->amount = $package->per_user_price * $add_user;
              $ide->num_of_user = $add_user;
              $ide->num_of_email = $add_user * $per_user_email;
              $ide->created_by = $auth_admin->id;
              $ide->save();
          }

          
          $company->is_invoice = 1;
          $company->update();
          
          return response(['msg'=>'Invoice created successfully.']);
      }else{
          return response(['msg'=>'Sorry package not found!.'], 403);
      }

    }elseif($name=="members_priority_options"){

      $company=model('Company')::find($req->company_id);

      if(empty($company)) return response(['msg'=>'No company id specified.'], 403);

      $company->priority=$req->priority;
      $company->save();

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Members';
      $operation->summary     ='subscriber status updated';
      $operation->action_type ='update';
      $operation->module_id   =$req->company_id; 
      $operation->user_id     = $auth_admin->id; 
      $operation->save();

      return res_msg('Subscriber status updated successffully!.', 200);

    }elseif($name == 'add_company_supervisor'){
      $validator = \Validator::make($req->all(), [
          'supervisor_id'=>'required'
      ], [
        'supervisor_id.required'=>'Supervisor is required.' 
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }

      $company=model('Company')::find($req->company_id);
      $company_supervisor = model('CompanyAccountManager')::where('company_id',$company->id)->where('type','Supervisor')->first();
      if (!empty($company_supervisor)) {
        $update = model('CompanyAccountManager')::find($company_supervisor->id);
        $update->admin_id =$req->supervisor_id;
        $update->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Account Manager';
        $operation->summary     ='change supervisor';
        $operation->action_type ='update';
        $operation->module_id   =$company->id; 
        $operation->user_id     = $auth_admin->id;
        $operation->save();
      }else{
        $save = new \App\Models\CompanyAccountManager;
        $save->admin_id =$req->supervisor_id;
        $save->company_id =$company->id;
        $save->type ='Supervisor';
        $save->save();


        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Account Manager';
        $operation->summary     ='supervisor added';
        $operation->action_type ='added';
        $operation->module_id   =$company->id; 
        $operation->user_id     = $auth_admin->id;
        $operation->save();
      }

      return res_msg('Admin supervisor updated successfully!.', 200);
    }elseif($name == 'create_assistances'){
      $validator = \Validator::make($req->all(), [
          'supervisor_id'=>'required'
      ], [
        'supervisor_id.required'=>'Supervisor is required.' 
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }

      $company=model('Company')::find($req->company_id);
        $save = new \App\Models\CompanyAccountManager;
        $save->admin_id =$req->supervisor_id;
        $save->company_id =$company->id;
        $save->type ='Assistance';
        $save->save();


        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Account Manager';
        $operation->summary     ='assistance added';
        $operation->action_type ='added';
        $operation->module_id   =$company->id; 
        $operation->user_id     = $auth_admin->id;
        $operation->save();
      

      return res_msg('Admin Assistance Added successfully!.', 200);
    }elseif($name == 'update_assistances'){
      $validator = \Validator::make($req->all(), [
          'id'=>'required',
          'supervisor_id'=>'required'
      ], [
        'supervisor_id.required'=>'Assistance is required.' 
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }

      $update = model('CompanyAccountManager')::find($req->id);
      $update->admin_id = $req->supervisor_id;
      $update->update();

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Account Manager';
      $operation->summary     ='change Assistance';
      $operation->action_type ='update';
      $operation->module_id   =$update->company_id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();
      
      return res_msg('Assistance updated successfully!.', 200);
    }elseif($name == 'delete_assistances'){
      $validator = \Validator::make($req->all(), [
          'id'=>'required'
      ], [
        'id.required'=>'Something went wrong.' 
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }

      $update = model('CompanyAccountManager')::find($req->id);
      

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Account Manager';
      $operation->summary     ='delete Assistance';
      $operation->action_type ='delete';
      $operation->module_id   =$update->company_id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();

      $update->delete();
      
      return res_msg('Assistance deleted successfully!.', 200);
    }elseif($name == 'add_assistances'){
      $validator = \Validator::make($req->all(), [
          'company_id'=>'required',
          'supervisor_id'=>'required'
      ], [
        'supervisor_id.required'=>'Assistance is required.' 
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }

      $company=model('Company')::find($req->company_id);
      $save = new \App\Models\CompanyAccountManager;
      $save->admin_id =$req->supervisor_id;
      $save->company_id =$company->id;
      $save->type ='Assistance';
      $save->save();


      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Account Manager';
      $operation->summary     ='Assistance added';
      $operation->action_type ='added';
      $operation->module_id   =$company->id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();
      

      return res_msg('Assistance added successfully!.', 200);
    }elseif($name=="requested_date_form"){
          
      $validator=\Validator::make($req->all(), [
          'requested_date'=>'required' 
      ]);

      if($validator->fails()){
        $errors=$validator->errors()->all();
        return response(['msg'=>$errors[0]], 422); 
      }

      $company=model('Company')::find($req->company_id); 

      $company->requested_date = now()->parse($req->requested_date);
      $company->requested_by   = $auth_admin->id;
      $company->update();

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Members';
      $operation->summary     ='add remarks date';
      $operation->action_type ='add';
      $operation->module_id   =$req->company_id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();

      return ['Requested Date successfully saved!.', 200];

    }elseif($name == 'store_or_update_remarks'){
      $validator=\Validator::make($req->all(), [
          'remarks'=>'required'
      ]);

      if($validator->fails()){
        $errors=$validator->errors()->all();
        return response(['msg'=>$errors[0]], 422); 
      }

      $company_remarks = model('CompanyRemarks')::find($req->id);
      $msg = 'Remarks added successfully saved!.';

      if ($req->id && $company_remarks) {
        

        $company_remarks->remarks = $req->remarks;

        if ($req->pin_remarks == true) {
            $company_remarks->pin_status = 1;
        }else{
          $company_remarks->pin_status = 0;
        }

        $company_remarks->company_id=$req->company_id;
        $company_remarks->admin_id=$auth_admin->id;
        $company_remarks->update();
        $msg = 'Remarks updated successfully!.';

      }else{

        $company_remarks = new \App\Models\CompanyRemarks;
        $company_remarks->remarks=$req->remarks;

        if ($req->pin_remarks == true && $req->pin_remarks != 'false') {

          //return $req->all();

          model('CompanyRemarks')::where(
            'company_id', $req->company_id
          )->where('pin_status', 1)->update(['pin_status' => 0]);

          $company_remarks->pin_status = 1;

        }else{
          $company_remarks->pin_status = 0;
        }

        $company_remarks->company_id=$req->company_id;
        $company_remarks->admin_id=$auth_admin->id;
        $company_remarks->save();

      }

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Remarks';
      $operation->summary     ='create remarks';
      $operation->action_type ='add';
      $operation->module_id   = $req->company_id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();

      return res_msg($msg, 200);

    }elseif($name == 'delete_remarks'){
      $company_remarks = model('CompanyRemarks')::find($req->id);

      if ($company_remarks) {
        $company_remarks->delete();
        return res_msg('Remarks deleted successfully!.', 200);
      }else{
        return res_msg('Remarks not found!.', 403);
      }
    }elseif($name == 'create_or_update_company_comms'){
      $validator=\Validator::make($req->all(), [
          'channel_id'=>'required',
          'purpose_id'=>'required',
          'type'=>'required'
      ]);

      if($validator->fails()){
        
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422); 
      }

      $company_comms = model('CompanyComms')::find($req->id);
      $msg = 'Successfully added!';
      if ($company_comms) {
        $company_comms->type=$req->type;
        $company_comms->channel_id=$req->channel_id;
        $company_comms->purpose_id=$req->purpose_id;
        $company_comms->remarks=$req->remarks;
        $company_comms->company_id=$req->company_id;
        $company_comms->created_by=$auth_admin->id;
        $company_comms->update();

        $msg = 'Successfully updated!';

      }else{
        $company_comms = new \App\Models\CompanyComms;
        $company_comms->type=$req->type;
        $company_comms->channel_id=$req->channel_id;
        $company_comms->purpose_id=$req->purpose_id;
        $company_comms->remarks=$req->remarks;
        $company_comms->company_id=$req->company_id;
        $company_comms->created_by=$auth_admin->id;
        $company_comms->save();
      }

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='COMMS';
      $operation->summary     ='create comms';
      $operation->action_type ='add';
      $operation->module_id   = $company_comms->id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();

      return res_msg($msg, 200);

    }elseif($name == 'comment_store'){
      // info($req['token_id']);
      // return;
      $this->validate(request(), [
            'comment'=>'required' 
      ]);

      //$ticket = ManageTicket::find($id);
      $ticket =model('ManageTicket')::find($req['token_id']);
      
      $comment = new \App\Models\TicketComment();
      $comment->comment    = $req['comment'];
      $comment->created_by = $auth_admin->id; 
      $comment->creator_type = 'admin';

      if($req['attachment'] instanceof \Illuminate\Http\UploadedFile){
          $media=upload_aws_media($req['attachment'],[ 
                'model' =>get_class($ticket),
                'model_id'=>$req['token_id']
              ]);
          $comment->attachment=$media->id;
      }

      //$comment->ticket_id = $ticket->id;
      $comment->ticket_id = $req['token_id'];
        
      $comment->save(); 

      $operation= new \App\Models\AdminCrudOperation;
      $operation->module_type ='Ticket';
      $operation->summary     ='has provided a comment on token #'.$ticket->ticket_number;
      $operation->action_type ='comment';
      $operation->module_id   = $req['token_id']; 
      $operation->user_id     = $auth_admin->id;
      $operation->creator_type = 'admin'; 
      $operation->save();

      $user_ticket_info = model('ManageTicket')::where('id',$req['token_id'])->first();

          if($auth_admin->is_supervisor ==1 || $auth_admin->type ==1){ 
                $userToNotify = model('Admin')::where('id',$user_ticket_info->assigned_to)->first();
                
                if(!empty($userToNotify)) {
                  \Notification::send($userToNotify, new \App\Notifications\TicketNotification($ticket,"Comment",$auth_admin,$comment));  
                } 
          }

          if($user_ticket_info->assigned_to == $auth_admin->id){   
              $userToNotify = model('Admin')::where('is_supervisor',1)->get();

              if (count($userToNotify)>0) {
              foreach ($userToNotify as $key => $user) { 
                  \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$auth_admin,$comment));
              }
            }

          } 

          // Agent Company Notification  
      if($user_ticket_info->creator_agent_id !=NULL){
          $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

          if (count($userToNotify)>0) {
              foreach ($userToNotify as $key => $user) {
                  \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$auth_admin,$comment));
              }
          }
      }


      if($user_ticket_info->creator_applyuser_id !=NULL){ 
          $userToNotify= model('Applyuser')::whereIn('type', [1,2])->get();

          if (count($userToNotify)>0) {
              foreach ($userToNotify as $key => $user) {
                  \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$auth_admin,$comment));
              }
          }

      } 

      if($user_ticket_info->creator_franchise_id !=NULL){ 
          $userToNotify= model('Applyuser')::where('type',3)->get();

          if (count($userToNotify)>0) {
              foreach ($userToNotify as $key => $user) {
                  \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$auth_admin,$comment));
              }
          }

      } 

      if($user_ticket_info->creator_franchise_id !=NULL && $user_ticket_info->company_id !=NULL){ 
          $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

          if (count($userToNotify)>0) {
              foreach ($userToNotify as $key => $user) {
                  \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$auth_admin,$comment));
              }
          }

      } 

      return res_msg('Comment added successfully', 200);

    }elseif($name == 'upload_company_logo_by_ajax'){

      if($req['avatar'] instanceof \Illuminate\Http\UploadedFile){

          $media=upload_aws_media($req['avatar']);
          $company=model('Company')::find($req->company_id);
          $company->aws_logo_id=$media->id;
          $company->save();

          return res_msg('Company logo uploded successfully!.', 200);
      }
    }elseif($name == 'ticket_tag_update'){
      // return $req->all();
        $tags = $req->tags; 

        $selected_tags_count = count($tags); 

        $ticket = model('ManageTicket')::find($req->ticket_id); 

        $count_tags = model('TicketTag')::where('ticket_id',$req->ticket_id)->count();

        //$tag_name = TkTag::where('id',$req->tags)->first(); 


        model('TicketTag')::where('ticket_id',$req->ticket_id)->delete();

        if(is_array($tags)) {  

            foreach ($tags as $row) { 
                $multi_tags               = new \App\Models\TicketTag;
                $multi_tags->ticket_id    = $ticket->id;
                $multi_tags->t_tag_id     = $row;
                $multi_tags->created_by   = $auth_admin->id;
                $multi_tags->save();
            }
        }


         if($selected_tags_count > $count_tags ){
            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='has added the tag to token #'.$ticket->ticket_number;
            $operation->action_type ='updated';
            $operation->creator_type ='admin';
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $auth_admin->id;
            $operation->save();

         }else{ 
            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='has removed the tag from token #'.$ticket->ticket_number;
            $operation->action_type ='updated';
            $operation->creator_type ='admin';
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $auth_admin->id;
            $operation->save();

         }

         return res_msg('Ticket tags updated successfully!.', 200);
    }elseif($name == 'update_profile'){

      $validator=\Validator::make($req->all(), [
      	'name'=>'required',
        'city'=>'required',
        'country_id'=>'required',
        'contact_country_id'=>'required',
        'contact'=>'required',
        'email'=>'required',
        'website'=>'required',
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $company = model('Company')::find($req->id);
      $director= model('Agent')::where('company_id',$company->id)->first();

      $director_contacts = model('AgentInformation')::where(
          'agent_id', $director->id
      )->first();
      
      \DB::beginTransaction();
      try {
        if ($company) {
          $company->update([
            'name' => $req->name,
            'city' => $req->city,
            'country_id' => $req->country_id,
            'website' => $req->website
          ]);
        }
  
        if ($director) {
          $director->update([
            'email' => $req->email,
          ]);
        }
  
        if ($director_contacts) {
          $director_contacts->update([
            'contact_country_id' => $req->contact_country_id,
            'contact' => $req->contact,
          ]);
        }
        \DB::commit();

        return res_msg('Company uploded successfully!.', 200);
      } catch (\Exception $ex) {
        \DB::rollback();
        return res_msg($ex, 403);
      }

    }elseif($name=="requested_date_form_v2"){
              
      $validator=\Validator::make($req->all(), [
        'company_id'=>'required',
        'date'=>'required',
        'requested_reason'  => 'required', 
      ], [
        'date.required'=>'Please insert requested date value.',
        'requested_reason.required' => 'Please insert requested reason.'
      ]);

      if($validator->fails()){
          
        $errors=$validator->errors()->all();
        return response(['msg'=>$errors[0]], 422);

      }

      $company=model('Company')::find($req->company_id); 

      $company->requested_date = now()->parse($req->date);
      $company->requested_reason = $req->requested_reason;
      $company->requested_by   = $auth_admin->id;
      $company->creator_requested_id  = $auth_admin->id;
      $company->save();

      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Members';
      $operation->summary     ='add requested date';
      $operation->action_type ='add';
      $operation->module_id   =$req->company_id; 
      $operation->user_id     = $auth_admin->id;
      $operation->save();

      return [
        'msg'=>'Requested Date successfully saved!.',
        'data'=>[
          'requested_date'=>now()->parse($req->date)->toDateString(),
          'requested_reason' => $req->requested_reason,
          'requested_by'     => $auth_admin->name ?? null,
        ]
      ];

    }elseif($name =='requested_date_approve_successfully') {

      //return 'yes';

      $req->validate([
        'company_id' => 'required|exists:companies,id'
      ]);


      $company = model('Company')::find($req->company_id);

      $requested_date = $company->requested_date;
      $expired_date = $company->expired_date;

      $company->expired_date   = $requested_date;
      $company->requested_date = null;
      $company->requested_by   = null;
      $company->save();

      $latestPending = model('CompanyExpiryExtensionRequest')::where('company_id', $company->id)
        ->where('status', 'Pending')
        ->orderBy('id', 'desc')
        ->first();

      if ($latestPending) {
         DB::table('company_expiry_extension_requests')
          ->where('id', $latestPending->id)
          ->update([
            'expired_date'          => $expired_date,
            'status'                => 'Approved',
            'approved_by'           => $auth_admin->id,
            'approved_at'           => now(),
            'updated_at'            => now(),
          ]);
      } else {
        // fallback: create approved row if pending row was missing
        DB::table('company_expiry_extension_requests')->insert([
          'company_id'             => $company->id,
          'requested_date'         => $requested_date,
          'expired_date'           => $expired_date,
          'status'                 => 'Approved',
          'approved_by'            => $auth_admin->id,
          'approved_at'            => now(),
          'created_at'             => now(),
          'updated_at'             => now(),
        ]);
      }

      $operation = new \App\Models\AdminCrudOperation;
      $operation->module_type = 'Members';
      $operation->summary     = 'approved requested date';
      $operation->action_type = 'approved';
      $operation->module_id   = $company->id;
      $operation->user_id     = $auth_admin->id;
      $operation->save();

      return res_msg('Requested Date Approved Successfully!.');

    }elseif($name=='change_company_approval_status') {

      $validator=\Validator::make($req->all(), [
        'company_id'=>'required|exists:companies,id',
        'status'=>'required' 
      ]);

      if($validator->fails()){
          
        $errors=$validator->errors()->all();
        return response(['msg'=>$errors[0]], 422);

      }

      $company=model('Company')::where(
          'id', $req->company_id
      )->update([
          'approval_status'=>$req->status
      ]);

      return res_msg('Approval status updated successffully!.');

    }elseif($name=="sales_admin_batch_email"){

      $validator=\Validator::make($req->all(), [
          'campaign_name'=>'required'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      //info($req->all());
      //return res_msg('working...', 403);

      // info($req->all());

      if($req->id){

        $batch_email=model('BatchEmail')::find($req->id);

        $batch_email->fill([
          'type'=>'sales_admin_campaigns',
          'send_to'=>'sales_admin_campaigns',
          'campaign_name'=>$req->campaign_name,
          'subject'=>$req->subject
        ]);

        $batch_email->update();

        if ($req->sections) {
          model('BatchEmailSection')::where('batch_email_id', $req->id)->delete();

          foreach($req->sections as $row){
  
            $section = model('BatchEmailSection')::create([
              'batch_email_id' => $req->id,
              'title' => $row['title'],
              'img_id' => $row['img_id'],
              'btn' => $row['btn'],
              'url' => $row['url'],
              'txt' => $row['txt']
            ]);
  
          }
        }


      }else{

        $batch_email=model('BatchEmail')::create([
          'type'=>'sales_admin_campaigns',
          'send_to'=>'sales_admin_campaign',
          'campaign_name'=>$req['campaign_name'],
          'subject'=>$req['subject'],
          'creator_type'=>get_class($auth_admin),
          'creator_id'=>$auth_admin->id
        ]);

        if ($req->sections) {

          foreach($req->sections as $row){

            $section = model('BatchEmailSection')::create([
              'batch_email_id' => $batch_email->id,
              'title' => $row['title'],
              'img_id' => $row['img_id'],
              'btn' => $row['btn'],
              'url' => $row['url'],
              'txt' => $row['txt']
            ]);

          }
        }

      }

      return res_msg('Batch email sent to all selected receivers.',200,[
        'batch_email'=> $batch_email
      ]);

    }elseif($name=="sales_admin_delete_batch_email"){

      $validator=\Validator::make($req->all(), [
          'batch_email_id'=>'required|exists:batch_emails,id'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $batch_email=model('BatchEmail')::find($req->batch_email_id);

      $media_ids=$batch_email->sections->pluck('img_id');

      foreach($media_ids as $id){
        delete_media($id);
      }

      $batch_email->receivers()->delete();
      $batch_email->sections()->delete();
      $batch_email->delete();

      return res_msg('Batch email deleted successfully!.');

    }elseif($name=="sales_admin_resend_batch_email"){

      $validator=\Validator::make($req->all(), [
          'batch_email_id'=>'required|exists:batch_emails,id'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $batchmail_api_token= \Config::get('mail.batchemail_api_token');
      $test_mode= \Config::get('mail.test_mode');
      $test_email= \Config::get('mail.batch_test_email');
      $mail_from= \Config::get('mail.from_email');

      $batch_email=model('BatchEmail')::find($req->batch_email_id);

      if(empty($batchmail_api_token)){
        return res_msg('Batch email api credential is missing.', 403);
      }else{
        $postmark_client=new PostmarkClient($batchmail_api_token);
      }

      $mail_array=[];
      $batch_email_id=$batch_email->id;
      $subject=$batch_email->subject;

      $mail_view=new \App\Mail\Admin\SalesAdminCampaignEmail($batch_email);
      
      $date_time=now()->toDateTimeString();

      if($test_mode == 'false'){

        foreach($batch_email->receivers()->cursor() as $key=>$row){

          $html_body=$mail_view->with([
            'to_email'=>$row->email
          ])->render();

          array_push($mail_array, [
            'To'=>$row->email,
            'Subject'=>$subject,
            'HtmlBody'=>$html_body,
            'From'=>$mail_from,
            'MessageStream'=>'batch-email'
          ]);

        }
      }else{
        foreach($batch_email->receivers()->cursor() as $key=>$row){
          $html_body=$mail_view->with([
            'to_email'=>$test_email
          ])->render();

          array_push($mail_array, [
            'To'=>$test_email,
            'Subject'=>$subject,
            'HtmlBody'=>$html_body,
            'From'=>$mail_from,
            'MessageStream'=>'batch-email'
          ]);
        }
      }

      $collect_mail_array=collect($mail_array);

      foreach($collect_mail_array->chunk(400) as $chunk){
        $postmark_client->sendEmailBatch($chunk->toArray());
      }

      $batch_email->sent_at=$date_time;
      $batch_email->update();

      return res_msg('Batch email sent to all selected receivers.');

    }elseif($name=="sales_admin_upload_batch_email_img"){

      $validator=\Validator::make($req->all(), [
          'file'=>'required|file|mimes:jpg,bmp,png,jpeg'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $media=upload_media($req->file);

      return res_msg('Image added to email section.', 200, [
        'media_id'=>$media->id,
        'img_url'=>media_url($media->id)
      ]);


    }elseif($name == "import_sales_admin_batch_email"){

      // info($req->save_as_draft);
      // return;

      $emails = [];

      if ($req->hasFile('import_data')) {
        $extension = File::extension($req->import_data->getClientOriginalName());
        if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

            $path = $req->import_data->getRealPath();
            $data = Excel::load($path, function($reader) {})->get(); 
            
            if(!empty($data) && $data->count()){

                if($req->save_as_draft=='true'){
                  foreach ($data as $key => $value) {
                      if ($value->email) {
                        $source_model="App\Models\Agent";
                        $emails[] = [
                          'batch_email_id'=>$req->id,
                          'model'=>$source_model,
                          'model_id'=>$req->id,
                          'name'=>'',
                          'email'=>$value->email,
                          'status'=>'pending'
                        ];
                      } 
                  }
                }else{

                  foreach ($data as $key => $value) {
                    if ($value->email) {
                      $source_model="App\Models\Agent";
                      $emails[] = [
                        'batch_email_id'=>$req->id,
                        'model'=>$source_model,
                        'model_id'=>$req->id,
                        'name'=>'',
                        'email'=>$value->email,
                        'status'=>'sent',
                        'sent_at'=>now()
                      ];
                    }
                  }

                }  
            }

        }else { 
          return response(['msg'=>'Invalid file format!'], 422);
        }
      }

      $date_time=now()->toDateTimeString();

      if ($req->save_as_draft=='false') {

        $batchmail_api_token= \Config::get('mail.batchemail_api_token');
        $test_mode= \Config::get('mail.test_mode');
        $test_email= \Config::get('mail.batch_test_email');
        $mail_from= \Config::get('mail.from_email');
        
        if(isset($batchmail_api_token) && empty($batchmail_api_token)){
          return res_msg('Batch email api credential is missing.', 403);
        }else{
          $postmark_client=new PostmarkClient($batchmail_api_token);
        }

        $batch_email = model('BatchEmail')::find($req->id);

        $mail_array=[];
        $data_array=[];
        $batch_email_id=$req->id;
        $subject=$batch_email->subject;

        
        $mail_view=new \App\Mail\Admin\SalesAdminCampaignEmail($batch_email);
        
        
        foreach ($emails as $key => $value) {
          
          if ($test_mode == 'false') {
            $html_body=$mail_view->with([
              'to_email'=>$value['email']
            ])->render();

            array_push($mail_array, [
              'To'=>$value['email'],
              'Subject'=>$subject,
              'HtmlBody'=>$html_body,
              'From'=>$mail_from,
              'MessageStream'=>'batch-email'
            ]);

          }else{
            $html_body=$mail_view->with([
              'to_email'=>$test_email
            ])->render();

            array_push($mail_array, [
              'To'=>$test_email,
              'Subject'=>$subject,
              'HtmlBody'=>$html_body,
              'From'=>$mail_from,
              'MessageStream'=>'batch-email'
            ]);
          }
        }

        $collect_mail_array=collect($mail_array);

        foreach($collect_mail_array->chunk(400) as $chunk){
          $postmark_client->sendEmailBatch($chunk->toArray());
        }

        DB::table('batch_email_receivers')->insert($emails);

        model('BatchEmail')::where('id', $req->id)->update([
          'total_receiver'=> count($emails),
          'sent_at'=>$date_time
        ]);

        $source_model="App\Models\Agent";

        $emails = [];

        return res_msg('Batch email sent to all selected receivers.',200,[]);

      }else{

        if (!empty($emails) && count($emails) != 0) {
          DB::table('batch_email_receivers')->insert($emails);
          model('BatchEmail')::where('id', $req->id)->update([
            'total_receiver'=> count($emails),
            'draft_at'=>$date_time
          ]);
          $emails = [];
        }
  
        return res_msg('Batch email has been draft successfully',200,[]);
      }


    }elseif($name == "check_coupon"){
      $validator=\Validator::make($req->all(), [
          'coupon'=>'required'
      ]);

      if($validator->fails()){
          
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);

      }

      $coupon = model('Coupon')::where('code', $req->coupon)->where('status',1)->first();

      $cr_date = date("d");

      $company_package = model('CompanyPackage')::with('package')
      ->where('company_id',$req->company_id)
      ->where('package_id',1)
      ->first();

      // return $company_package->package->num_of_user;

      if ($coupon && $coupon->id == 8) {
        $currentDateTime = Carbon::now();
        $newDateTime = Carbon::now()->addDay(15)->toDateString();

        model('Company')::where('id', $req->company_id)->update([
          'expired_date'=>$newDateTime,
          'membership'=> 1,
          'package_id'=>1,
          'is_trial'=> 1
        ]);

        if ($cr_date > 15) {
          $get_month = date("m", strtotime($newDateTime));

          model('CompanyPackage')::create([
            'company_id'=>$req->company_id,
            'coupon_id'=>$coupon->id,
            'name'=>'Trial',
            'package_id'=>1,
            'num_of_user'=>$company_package->package->num_of_user,
            'num_of_email'=>$company_package->package->num_of_email,
            'expired_date'=>$newDateTime,
            'billing_month'=> date("m"),
            'billing_year'=> date("Y"),
            'added_by'=> 1
          ]);

          model('CompanyPackage')::create([
            'company_id'=>$req->company_id,
            'coupon_id'=>$coupon->id,
            'name'=>'Trial',
            'package_id'=>1,
            'num_of_user'=>$company_package->package->num_of_user,
            'num_of_email'=>$company_package->package->num_of_email,
            'expired_date'=>$newDateTime,
            'billing_month'=> $get_month,
            'billing_year'=> date("Y"),
            'added_by'=> 1
          ]);
        }else{
          model('CompanyPackage')::create([
            'company_id'=>$req->company_id,
            'coupon_id'=>$coupon->id,
            'name'=>'Trial',
            'package_id'=>1,
            'num_of_user'=>$company_package->package->num_of_user,
            'num_of_email'=>$company_package->package->num_of_email,
            'expired_date'=>$newDateTime,
            'billing_month'=> date("m"),
            'billing_year'=> date("Y"),
            'added_by'=> 1
          ]);
        }

      }elseif($coupon && $coupon->id == 9){
        $newDateTime = Carbon::now()->addDay(30);

        model('Company')::where('id', $req->company_id)->update([
          'expired_date'=>$newDateTime,
          'membership'=> 1,
          'package_id'=>1
        ]);

        
        $get_month = date("m", strtotime($newDateTime));

        model('CompanyPackage')::create([
          'company_id'=>$req->company_id,
          'coupon_id'=>$coupon->id,
          'name'=>'Trial',
          'package_id'=>1,
          'num_of_user'=>$company_package->package->num_of_user,
          'num_of_email'=>$company_package->package->num_of_email,
          'expired_date'=>$newDateTime,
          'billing_month'=> date("m"),
          'billing_year'=> date("Y"),
          'added_by'=> 1
        ]);

        model('CompanyPackage')::create([
          'company_id'=>$req->company_id,
          'coupon_id'=>$coupon->id,
          'name'=>'Trial',
          'package_id'=>1,
          'num_of_user'=>$company_package->package->num_of_user,
          'num_of_email'=>$company_package->package->num_of_email,
          'expired_date'=>$newDateTime,
          'billing_month'=> $get_month,
          'billing_year'=> date("Y"),
          'added_by'=> 1
        ]);
        

      }

      return res_msg('Trial Duration Updated Successfully',200,[]);


    }elseif($name=="add_token"){ 
      
      // info($req->all);

      $validator=\Validator::make($req->all(), [ 
          'problem_area_id'=>'required' 
      ]);

      if($validator->fails()){ 
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422); 
      }

      $ticket_data = model('ManageTicket')::create([ 
          'problem_area_id'      => $req->problem_area_id,
          'child_problem_area_id'=> $req->child_problem_area_id,
          'description'          => $req->description,
          'creator_admin_id'     => $auth_admin->id, 
          'company_id'           => $auth_admin->franchise_id,
          'ticket_number'        => ticketNoGenerate(),
          'source_url'           => $req->current_url,
          'status'               => 'open',
          'priority'             => 4   // default Low = 4;
       ]);

        

      foreach($req->attachment as $file) {

          if($file instanceof \Illuminate\Http\UploadedFile){
              upload_aws_media($file, [ 
               'model' =>get_class($ticket_data),
               'model_id'=>$ticket_data->id
              ]); 
          } 
      } 

      // Tag CRM default set in agent section
      $tag = new \App\Models\TicketTag;
      $tag->ticket_id  = $ticket_data->id;
      $tag->t_tag_id   = 4;
      $tag->created_by = $auth_admin->id;;
      $tag->save();


      $operation=new \App\Models\AdminCrudOperation;
      $operation->module_type ='Ticket';
      $summary     ='created the token #'.$ticket_data->ticket_number;

      $operation->summary     = $summary;
      $operation->action_type ='created';
      $operation->module_id   = $ticket_data->id; 
      $operation->user_id     = $auth_admin->id;;
      $operation->creator_type= 'admin';
      $operation->save();

      $userToNotify = model('Admin')::where('is_supervisor',1)->get();

      if (count($userToNotify)>0) {
          foreach ($userToNotify as $key => $user) {
              \Notification::send($user, new \App\Notifications\TicketNotification($ticket_data,"Open",$applyuser));
          }
      } 


      // $notification_creator_mail=new \App\Mail\ApplyuserSupportIssueCreation($ticket_data);

      // $notify_admin_email=new \App\Mail\ApplyuserSupportIssueCreation($ticket_data, ['apply_admin'=>TRUE]);

      // try{ 

      //     if(count($userToNotify)>0){
      //         foreach ($userToNotify as  $supervisor) {

      //             $notification_mail=new \App\Mail\AppllyuserToAllSupervisorCreation($ticket_data, ['supervisor'=>$supervisor]); 

      //              \Mail::to(
      //                 $supervisor->email
      //             )->queue($notification_mail);
                 
      //         }
      //     }

      //     // Creator 
      //     if($applyuser->email){

      //         \Mail::to(
      //             $applyuser->email
      //         )->queue($notification_creator_mail);  

      //     }

      //     if(isset($notify_admin_email->apply_admin) && $applyuser->id !=$notify_admin_email->apply_admin->id){

      //         \Mail::to(
      //             $notify_admin_email->apply_admin->email
      //         )->queue($notify_admin_email); 

      //     }

      // }catch(\Exception $ex){

      //     info($ex->getMessage());

      // }
      
      //return ['msg'=> '#'.$ticket_data->ticket_number.' '.'token created Successfully!.'];
      return res_msg('#'.$ticket_data->ticket_number.' '.'token created Successfully!.', 200);
    }elseif($name == 'change_company_preference_status'){

      $validator=\Validator::make($req->all(), [ 
          'company_id'=>'required',
          'apply_preference_status'=>'required'
      ]);

      if($validator->fails()){ 
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422); 
      }

      if($req->apply_preference_status == 2){
        $expired_date = \Carbon\Carbon::yesterday()->format('Y-m-d');
        model('Company')::where('id', $req->company_id)->update([
          'apply_preference_status'=>$req->apply_preference_status,
          'has_sams_apply'=> 1,
          // 'expired_date'=> date('d.m.Y',strtotime("-1 days"))
          'expired_date'=> $expired_date,
        ]);
      }elseif($req->apply_preference_status == 3){
        model('Company')::where('id', $req->company_id)->update([
          'apply_preference_status'=>$req->apply_preference_status,
          'has_sams_apply'=> 1
        ]);
      }else{
        model('Company')::where('id', $req->company_id)->update([
          'apply_preference_status'=>$req->apply_preference_status
        ]);
      }

      model('InitialSetupStatus')::where('company_id', $req->company_id)->update([
        'apply_preference_setup_status'=>$req->apply_preference_status
      ]);

      return res_msg('Status updated successfully!.', 200);

    }elseif($name == "update_user_data"){

      $validator=\Validator::make($req->all(), [ 
          'agent_id'=>'required',
          'role_id'=>'required',
          'company_id'=>'required'
      ]);

      if($validator->fails()){ 
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422); 
      }

      // return $req->all();

      model('AgentRole')::where('agent_id', $req->agent_id)->update([
        'role_id'=> $req->role_id
      ]);

      model('Agent')::where(['company_id'=> $req->company_id, 'primary'=>1])->update([
        'primary'=> 0
      ]);

      model('Agent')::where('id', $req->agent_id)->update([
        'primary'=> $req->is_primary == 'true' ? 1 : 0
      ]);

      return res_msg('User updated successfully!.', 200);
    }elseif($name=='company_roles_create'){
        $validator = \Validator::make($req->all(), [
          'role_name'=>'required',
          'permissions'=>'required|array'
        ]);

        if($validator->fails()) {
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
        }

        // return $req->all();

        
        if (empty($req->role_id)) {
          
          $role = new \App\Models\Role;
          $role->name = $req->role_name;
          $role->guard_name = 'agent';
          $role->company_id = $req->company_id;
          $role->save();
  
          $company_roles = new \App\Models\CompanyRole;
          $company_roles->company_id = $req->company_id;
          $company_roles->role_id = $role->id;
          $company_roles->save();
          
        }else{
          $role = model('Role')::find($req->role_id);
  
          if($req->company_id !=$role->company_id){
              return response(['msg'=>'Invalid role infomation!.'], 403);
          }
          $role->name = $req->role_name;
          $role->update();
  
          \DB::table("role_has_permissions")->where("role_has_permissions.role_id",$req->role_id)->delete();
        }
        
        if(count($req->input('permissions')) > 0){
            foreach ($req->input('permissions') as $key => $value) {
                $role->givePermissionTo($value);
            }
        }
        

      return response(['msg'=>'Role created successfully.']);
    }elseif($name == "change_agent_role_status"){

        $company_roles = model('CompanyRole')::where('company_id',$req->company_id)->where('role_id',$req->role_id)->first();
        if (empty($company_roles)) {
            $company_roles = new \App\Models\CompanyRole;
            $company_roles->company_id = $req->company_id;
            $company_roles->role_id = $req->role_id;
            $company_roles->save();
        }else{
          $company_roles->delete(); 
        }
        return res_msg('Status change successfully', 200, []);
    }elseif($name == "store_company_white_labling"){

      $validator = \Validator::make($req->all(), [
        'q_form_url'=>'nullable|url',
        'subagent_portal_url'=>'nullable|url',
        'student_url'=>'nullable|url', 
        'student_event_reg_url'=>'nullable|url', 
        'event_delegate_url'=>'nullable|url', 
      ]);

      if($validator->fails()) {
          $errors=$validator->errors()->all();
          return response(['msg'=>$errors[0]], 422);
      }

      $lebling = model('CompanyWhiteLabelling')::where('company_id', $req->company_id)->first();

      if($lebling){
        $msg = "Whitelabelling url updated successfully!";
      }else{
        $lebling = new \App\Models\CompanyWhiteLabelling;
        $msg = "Whitelabelling url added successfully!";
      }

      $lebling->company_id = $req->company_id;
      $lebling->q_form_url = rtrim($req->q_form_url,"/");
      $lebling->subagent_portal_url = rtrim($req->subagent_portal_url,"/");
      $lebling->student_portal_url = rtrim($req->student_url,"/"); 
      $lebling->student_event_reg_url = rtrim($req->student_event_reg_url,"/"); 
      $lebling->event_delegate_url = rtrim($req->event_delegate_url,"/"); 
      $lebling->creator_id = $auth_admin->id;
      $lebling->created_at = date('Y-m-d H:i:s');
      $lebling->save();

      return res_msg($msg, 200);

    }elseif($name == "delete_user"){
      $agent = model('Agent')::where('id', $req->id)->first();


      if(empty($agent)) {
        return res_msg('Invalid user information', 403);
      }
      $remarks = '';

      if($agent != NULL){
        $remarks = 'This user '.$agent->email.' has been deleted by '.$auth_admin->name;
      }


      \DB::beginTransaction();
      try {
        $company_remarks = new \App\Models\CompanyRemarks;
        $company_remarks->remarks=$remarks;
  
        $company_remarks->pin_status = 0;
  
        $company_remarks->company_id=$req->company_id;
        $company_remarks->admin_id=$auth_admin->id;
        $company_remarks->editable = 0;
        $company_remarks->save();

        // $agent->email =  $agent->email . '--deleted-' . uniqid(); 
        $agent->update(); 
        // $agent->delete();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Remarks';
        $operation->summary     ='create remarks';
        $operation->action_type ='add';
        $operation->module_id   = $req->company_id; 
        $operation->user_id     = $auth_admin->id;
        $operation->save();

        \DB::commit();
  
        return res_msg('User deleted successfully', 200, []);

      } catch (\Exception $e) {
          \DB::rollback();

          info($e);
      }

    }elseif($name == "drip_email_template_status_change"){
        $validator = \Validator::make($req->all(), [
            'batch_email_id' => 'required'
        ]);

        if ($validator->fails()) {

            $errors = $validator->errors()->all();
            return response(['msg' => $errors[0]], 422);
        }

        $batch_email = model('DripEmailTemplate')::find($req->batch_email_id);

        model('DripEmailTemplateSection')::where('template_id',$req->batch_email_id)->update([
            'status'=> $req->status
        ]);

        $batch_email->status = $req->status;
        $batch_email->update();

        return res_msg('Email template status updated successfully!.');
    }

		return response(['msg'=>'Name argument not specified.'], 403);

	}

}
