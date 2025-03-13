<?php

namespace App\Services;

use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Auth;
use OpenSpout\Common\Entity\Style\Style;
use Maatwebsite\Excel\Facades\Excel;
class ExcelDownloadService
{
    public function download_trial($req){

        $user_type = Auth::guard('admin')->user()->type;
        $incomplete_values = model('InitialSetupStatus')::whereNull('overall_setup_status')->pluck('company_id')->toArray();
        $unverified_agents = model('Agent')::where('primary',1)->where('verified',0)->pluck('company_id')->toArray();
        $added_in_initial_config= model('InitialSetupStatus')::pluck('company_id')->toArray();
        $missing_ids = model('Company')::whereNotIn('id',$added_in_initial_config)->pluck('id')->toArray();
        $excludes_com_ids = array_merge($incomplete_values,$unverified_agents,$missing_ids); 

        $member_list =model('Company')::whereNull('deleted_at')->whereDate('expired_date', '>=', now())
            ->where('company_type',0)
            ->orderBy('id','DESC')
            ->where('is_trial', 1)
            ->where(function($query){
                $query->whereIn('apply_preference_status', [1,3])
                    ->orWhereNull('apply_preference_status'); 
                })
            ->where(function($query) use ($excludes_com_ids){
                $query->whereNotIn('id',$excludes_com_ids);
                $query->whereNotIn('membership',[2,3,6]);
            }); 

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
    
            $franchise = model('FranchiseCompany')::where(
                    'status',1
                )->orderBy(
                    'name'
                )->pluck('name','id');

        }elseif($user_type==2){

            $franchise = model('FranchiseCompany')::where(
                    'status',1
                )->where(
                    'country_id', Auth::guard('admin')->user()->assigned_country
                )->orderBy(
                    'name'
                )->pluck('name','id');

            $franchise_id = Auth::guard('admin')->user()->franchise_id;

            $member_list = $member_list->where('country_id',Auth::guard('admin')->user()->assigned_country);
        
        }else{
           
            $member_list=$member_list->where('supervisor_id',Auth::guard('admin')->user()->id);

            $franchise = model('FranchiseCompany')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id');
        }

        $req->flash();

        if($req->client_name){

            $member_list->where('name', 'like', "%{$req->client_name}%"); 

        }

        if($req->email){
            $agent= model('Agent')::where('email', $req->email)->where('primary', 1)->first();
            // $member_list->where('business_email', $req->email); 
            $member_list->where('id',$agent->company_id); 
        }



        if($req->country){

            $member_list->where('country_id', $req->country);
            
        }

        if($req->preference){
            if($req->preference==2)
                $member_list->where('has_sams_apply', 0);
                else  
            $member_list->where('has_sams_apply', 1);
            
        }


        if($req->package){

            $member_list->where('package_id', $req->package);
            
        }

        if($req->franchise){

            $member_list->where('franchise_id', $req->franchise);
            
        } 

        if($req->expired_date && $req->expired_date_to){

            $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date))
                        ->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to)); 
        }
        if($req->expired_date){
           $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date)); 

        }

        if($req->expired_date_to){
           $member_list->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status =='Yes'){ 
            $member_list->whereDate('expired_date', '<',Carbon::today()->toDateString());
        }

        if($req->expired_date_status =='No'){ 
            $member_list->whereDate('expired_date', '>',Carbon::today()->toDateString());
        }


        if($req->email_verified)
        { 

            if($req->email_verified =="verified"){
                $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',1)->pluck('company_id'); 
            }else {
                    $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',0)->pluck('company_id'); 
                }

        $member_list->whereIn('id',$agent_company_ids);
           
        } 

        if($req->invoice){ 

            if($req->invoice=="Missing"){

                $paid_company_ids=model('SamsInvoice')::pluck('company_id'); 

                $member_list->whereNotIn('id',$paid_company_ids);

            }else{
                $paid_company_ids= model('SamsInvoice')::where('payment_status',$req->invoice)->pluck('company_id');

                $member_list->whereIn('id',$paid_company_ids)->whereDate('expired_date','>',now()->toDateString())->where('is_trial',0); 
            } 
            
        } 

        $list=$member_list->paginate(50);
        
        $data = [];

        foreach ($list as $key => $value) {
            if(cn($value, 'setup_status.overall_setup_status', NULL)==NULL){
                $setup_status ='Overall Setup Status : No';
            }

            if($value->has_training){
              $has_training = 'Training Conducted : Yes'; 
            }  

            if($value->city && $value->company_country->name){ 
                $country_name =$value->company_country->name;
            }

            $trail = 'Trial';

            if(cn($value, 'setup_status.apply_preference_setup_status', NULL)){
                $apply_pref_status=cn($value, 'setup_status.apply_preference_setup_status', NULL);

                if($apply_pref_status==1 || $apply_pref_status==3){
                    $apply_pref_status ="D";
                }
            } 

            $agent= model('Agent')::where('company_id', $value->id)->where('primary', 1)->first();

            $director_contacts = '';

            if ($value->primary_user?->id) {
                $director_contacts = model('AgentInformation')::where(
                    'agent_id', $value->primary_user->id
                )->first()->contact;
            }

            if($value->is_trial ==1){
                $trail = 'Trial';
            }else{
                $trail = cn($value,'package.name'); 
            }

            $obj=[
                'contact_name' => $value->primary_user?->name,
                'contact_email' => $value->primary_user?->email,
                'contact_phone' => $director_contacts,
                'status'=>$value->priority,
                // 'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
                'company_name' =>$value->name,
                'country' => $country_name,
                'capital' => $value->company_country?->capital,
                'city' =>$value->city,
                'start_date' =>$value->created_at->format('d M Y'),
                // 'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.count($value->agents)."\r\n".'Destination :'.count($value->market_countries), 
                'tot_office' =>count($value->offices), 
                'tot_user' =>count($value->agents), 
                'tot_active_user' =>count($value->active_user), 
                'tot_destination' =>count($value->market_countries), 
                'package'=>$trail, 
                'apply_pref_status'=>'C'.' '.$apply_pref_status,  
                'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
                'sams_apply' => $value->franchise->name,  
                'paid_amount' => $value->company_package_current?->price
           ];

        //     $obj=[
        //         'status'=>$value->priority,
        //         'company_info' =>$value->name,
        //         'setup_status' =>$setup_status,
        //         'has_training' =>$has_training,
        //         'city' =>$value->city,
        //         'created_at' =>$value->created_at->format('d M Y'),
        //         'payment_status' =>$value->company_paid_invoice_last->payment_status,
        //         'total_office' =>count($value->offices), 
        //         'total_user' =>cn($value,'company_package_current.num_of_user',0),
        //         'total_market_country' =>count($value->market_countries), 
        //         'package'=>$trail, 
        //         'apply_pref_status'=>'C'.' '.$apply_pref_status,  
        //         'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
        //         'sams_apply' => $value->franchise->name, 
        //         'email'=> $agent->email,
        //         'phone_no'=> $value->business_contact,
        //    ];

           array_push($data, $obj);
            

        }

        return Excel::download(new \App\Exports\TrialSubscriberExport($data), "trial-subscriber.xlsx");
        
    }

    public function download_paid($req){

        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
            $member_list =model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last')->whereNull('deleted_at')->where('company_type',0)->whereIn('membership', [2,3,6])->orderBy('id','DESC')->where('is_trial',0)->where('is_exclusive',0)->whereDate('expired_date', '>=',Carbon::now());

        }elseif($user_type==2){

            $member_list =model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last')
            ->whereNull('deleted_at')
            ->where('country_id', Auth::guard('admin')->user()->assigned_country)
            ->orderBy('created_at','DESC')
            ->where('is_trial',0)
            ->where('is_exclusive',0)
            ->whereIn('membership', [2,3,6])
            ->whereDate('expired_date', '>=',Carbon::now());
        
        }else{
           
            $member_list=model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last')->whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->orderBy('created_at','DESC')->whereIn('id', $paid_values);

        }

        $req->flash();

        if($req->client_name){

            $member_list->where('name', 'like', "%{$req->client_name}%"); 

        }


        if($req->country){

            $member_list->where('country_id', $req->country);
            
        }

        if($req->preference){
            if($req->preference==2)
                $member_list->where('has_sams_apply', 0);
                else  
            $member_list->where('has_sams_apply', 1);
            
        }


        if($req->package){

            $member_list->where('package_id', $req->package);
            
        }

        if($req->franchise){

            $member_list->where('franchise_id', $req->franchise);
            
        } 

        if($req->expired_date && $req->expired_date_to){

            $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date))
                        ->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to)); 
        }
        if($req->expired_date){
           $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date)); 

        }

        if($req->expired_date_to){
           $member_list->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status =='Yes'){ 
            $member_list->whereDate('expired_date', '<',Carbon::today()->toDateString());
        }

        if($req->expired_date_status =='No'){ 
            $member_list->whereDate('expired_date', '>',Carbon::today()->toDateString());
        }

        if($req->email){
            $agent= model('Agent')::where('email', $req->email)->where('primary', 1)->first();
            // $member_list->where('business_email', $req->email); 
            $member_list->where('id',$agent->company_id); 
        }


        if($req->email_verified){ 

         
            if($req->email_verified =="verified")

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',1)->pluck('company_id'); 
            else 

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',0)->pluck('company_id'); 
            
            $member_list->whereIn('id',$agent_company_ids);
           
        } 
        if($req->invoice){ 

            if($req->invoice=="Missing"){

                $paid_company_ids=model('SamsInvoice')::pluck('company_id'); 

                $member_list->whereNotIn('id',$paid_company_ids);

            }else{
                $paid_company_ids= model('SamsInvoice')::where('payment_status',$req->invoice)->pluck('company_id');

                $member_list->whereIn('id',$paid_company_ids)->whereDate('expired_date','>',now()->toDateString())->where('is_trial',0); 
            } 
            
        } 

        $list=$member_list->paginate(50);

        $data=[]; 

        foreach ($list as $key => $value) {   
            if(cn($value, 'setup_status.overall_setup_status', NULL)==NULL){
                $setup_status ='Overall Setup Status : No';
            }

            if($value->has_training){
              $has_training = 'Training Conducted : Yes'; 
            }  

            if($value->city && $value->company_country->name){ 
                $country_name =$value->company_country->name;
            }

            if(cn($value, 'setup_status.apply_preference_setup_status', NULL)){
                $apply_pref_status=cn($value, 'setup_status.apply_preference_setup_status', NULL);

                if($apply_pref_status==1 || $apply_pref_status==3){
                    $apply_pref_status ="D";
                }
            } 

            $agent= model('Agent')::where('company_id', $value->id)->where('primary', 1)->first();

            $director_contacts = '';

            if ($value->primary_user?->id) {
                $director_contacts = model('AgentInformation')::where(
                    'agent_id', $value->primary_user->id
                )->first()->contact;
            }

            if($value->is_trial ==1){
                $trail = 'Trial';
            }else{
                $trail = cn($value,'package.name'); 
            }

            $data[]=[
                'contact_name' => $value->primary_user?->name,
                'contact_email' => $value->primary_user?->email,
                'contact_phone' => $director_contacts,
                'status'=>$value->priority,
                // 'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
                'company_name' =>$value->name,
                'country' => $country_name,
                'capital' => $value->company_country?->capital,
                'city' =>$value->city,
                'start_date' =>$value->created_at->format('d M Y'),
                // 'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.count($value->agents)."\r\n".'Destination :'.count($value->market_countries), 
                'tot_office' =>count($value->offices), 
                'tot_user' =>count($value->agents), 
                'tot_active_user' =>count($value->active_user), 
                'tot_destination' =>count($value->market_countries), 
                'package'=>$trail, 
                'apply_pref_status'=>'C'.' '.$apply_pref_status,  
                'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
                'sams_apply' => $value->franchise->name,  
                'paid_amount' => $value->company_package_current?->price
           ];

        //     $data[]=[
        //         'status'=>$value->priority,
        //         'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
        //         'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.cn($value,'company_package_current.num_of_user',0)."\r\n".'Destination :'.count($value->market_countries), 
        //         'package'=>'Paid', 
        //         'apply_pref_status'=>'C'.' '.$apply_pref_status,  
        //         'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
        //         'sams_apply' => $value->franchise->name, 
        //         'email'=> $agent->email,
        //         'phone_no'=> $value->business_contact,
        //    ];
           
           
        }

        $members = collect($data);

        $header_style = (new Style())->setFontBold();

        $rows_style = (new Style())
            ->setFontSize(15)
            ->setShouldWrapText();

        return (new FastExcel($members))
            ->headerStyle($header_style)
            ->rowsStyle($rows_style)
            ->configureOptionsUsing(function ($writer) { $writer->DEFAULT_COLUMN_WIDTH = 40; })
            ->download('paid-subscriber.xlsx', function ($row) {

                return [
                    'Company Name'      => $row['company_name'],
                    'Contact Name'      => $row['contact_name'],
                    'Email Address'     => $row['contact_email'],
                    'Phone Number'      => $row['contact_phone'], 
                    'Country'           => $row['country'], 
                    'City'              => $row['city'], 
                    'Start Date'        => $row['start_date'], 
                    'Status'            => $row['status'],  
                    'Pacakage'          => $row['package'],  
                    'Office'            => $row['tot_office'],  
                    'Total User'        => $row['tot_user'],  
                    'Active User'       => $row['tot_active_user'],  
                    'Paid Amount'       => $row['paid_amount'],  
                    'Destination'       => $row['tot_destination'],  
                    'Exp Date'          => $row['expired_date'],  
                ];
                                                                        
            // return [
            //     'Client Information' => $row['company_info'],
            //     'Email'=>$row['email'] ?? 'N/A',
            //     'Phone No'=>$row['phone_no'] ?? 'N/A',
            //     'Office Information' => $row['office_info'], 
            //     'Package' => $row['package'], 
            //     'Exp Date' => $row['expired_date'],  
            // ];
        });
    }

    public function download_incomplete($req){
        $incomplete_values = model('InitialSetupStatus')::whereNull('overall_setup_status')->pluck('company_id')->toArray();
        $unverified_agents = model('Agent')::where('primary',1)->where('verified',0)->pluck('company_id')->toArray();
        $added_in_initial_config= model('InitialSetupStatus')::pluck('company_id')->toArray();
        $missing_ids = model('Company')::whereNotIn('id',$added_in_initial_config)->pluck('id')->toArray();
        // $excludes_com_ids = array_merge($incomplete_values,$unverified_agents,$missing_ids);
        $excludes_com_ids = $incomplete_values;


        if(count($excludes_com_ids)){
            $excludes_com_ids = array_unique($excludes_com_ids);
        }

        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
            $member_list =model('Company')::whereNull('deleted_at')
            ->where('company_type',0)
            ->where(function($query){
                $query->whereIn('apply_preference_status', [1,3])
                    ->orWhereNull('apply_preference_status'); 
                })
            ->orderBy('created_at','DESC')
            ->whereIn('id', $excludes_com_ids);

        }elseif($user_type==2){

            $member_list =model('Company')::whereNull('deleted_at')
                ->where('country_id', Auth::guard('admin')->user()->assigned_country)
                ->orderBy('created_at','DESC')
                ->where(function($query){
                    $query->whereIn('apply_preference_status', [1,3])
                        ->orWhereNull('apply_preference_status'); 
                    })
                ->whereIn('id', $excludes_com_ids);
        
        }else{
           
            $member_list=model('Company')::whereNull('deleted_at')
                ->where('company_type',0)
                ->where(function($query){
                    $query->whereIn('apply_preference_status', [1,3])
                        ->orWhereNull('apply_preference_status'); 
                    })
                ->where('supervisor_id',Auth::guard('admin')->user()->id)
                ->orderBy('created_at','DESC')
                ->whereIn('id', $excludes_com_ids);
        }

        $req->flash();

        if($req->client_name){

            $member_list->where('name', 'like', "%{$req->client_name}%"); 

        }


        if($req->country){

            $member_list->where('country_id', $req->country);
            
        }

        if($req->preference){
            if($req->preference==2)
                $member_list->where('has_sams_apply', 0);
                else  
            $member_list->where('has_sams_apply', 1);
            
        }


        if($req->package){

            $member_list->where('package_id', $req->package);
            
        }

        if($req->franchise){

            $member_list->where('franchise_id', $req->franchise);
            
        } 

        if($req->expired_date && $req->expired_date_to){

            $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date))
                        ->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to)); 
        }
        if($req->expired_date){
           $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date)); 

        }

        if($req->expired_date_to){
           $member_list->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status =='Yes'){ 
            $member_list->whereDate('expired_date', '<',Carbon::today()->toDateString());
        }

        if($req->expired_date_status =='No'){ 
            $member_list->whereDate('expired_date', '>',Carbon::today()->toDateString());
        }

        if($req->email){
            $agent= model('Agent')::where('email', $req->email)->where('primary', 1)->first();
            // $member_list->where('business_email', $req->email); 
            $member_list->where('id',$agent->company_id); 
        }


        if($req->email_verified){ 

         
            if($req->email_verified =="verified")

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',1)->pluck('company_id'); 
            else 

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',0)->pluck('company_id'); 
            
            $member_list->whereIn('id',$agent_company_ids);
           
        } 
        if($req->invoice){ 

            if($req->invoice=="Missing"){

                $paid_company_ids=model('SamsInvoice')::pluck('company_id'); 

                $member_list->whereNotIn('id',$paid_company_ids);

            }else{
                $paid_company_ids= model('SamsInvoice')::where('payment_status',$req->invoice)->pluck('company_id');

                $member_list->whereIn('id',$paid_company_ids)->whereDate('expired_date','>',now()->toDateString())->where('is_trial',0); 
            } 
            
        } 

        $list=$member_list->paginate(50);

        $data=[]; 

        foreach ($list as $key => $value) {   
            if(cn($value, 'setup_status.overall_setup_status', NULL)==NULL){
                $setup_status ='Overall Setup Status : No';
            }

            if($value->has_training){
              $has_training = 'Training Conducted : Yes'; 
            }  

            if($value->city && $value->company_country->name){ 
                $country_name =$value->company_country->name;
            }

            if(cn($value, 'setup_status.apply_preference_setup_status', NULL)){
                $apply_pref_status=cn($value, 'setup_status.apply_preference_setup_status', NULL);

                if($apply_pref_status==1 || $apply_pref_status==3){
                    $apply_pref_status ="D";
                }
            } 

            $agent= model('Agent')::where('company_id', $value->id)->where('primary', 1)->first();

            $director_contacts = '';

            if ($value->primary_user?->id) {
                $director_contacts = model('AgentInformation')::where(
                    'agent_id', $value->primary_user->id
                )->first()->contact;
            }

            if($value->is_trial ==1){
                $trail = 'Trial';
            }else{
                $trail = cn($value,'package.name'); 
            }

            $data[]=[
                'contact_name' => $value->primary_user?->name,
                'contact_email' => $value->primary_user?->email,
                'contact_phone' => $director_contacts,
                'status'=>$value->priority,
                // 'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
                'company_name' =>$value->name,
                'country' => $country_name,
                'capital' => $value->company_country?->capital,
                'city' =>$value->city,
                'start_date' =>$value->created_at->format('d M Y'),
                // 'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.count($value->agents)."\r\n".'Destination :'.count($value->market_countries), 
                'tot_office' =>count($value->offices), 
                'tot_user' =>count($value->agents), 
                'tot_active_user' =>count($value->active_user), 
                'tot_destination' =>count($value->market_countries), 
                'package'=>$trail, 
                'apply_pref_status'=>'C'.' '.$apply_pref_status,  
                'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
                'sams_apply' => $value->franchise->name,  
                'paid_amount' => $value->company_package_current?->price
           ];

        //     $data[]=[
        //         'status'=>$value->priority,
        //         'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
        //         'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.cn($value,'company_package_current.num_of_user',0)."\r\n".'Destination :'.count($value->market_countries), 
        //         'package'=>'Paid', 
        //         'apply_pref_status'=>'C'.' '.$apply_pref_status,  
        //         'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
        //         'sams_apply' => $value->franchise->name, 
        //         'email'=> $agent->email,
        //         'phone_no'=> $value->business_contact,
        //    ];
           
        }

        $members = collect($data);

        $header_style = (new Style())->setFontBold();

        $rows_style = (new Style())
            ->setFontSize(15)
            ->setShouldWrapText();

        return (new FastExcel($members))
            ->headerStyle($header_style)
            ->rowsStyle($rows_style)
            ->configureOptionsUsing(function ($writer) { $writer->DEFAULT_COLUMN_WIDTH = 40; })
            ->download('incomplete-subscriber.xlsx', function ($row) {


                return [
                    'Company Name'      => $row['company_name'],
                    'Contact Name'      => $row['contact_name'],
                    'Email Address'     => $row['contact_email'],
                    'Phone Number'      => $row['contact_phone'], 
                    'Country'           => $row['country'], 
                    'City'              => $row['city'], 
                    'Start Date'        => $row['start_date'], 
                    'Status'            => $row['status'],  
                    'Pacakage'          => $row['package'],  
                    'Office'            => $row['tot_office'],  
                    'Total User'        => $row['tot_user'],  
                    'Active User'       => $row['tot_active_user'],  
                    'Paid Amount'       => $row['paid_amount'],  
                    'Destination'       => $row['tot_destination'],  
                    'Exp Date'          => $row['expired_date'],  
                ];
                                                                        
            // return [
            //     'Client Information' => $row['company_info'],
            //     'Email'=>$row['email'] ?? 'N/A',
            //     'Phone No'=>$row['phone_no'] ?? 'N/A',
            //     'Office Information' => $row['office_info'], 
            //     'Package' => $row['package'], 
            //     'Exp Date' => $row['expired_date'],  
            // ];
        });
    }

    public function expired($req){
        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
            $member_list =model('Company')::
            whereNull('deleted_at')
            ->where('company_type',0)
            ->orderBy('id','DESC')
            ->where(function($query){
                $query->whereIn('apply_preference_status', [1,3])
                    ->orWhereNull('apply_preference_status'); 
                })->whereDate('expired_date', '<', now());
        
        }elseif($user_type==2){

            $member_list =model('Company')::whereNull('deleted_at')
                ->where('country_id', Auth::guard('admin')->user()->assigned_country)
                ->where(function($query){
                    $query->whereIn('apply_preference_status', [1,3])
                        ->orWhereNull('apply_preference_status'); 
                    })
                ->orderBy('created_at','DESC')
                ->whereDate('expired_date', '<', now());
        
        }else{
           
            $member_list=model('Company')::whereNull('deleted_at')
                ->where('company_type',0)
                ->where(function($query){
                    $query->whereIn('apply_preference_status', [1,3])
                        ->orWhereNull('apply_preference_status'); 
                    })
                ->where('supervisor_id',Auth::guard('admin')->user()->id)
                ->whereDate('expired_date', '<', now())
                ->orderBy('created_at','DESC');
        }

        $req->flash();

        if($req->client_name){

            $member_list->where('name', 'like', "%{$req->client_name}%"); 

        }


        if($req->country){

            $member_list->where('country_id', $req->country);
            
        }

        if($req->preference){
            if($req->preference==2)
                $member_list->where('has_sams_apply', 0);
                else  
            $member_list->where('has_sams_apply', 1);
            
        }


        if($req->package){

            $member_list->where('package_id', $req->package);
            
        }

        if($req->franchise){

            $member_list->where('franchise_id', $req->franchise);
            
        } 

        if($req->expired_date && $req->expired_date_to){

            $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date))
                        ->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to)); 
        }
        if($req->expired_date){
           $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date)); 

        }

        if($req->expired_date_to){
           $member_list->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status =='Yes'){ 
            $member_list->whereDate('expired_date', '<',Carbon::today()->toDateString());
        }

        if($req->expired_date_status =='No'){ 
            $member_list->whereDate('expired_date', '>',Carbon::today()->toDateString());
        }

        if($req->email){
            $agent= model('Agent')::where('email', $req->email)->where('primary', 1)->first();
            // $member_list->where('business_email', $req->email); 
            $member_list->where('id',$agent->company_id); 
        }


        if($req->email_verified){ 

         
            if($req->email_verified =="verified")

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',1)->pluck('company_id'); 
            else 

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',0)->pluck('company_id'); 
            
            $member_list->whereIn('id',$agent_company_ids);
           
        } 
        if($req->invoice){ 

            if($req->invoice=="Missing"){

                $paid_company_ids=model('SamsInvoice')::pluck('company_id'); 

                $member_list->whereNotIn('id',$paid_company_ids);

            }else{
                $paid_company_ids= model('SamsInvoice')::where('payment_status',$req->invoice)->pluck('company_id');

                $member_list->whereIn('id',$paid_company_ids)->whereDate('expired_date','>',now()->toDateString())->where('is_trial',0); 
            } 
            
        } 

        $list=$member_list->paginate(50);

        $data=[]; 

        foreach ($list as $key => $value) {   
            if(cn($value, 'setup_status.overall_setup_status', NULL)==NULL){
                $setup_status ='Overall Setup Status : No';
            }

            if($value->has_training){
              $has_training = 'Training Conducted : Yes'; 
            }  

            if($value->city && $value->company_country->name){ 
                $country_name =$value->company_country->name;
            }

            if(cn($value, 'setup_status.apply_preference_setup_status', NULL)){
                $apply_pref_status=cn($value, 'setup_status.apply_preference_setup_status', NULL);

                if($apply_pref_status==1 || $apply_pref_status==3){
                    $apply_pref_status ="D";
                }
            } 

            $agent= model('Agent')::where('company_id', $value->id)->where('primary', 1)->first();


            $director_contacts = '';

            if ($value->primary_user?->id) {
                $director_contacts = model('AgentInformation')::where(
                    'agent_id', $value->primary_user->id
                )->first()->contact;
            }

            if($value->is_trial ==1){
                $trail = 'Trial';
            }else{
                $trail = cn($value,'package.name'); 
            }

            $data[]=[
                'contact_name' => $value->primary_user?->name,
                'contact_email' => $value->primary_user?->email,
                'contact_phone' => $director_contacts,
                'status'=>$value->priority,
                // 'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
                'company_name' =>$value->name,
                'country' => $country_name,
                'capital' => $value->company_country?->capital,
                'city' =>$value->city,
                'start_date' =>$value->created_at->format('d M Y'),
                // 'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.count($value->agents)."\r\n".'Destination :'.count($value->market_countries), 
                'tot_office' =>count($value->offices), 
                'tot_user' =>count($value->agents), 
                'tot_active_user' =>count($value->active_user), 
                'tot_destination' =>count($value->market_countries), 
                'package'=>$trail, 
                'apply_pref_status'=>'C'.' '.$apply_pref_status,  
                'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
                'sams_apply' => $value->franchise->name,  
                'paid_amount' => $value->company_package_current?->price
           ];

        //     $data[]=[
        //         'status'=>$value->priority,
        //         'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
        //         'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.cn($value,'company_package_current.num_of_user',0)."\r\n".'Destination :'.count($value->market_countries), 
        //         'package'=>'Paid', 
        //         'apply_pref_status'=>'C'.' '.$apply_pref_status,  
        //         'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
        //         'sams_apply' => $value->franchise->name, 
        //         'email'=> $agent->email,
        //         'phone_no'=> $value->business_contact,
        //    ];
           
        }

        $members = collect($data);

        $header_style = (new Style())->setFontBold();

        $rows_style = (new Style())
            ->setFontSize(15)
            ->setShouldWrapText();

        return (new FastExcel($members))
            ->headerStyle($header_style)
            ->rowsStyle($rows_style)
            ->configureOptionsUsing(function ($writer) { $writer->DEFAULT_COLUMN_WIDTH = 40; })
            ->download('expired-subscriber.xlsx', function ($row) {
                                                                        
            // return [
            //     'Client Information' => $row['company_info'],
            //     'Email'=>$row['email'] ?? 'N/A',
            //     'Phone No'=>$row['phone_no'] ?? 'N/A',
            //     'Office Information' => $row['office_info'], 
            //     'Package' => $row['package'], 
            //     'Exp Date' => $row['expired_date'],  
            // ];

            return [
                'Company Name'      => $row['company_name'],
                'Contact Name'      => $row['contact_name'],
                'Email Address'     => $row['contact_email'],
                'Phone Number'      => $row['contact_phone'], 
                'Country'           => $row['country'], 
                'City'              => $row['city'], 
                'Start Date'        => $row['start_date'], 
                'Status'            => $row['status'],  
                'Pacakage'          => $row['package'],  
                'Office'            => $row['tot_office'],  
                'Total User'        => $row['tot_user'],  
                'Active User'       => $row['tot_active_user'],  
                'Paid Amount'       => $row['paid_amount'],  
                'Destination'       => $row['tot_destination'],  
                'Exp Date'          => $row['expired_date'],  
            ];
        });
    }

    public function all_data($req){
        $user_type = Auth::guard('admin')->user()->type;
        

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){ 

            $member_list =model('Company')::where(function($query){
                $query->whereIn('apply_preference_status', [1,3])
                    ->orWhereNull('apply_preference_status'); 
                })->whereNull('deleted_at')
                    ->where('company_type',0)
                    ->orderBy('id','DESC');

        }elseif($user_type==2){
            $member_list = model('Company')::where(function($query){
                $query->whereIn('apply_preference_status', [1,3])
                    ->orWhereNull('apply_preference_status'); 
                })
                ->where('country_id',Auth::guard('admin')->user()
                ->assigned_country)
                ->orderBy('id','DESC');        
        }else{
           
            $member_list=model('Company')::whereNull('deleted_at')
                ->where('company_type',0)
                ->where(function($query){
                    $query->whereIn('apply_preference_status', [1,3])
                        ->orWhereNull('apply_preference_status'); 
                })
                ->where('supervisor_id',Auth::guard('admin')->user()->id)
                ->orderBy('id','DESC');
        }

        $req->flash();

        if($req->client_name){

            $member_list->where('name', 'like', "%{$req->client_name}%"); 

        }


        if($req->country){

            $member_list->where('country_id', $req->country);
            
        }

        if($req->preference){
            if($req->preference==2)
                $member_list->where('has_sams_apply', 0);
                else  
            $member_list->where('has_sams_apply', 1);
            
        }


        if($req->package){

            $member_list->where('membership', $req->package);
            
        }

        if($req->franchise){

            $member_list->where('franchise_id', $req->franchise);
            
        } 

        if($req->expired_date && $req->expired_date_to){

            $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date))
                        ->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to)); 
        }
        if($req->expired_date){
           $member_list->whereDate('expired_date', '>=',Carbon::parse($req->expired_date)); 

        }

        if($req->expired_date_to){
           $member_list->whereDate('expired_date', '<=',Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status =='Yes'){ 
            $member_list->whereDate('expired_date', '<',Carbon::today()->toDateString());
        }

        if($req->expired_date_status =='No'){ 
            $member_list->whereDate('expired_date', '>',Carbon::today()->toDateString());
        }

        if($req->email){
            $agent= model('Agent')::where('email', $req->email)->where('primary', 1)->first();
            // $member_list->where('business_email', $req->email); 
            $member_list->where('id',$agent->company_id); 
        }


        if($req->email_verified){ 

         
            if($req->email_verified =="verified")

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',1)->pluck('company_id'); 
            else 

            $agent_company_ids =model('Agent')::where('primary',1)->where('status',1)->where('verified',0)->pluck('company_id'); 
            
            $member_list->whereIn('id',$agent_company_ids);
           
        } 
        if($req->invoice){ 

            if($req->invoice=="Missing"){

                $paid_company_ids=model('SamsInvoice')::pluck('company_id'); 

                $member_list->whereNotIn('id',$paid_company_ids);

            }else{
                $paid_company_ids= model('SamsInvoice')::where('payment_status',$req->invoice)->pluck('company_id');

                $member_list->whereIn('id',$paid_company_ids)->whereDate('expired_date','>',now()->toDateString())->where('is_trial',0); 
            } 
            
        } 

        $list=$member_list->paginate(50);

        $data=[]; 

        foreach ($list as $key => $value) {   
            if(cn($value, 'setup_status.overall_setup_status', NULL)==NULL){
                $setup_status ='Overall Setup Status : No';
            }

            if($value->has_training){
              $has_training = 'Training Conducted : Yes'; 
            }  

            if($value->city && $value->company_country->name){ 
                $country_name =$value->company_country->name;
            }

            if(cn($value, 'setup_status.apply_preference_setup_status', NULL)){
                $apply_pref_status=cn($value, 'setup_status.apply_preference_setup_status', NULL);

                if($apply_pref_status==1 || $apply_pref_status==3){
                    $apply_pref_status ="D";
                }
            } 

            $agent= model('Agent')::where('company_id', $value->id)->where('primary', 1)->first();

            $director_contacts = '';

            if ($value->primary_user?->id) {
                $director_contacts = model('AgentInformation')::where(
                    'agent_id', $value->primary_user->id
                )->first()->contact;
            }

            if($value->is_trial ==1){
                $trail = 'Trial';
            }else{
                $trail = cn($value,'package.name'); 
            }

            $data[]=[
                'contact_name' => $value->primary_user?->name,
                'contact_email' => $value->primary_user?->email,
                'contact_phone' => $director_contacts,
                'status'=>$value->priority,
                // 'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
                'company_name' =>$value->name,
                'country' => $country_name,
                'capital' => $value->company_country?->capital,
                'city' =>$value->city,
                'start_date' =>$value->created_at->format('d M Y'),
                // 'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.count($value->agents)."\r\n".'Destination :'.count($value->market_countries), 
                'tot_office' =>count($value->offices), 
                'tot_user' =>count($value->agents), 
                'tot_active_user' =>count($value->active_user), 
                'tot_destination' =>count($value->market_countries), 
                'package'=>$trail, 
                'apply_pref_status'=>'C'.' '.$apply_pref_status,  
                'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
                'sams_apply' => $value->franchise->name,  
                'paid_amount' => $value->company_package_current?->price
           ];

        //     $data[]=[
        //         'status'=>$value->priority,
        //         'company_info' =>$value->name ."\r\n". $setup_status ."\r\n".$has_training ."\r\n". $value->city .','.$country_name."\r\n".$value->created_at->format('d M Y')."\r\n".$value->company_paid_invoice_last->payment_status,
        //         'office_info' =>'Office :'.count($value->offices)."\r\n".'Total Users :'.cn($value,'company_package_current.num_of_user',0)."\r\n".'Destination :'.count($value->market_countries), 
        //         'package'=>'Paid', 
        //         'apply_pref_status'=>'C'.' '.$apply_pref_status,  
        //         'expired_date'=> date('d M Y', strtotime($value->expired_date)), 
        //         'sams_apply' => $value->franchise->name, 
        //         'email'=> $agent->email,
        //         'phone_no'=> $value->business_contact,
        //    ];
           
        }

        $members = collect($data);

        $header_style = (new Style())->setFontBold();

        $rows_style = (new Style())
            ->setFontSize(15)
            ->setShouldWrapText();

        // return (new FastExcel($list))
        //     ->headerStyle($header_style)
        //     ->rowsStyle($rows_style)
        //     ->download('file.xlsx');

        return (new FastExcel($members))
            ->headerStyle($header_style)
            ->rowsStyle($rows_style)
            ->configureOptionsUsing(function ($writer) { $writer->DEFAULT_COLUMN_WIDTH = 40; })
            ->download('all-subscriber.xlsx', function ($row) {
                                                                        
            // return [
            //     'Client Information' => $row['company_info'],
            //     'Email'=>$row['email'] ?? 'N/A',
            //     'Phone No'=>$row['phone_no'] ?? 'N/A',
            //     'Office Information' => $row['office_info'], 
            //     'Package' => $row['package'], 
            //     'Exp Date' => $row['expired_date'],  
            // ];

            return [
                'Company Name'      => $row['company_name'],
                'Contact Name'      => $row['contact_name'],
                'Email Address'     => $row['contact_email'],
                'Phone Number'      => $row['contact_phone'], 
                'Country'           => $row['country'], 
                'City'              => $row['city'], 
                'Start Date'        => $row['start_date'], 
                'Status'            => $row['status'],  
                'Pacakage'          => $row['package'],  
                'Office'            => $row['tot_office'],  
                'Total User'        => $row['tot_user'],  
                'Active User'       => $row['tot_active_user'],  
                'Paid Amount'       => $row['paid_amount'],  
                'Destination'       => $row['tot_destination'],  
                'Exp Date'          => $row['expired_date'],  
            ];
        });
    }
}