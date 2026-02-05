<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Models\Country;
use App\Models\Agent;
use App\Models\Admin;
use App\Models\Office;
use App\Models\Company;
use App\Models\CompanyRemarks;
use App\Models\CompanyComms;
use App\Models\CompanyComsPurpose;
use App\Models\Crm_Channel;
use App\Models\CommsTask;
use App\Models\CompanyTaskType;
use App\Models\CommsTaskActivity;
use App\Models\CommsTaskRemark;
use App\Models\Enrollment;
use App\Models\CrudOperation;
use App\Models\AgentUniversity;
use App\Models\Lead;
use App\Services\ExcelDownloadService;
use Session;
use Carbon\Carbon;

use Illuminate\Support\Facades\Mail;
use Rap2hpoutre\FastExcel\FastExcel;
use Maatwebsite\Excel\Facades\Excel;

class MemberController extends Controller{

    protected $excelDownloadService;

    public function __construct(ExcelDownloadService $excelDownloadService)
    {
        $this->excelDownloadService = $excelDownloadService;
    }

    public function index(Request $req){

        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==113){
        $member_list =model('Company')::where('source','crm')->whereNull('deleted_at')->where('company_type',0)->orderBy('created_at','DESC');
        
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

        $member_list =model('Company')::whereNull('deleted_at')->where('franchise_id',$franchise_id)->orderBy('created_at','DESC');
        
        }else{
           
            $member_list=model('Company')::whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->orderBy('created_at','DESC');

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

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin')
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
        
    }

    public function crm_trial(Request $req){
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

        // $list=$member_list->paginate(50);
        $data= model('Company')::whereNull('deleted_at');

        $list=$data->paginate(50);
        // dd($list);
        $tmp_data = [];
        $login_data = [];

        foreach ($list as $key => $value) {
            
            $tmp_data[$key]['company_id'] = $value['id'];

            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id'])->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();


            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id']);

            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');

            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');


            //login data

            $login_data[$key]['company_id'] = $value['id'];

            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');

            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');

            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);

            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);

            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);

            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);

        }
        

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin'),
            'lead_counter'=>$tmp_data,
            'login_data'=>$login_data
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
    }


    public function crm_all(Request $req){
        $user_type = Auth::guard('admin')->user()->type;
        

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){ 

            $member_list =model('Company')::where(function($query){
                $query->whereIn('apply_preference_status', [1,3])
                    ->orWhereNull('apply_preference_status'); 
                })->whereNull('deleted_at')
                    ->where('company_type',0)
                    ->orderBy('id','DESC');
                    
            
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


        // $data_array = (clone $member_list)->paginate(50);
        
        
        $list=$member_list->paginate(50);

        // return $list;

        $tmp_data = [];
        $login_data = [];

        foreach ($list as $key => $value) {
            
            $tmp_data[$key]['company_id'] = $value['id'];

            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id'])->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, created_at as created_at, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();

            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id']);

            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');

            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');


            //login data

            $login_data[$key]['company_id'] = $value['id'];

            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');

            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');

            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);

            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);

            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);

            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);


        }

        

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin'),
            'lead_counter'=>$tmp_data,
            'login_data'=>$login_data
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
    } 

    // public function expand_all(Request $req)
    // {
    //     $company_ids = model('CompanyExpiryExtensionRequest')::where('status', 'Approved')
    //                     ->pluck('company_id')
    //                     ->unique()
    //                     ->toArray();

    //     if (empty($company_ids)) {
    //         return redirect()->back()->with('error', 'No extension request found');
    //     }

    //     $user_type = Auth::guard('admin')->user()->type;

    //     if (in_array($user_type, [1, 5, 99, 113])) {

    //         $member_list = model('Company')::whereIn('id', $company_ids)
    //             ->where(function ($query) {
    //                 $query->whereIn('apply_preference_status', [1, 3])
    //                     ->orWhereNull('apply_preference_status');
    //             })
    //             ->whereNull('deleted_at')
    //             ->where('company_type', 0)
    //             ->orderBy('id', 'DESC');

    //         $franchise = model('FranchiseCompany')::where('status', 1)
    //                         ->orderBy('name')
    //                         ->pluck('name', 'id');

    //     } elseif ($user_type == 2) {

    //         $member_list = model('Company')::whereIn('id', $company_ids)
    //             ->where('country_id', Auth::guard('admin')->user()->assigned_country)
    //             ->where(function ($query) {
    //                 $query->whereIn('apply_preference_status', [1, 3])
    //                     ->orWhereNull('apply_preference_status');
    //             })
    //             ->orderBy('id', 'DESC');

    //         $franchise = model('FranchiseCompany')::where('status', 1)
    //             ->where('country_id', Auth::guard('admin')->user()->assigned_country)
    //             ->orderBy('name')
    //             ->pluck('name', 'id');

    //     } else {

    //         $member_list = model('Company')::whereIn('id', $company_ids)
    //             ->whereNull('deleted_at')
    //             ->where('company_type', 0)
    //             ->where('supervisor_id', Auth::guard('admin')->user()->id)
    //             ->where(function ($query) {
    //                 $query->whereIn('apply_preference_status', [1, 3])
    //                     ->orWhereNull('apply_preference_status');
    //             })
    //             ->orderBy('id', 'DESC');

    //         $franchise = model('FranchiseCompany')::where('status', 1)
    //             ->orderBy('name')
    //             ->pluck('name', 'id');
    //     }

    //     $list = $member_list->paginate(50);

    //     return view('admin.member.index', [
    //         'page_sl'      => new \App\Helpers\PageSL($list),
    //         'members'      => $list,
    //         'countries'    => model('Country')::orderBy('name')->pluck('name', 'id'),
    //         'package'      => model('Package')::where('status', 1)->orderBy('name')->pluck('name', 'id'),
    //         'franchise'    => $franchise,
    //         'auth_admin'   => auth_user('admin'),
    //         'lead_counter' => [],
    //         'login_data'   => [],
    //     ]);
    // }

    public function trial_expand_history(Request $req)
    {
        $user = Auth::guard('admin')->user();
        $user_type = $user->type;

        // 1️⃣ Base query from extension request table
        $member_list = model('CompanyExpiryExtensionRequest')::query()
            ->where('company_expiry_extension_requests.status', 'Approved')
            ->join('companies', 'companies.id', '=', 'company_expiry_extension_requests.company_id')
             ->select(
                'companies.id as company_id', 
                'companies.name as company_name', 
                'companies.*', 
                'company_expiry_extension_requests.requested_date',
                'company_expiry_extension_requests.expired_date'
            );

        // 2️⃣ Role based restriction
        if ($user_type == 2) {
            $member_list->where('companies.country_id', $user->assigned_country);
        } elseif (!in_array($user_type, [1, 5, 99, 113])) {
            $member_list->where('companies.supervisor_id', $user->id);
        }

        $member_list->whereNull('companies.deleted_at')
            ->where('companies.company_type', 0)
            ->where(function ($q) {
                $q->whereIn('companies.apply_preference_status', [1, 3])
                ->orWhereNull('companies.apply_preference_status');
            });

        /* =======================
        🔍 NEW FILTERS (Extension Table + Company)
        ======================= */

        // 🔹 Company name
        if ($req->client_name) {
            $member_list->where('companies.name', 'like', "%{$req->client_name}%");
        }

        // 🔹 Expired date (company table)
        if ($req->expired_date && $req->expired_date) {
            $member_list->whereDate(
                'company_expiry_extension_requests.expired_date',
                '>=',
                Carbon::parse($req->expired_date)
            )->whereDate(
                'company_expiry_extension_requests.expired_date',
                '<=',
                Carbon::parse($req->expired_date)
            );
        }

         // 🔹 Requested date (extension table)
        if ($req->requested_date && $req->requested_date) {
            $member_list->whereDate(
                'company_expiry_extension_requests.requested_date',
                '>=',
                Carbon::parse($req->requested_date)
            )->whereDate(
                'company_expiry_extension_requests.requested_date',
                '<=',
                Carbon::parse($req->requested_date)
            );
        }

        // 4️⃣ Franchise list (same as before)
        $franchise = model('FranchiseCompany')::where('status', 1)
            ->orderBy('name')
            ->pluck('name', 'id');

        // 5️⃣ Pagination
        $list = $member_list->distinct()->paginate(50);
        $req->flash();

        // 6️⃣ View return
        return view('admin.member.expand_date', [
            'page_sl'      => new \App\Helpers\PageSL($list),
            'members'      => $list,
            'countries'    => model('Country')::orderBy('name')->pluck('name', 'id'),
            'package'      => model('Package')::where('status', 1)->orderBy('name')->pluck('name', 'id'),
            'all_admin_user' => model('Admin')::pluck('name', 'id'),
            'franchise'    => $franchise,
            'auth_admin'   => auth_user('admin'),
            'lead_counter' => [],
            'login_data'   => [],
        ]);
    }

    public function crm_exclusive(Request $req){
        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
        $member_list =model('Company')::whereNull('deleted_at')->where('company_type',0)->orderBy('id','DESC')->where('is_exclusive', 1);
        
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


        $member_list =model('Company')::whereNull('deleted_at')
        ->where('country_id', Auth::guard('admin')->user()->assigned_country)
        ->orderBy('created_at','DESC')->where('is_exclusive', 1);
        
        }else{
           
            $member_list=model('Company')::whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->where('is_exclusive', 1)->orderBy('created_at','DESC');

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

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin')
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
    }


    public function crm_expired(Request $req){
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

        $tmp_data = [];
        $login_data = [];

        foreach ($list as $key => $value) {
            
            $tmp_data[$key]['company_id'] = $value['id'];

            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id'])->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();


            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id']);

            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');

            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');


            //login data

            $login_data[$key]['company_id'] = $value['id'];

            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');

            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');

            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);

            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);

            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);

            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);

        }

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin'),
            'lead_counter' => $tmp_data,
            'login_data' => $login_data
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
    }


    public function crm_incomplete(Request $req){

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

        $tmp_data = [];
        $login_data = [];

        foreach ($list as $key => $value) {
            
            $tmp_data[$key]['company_id'] = $value['id'];

            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id'])->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();


            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id']);

            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');

            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');


            //login data

            $login_data[$key]['company_id'] = $value['id'];

            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');

            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');

            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);

            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);

            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);

            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);

        }

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin'),
            'lead_counter' => $tmp_data,
            'login_data' => $login_data
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
    }

    public function crm_paid(Request $req){
        // $date = date('Y-m-t', strtotime('-2 months'));
        // dd($date);
      /*  $paid_values = model('Company')::where('payment_status', 'Paid')->pluck('company_id')->toArray();

        if(count($paid_values)){
            $paid_values = array_unique($paid_values);
        }*/

        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
            $member_list =model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last','active_user')->whereNull('deleted_at')->where('company_type',0)->whereIn('membership', [2,3,6])->orderBy('id','DESC')->where('is_trial',0)->where('is_exclusive',0)->whereDate('expired_date', '>=',Carbon::now());
            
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

            $member_list =model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last','active_user')->whereNull('deleted_at')->where('country_id', Auth::guard('admin')->user()->assigned_country)->orderBy('created_at','DESC')->where('is_trial',0)->where('is_exclusive',0)->whereIn('membership', [2,3,6])->whereDate('expired_date', '>=',Carbon::now());
        
        }else{
           
            $member_list=model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last','active_user')->whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->orderBy('created_at','DESC')->whereIn('id', $paid_values);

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

        $tmp_data = [];
        $login_data = [];

        foreach ($list as $key => $value) {
            
            $tmp_data[$key]['company_id'] = $value['id'];

            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id'])->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();


            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id']);

            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');

            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');


            //login data

            $login_data[$key]['company_id'] = $value['id'];

            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');

            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');

            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);

            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);

            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);

            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);

        }

        

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin'),
            'lead_counter' => $tmp_data,
            'login_data' => $login_data
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.index', $data);
    }

    public function apply_members(Request $req){


        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5){
        $member_list =model('Company')::whereNull('deleted_at')->where('company_type',0)->orderBy('created_at','DESC')->where('has_sams_apply', 1);
        
        $franchise = model('FranchiseCompany')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id');

        }elseif($user_type==2){

        $member_list =model('Company')::whereNull('deleted_at')->where('company_type',0)->where('country_id', Auth::guard('admin')->user()->assigned_country)->orderBy('created_at','DESC')->where('has_sams_apply', 1);

        $franchise = model('FranchiseCompany')::where(
                'status',1
            )->where(
                'country_id', Auth::guard('admin')->user()->assigned_country
            )->orderBy(
                'name'
            )->pluck('name','id');
        
        }else{
            $member_list=model('Company')::whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->orderBy('created_at','DESC')->where('has_sams_apply', 1);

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

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin')
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.apply', $data);
        
    }

    public function apply_portal_user(Request $req){

        $user_type = Auth::guard('admin')->user()->type;

        if($user_type==1 || $user_type==5 || $user_type==99){
        $member_list =model('Company')::where('source','apply')->whereNull('deleted_at')->where('company_type',0)->orderBy('created_at','DESC');
        
        $franchise = model('FranchiseCompany')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id');

        }elseif($user_type==2){

        $member_list =model('Company')::whereNull('deleted_at')->where('company_type',0)->where('country_id', Auth::guard('admin')->user()->assigned_country)->orderBy('created_at','DESC')->where('source', 'apply');

        $franchise = model('FranchiseCompany')::where(
                'status',1
            )->where(
                'country_id', Auth::guard('admin')->user()->assigned_country
            )->orderBy(
                'name'
            )->pluck('name','id');
        
        }else{
            $member_list=model('Company')::whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->orderBy('created_at','DESC')->where('source', 'apply');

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

        // $company_id_array = $member_list->pluck('id')->toArray();
        // $company_result_array = []; 
        $list=$member_list->paginate(50);

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'), 

            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),

            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin')
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.member.portal', $data);
        
    }

    public function members_old(){

        $data=[
            'members'=>model('Company')::get()
        ];

        return view('admin.member.index_old', $data);
        
    }

    public function create(){

        $data=[
            'office_types'=>[
                'Branch Office',
                'Head Office'
            ],
            'countries'=>model('Country')::select('id', 'name', 'calling_code')->orderBy('name')->get(),
            'time_zones'=>[
                ['name'=>"(GMT -12:00) Eniwetok, Kwajalein", 'value'=>"-12:00"],
                ['name'=>"(GMT -11:00) Midway Island, Samoa", 'value'=>"-11:00"],
                ['name'=>"(GMT -10:00) Hawaii", 'value'=>"-10:00"],
                ['name'=>"(GMT -9:30) Taiohae", 'value'=>"-09:50"],
                ['name'=>"(GMT -9:00) Alaska", 'value'=>"-09:00"],
                ['name'=>"(GMT -8:00) Pacific Time (US &amp; Canada)", 'value'=>"-08:00"],
                ['name'=>"(GMT -7:00) Mountain Time (US &amp; Canada)", 'value'=>"-07:00"],
                ['name'=>"(GMT -6:00) Central Time (US &amp; Canada), Mexico City", 'value'=>"-06:00"],
                ['name'=>"(GMT -5:00) Eastern Time (US &amp; Canada), Bogota, Lima", 'value'=>"-05:00"],
                ['name'=>"(GMT -4:30) Caracas", 'value'=>"-04:50"],
                ['name'=>"(GMT -4:00) Atlantic Time (Canada), Caracas, La Paz", 'value'=>"-04:00"],
                ['name'=>"(GMT -3:30) Newfoundland", 'value'=>"-03:50"],
                ['name'=>"(GMT -3:00) Brazil, Buenos Aires, Georgetown", 'value'=>"-03:00"],
                ['name'=>"(GMT -2:00) Mid-Atlantic", 'value'=>"-02:00"],
                ['name'=>"(GMT -1:00) Azores, Cape Verde Islands", 'value'=>"-01:00"],
                ['name'=>"(GMT) Western Europe Time, London, Lisbon, Casablanca", 'value'=>"+00:00"],
                ['name'=>"(GMT +1:00) Brussels, Copenhagen, Madrid, Paris", 'value'=>"+01:00"],
                ['name'=>"(GMT +2:00) Kaliningrad, South Africa", 'value'=>"+02:00"],
                ['name'=>"(GMT +3:00) Baghdad, Riyadh, Moscow, St. Petersburg", 'value'=>"+03:00"],
                ['name'=>"(GMT +3:30) Tehran", 'value'=>"+03:50"],
                ['name'=>"(GMT +4:00) Abu Dhabi, Muscat, Baku, Tbilisi", 'value'=>"+04:00"],
                ['name'=>"(GMT +4:30) Kabul", 'value'=>"+04:50"],
                ['name'=>"(GMT +5:00) Ekaterinburg, Islamabad, Karachi, Tashkent", 'value'=>"+05:00"],
                ['name'=>"(GMT +5:30) Bombay, Calcutta, Madras, New Delhi", 'value'=>"+05:50"],
                ['name'=>"(GMT +5:45) Kathmandu, Pokhara", 'value'=>"+05:75"],
                ['name'=>"(GMT +6:00) Almaty, Dhaka, Colombo", 'value'=>"+06:00"],
                ['name'=>"(GMT +6:30) Yangon, Mandalay", 'value'=>"+06:50"],
                ['name'=>"(GMT +7:00) Bangkok, Hanoi, Jakarta", 'value'=>"+07:00"],
                ['name'=>"(GMT +8:00) Beijing, Perth, Singapore, Hong Kong", 'value'=>"+08:00"],
                ['name'=>"(GMT +8:45) Eucla", 'value'=>"+08:75"],
                ['name'=>"(GMT +9:00) Tokyo, Seoul, Osaka, Sapporo, Yakutsk", 'value'=>"+09:00"],
                ['name'=>"(GMT +9:30) Adelaide, Darwin", 'value'=>"+09:50"],
                ['name'=>"(GMT +10:00) Eastern Australia, Guam, Vladivostok", 'value'=>"+10:00"],
                ['name'=>"(GMT +10:30) Lord Howe Island", 'value'=>"+10:50"],
                ['name'=>"(GMT +11:00) Magadan, Solomon Islands, New Caledonia", 'value'=>"+11:00"],
                ['name'=>"(GMT +11:30) Norfolk Island", 'value'=>"+11:50"],
                ['name'=>"(GMT +12:00) Auckland, Wellington, Fiji, Kamchatka", 'value'=>"+12:00"],
                ['name'=>"(GMT +12:45) Chatham Islands", 'value'=>"+12:75"],
                ['name'=>"(GMT +13:00) Apia, Nukualofa", 'value'=>"+13:00"],
                ['name'=>"(GMT +14:00) Line Islands, Tokelau", 'value'=>"+14:00"]
            ],
            'holidays'=>['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            'levels'=>[
                1=>'Fresher',
                2=>'Intern',
                3=>'Experienced'
            ]

        ];


        return view('admin.member.create', $data);
        
    }

    public function store(Request $request){

        //\Log::info($request->all());

        $validator=\Validator::make($request->all(), [
            'company.name'=>'required',
            'company.address'=>'required',
            'office.officetype'=>'required',
            'office.country_id'=>'required',
            'office.name'=>'required',
            'office.email'=>'required|email|unique:agents,email',
            'office.address'=>'required',
            'office.timezone'=>'required',
            'office.start_time'=>'required',
            'office.end_time'=>'required',
            'office.holiday'=>'required',
            'agent.first_name'=>'required',
            'agent.last_name'=>'required',
            'agent.dob'=>'required',
            'agent.gender'=>'required',
            'agent.contact_country_id'=>'required',
            'agent.contact'=>'required',
            'agent.level'=>'required',
            'agent.password'=>'required|string|min:6|same:agent.confirm_password',
            'agent.confirm_password'=>'required',
            'agent.present_address'=>'required',
            'agent.permanent_address'=>'required'
        ]);

        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);

        }

        \DB::beginTransaction();

        $company=model('Company')::create($request->company);

        $office_data=$request->office;

        $office=model('Office')::create([
            'officetype'=>$office_data['officetype'],
            'name'=>$office_data['name'],
            'country_id'=>$office_data['country_id'],
            'company_id'=>$company->id,
            'email'=>$office_data['email'],
            'address'=>$office_data['address'],
            'contact_person'=>0,
            'timezone'=>$office_data['timezone'],
            'working_hour'=>json_encode([
                'start'=>$office_data['start_time'],
                'end'=>$office_data['end_time']
            ]),
            'holiday'=>json_encode($office_data['holiday']),
            'contact_details'=>json_encode([
                "mob_code"=>NULL,
                "mobile"=>NULL,
                "phone_code"=>NULL,
                "phone"=>NULL,
                "whatsapp"=>NULL,
                "viber"=>NULL,
                "website"=>NULL,
                "facebook"=>NULL,
                "twitter"=>NULL,
                "linkedin"=>NULL,
                "youtube"=>NULL,
                "instagram"=>NULL,
                "skype"=>NULL
            ]),
            'status'=>1,
            'added_by'=>0
        ]);

        $agent_data=$request->agent;

        $agent=model('Agent')::create([
            'name'=>$agent_data['first_name'].' '.$agent_data['last_name'],
            'email'=>$office_data['email'],
            'password'=>bcrypt($agent_data['password']),
            'status'=>1,
            'type'=>1,
            'company_id'=>$company->id
        ]);

        $agent_information=model('AgentInformation')::create([
            'agent_id'=>$agent->id,
            'office_id'=>$office->id,
            'family_name'=>$agent_data['first_name'],
            'given_name'=>$agent_data['last_name'],
            'dob'=>now()->parse($agent_data['dob'])->toDateString(),
            'gender'=>$agent_data['gender'],
            'contact_country_id'=>$agent_data['contact_country_id'],
            'contact'=>$agent_data['contact'],
            'contact_details'=>json_encode([
                "phone"=>NULL,
                "whatsapp"=>NULL,
                "viber"=>NULL,
                "website"=>NULL,
                "facebook"=>NULL,
                "twitter"=>NULL,
                "linkedin"=>NULL,
                "youtube"=>NULL,
                "instagram"=>NULL,
                "skype"=>NULL
            ]),
            'present_address'=>$agent_data['present_address'],
            'permanent_address'=>$agent_data['permanent_address'],
            'emergency_contact'=>json_encode([
                "name"=>NULL,
                "contact"=>NULL,
                "address"=>NULL,
                "relation"=>NULL
            ]),
            'level'=>$agent_data['level'],
            'added_by'=>0
        ]);

        $agent_role=model('AgentRole')::create([
            'role_id'=>1,
            'company_id'=>$company->id,
            'agent_id'=>$agent->id,
            'office_id'=>$office->id
        ]);

        \DB::commit();

        return ['msg'=>'New member created successfully!.'];
        
    }

    public function add_office($company_id){
        $agent = Auth::guard('agent')->user();
        $countries = Country::orderBy('name','ASC')->get();
        $contact_persons = Agent::where('company_id',$agent->company_id)->where('status',1)->get();
        $timezones = array(
            '-12.0' => '(GMT -12:00) Eniwetok, Kwajalein',
            '-11.0' => '(GMT -11:00) Midway Island, Samoa',
            '-10.0' => '(GMT -10:00) Hawaii',
            '-9.0' => '(GMT -9:00) Alaska',
            '-8.0' => '(GMT -8:00) Pacific Time (US &amp; Canada)',
            '-7.0' => '(GMT -7:00) Mountain Time (US &amp; Canada)',
            '-6.0' => '(GMT -6:00) Central Time (US &amp; Canada), Mexico City',
            '-5.0' => '(GMT -5:00) Eastern Time (US &amp; Canada), Bogota, Lima',
            '-4.0' => '(GMT -4:00) Atlantic Time (Canada), Caracas, La Paz',
            '-3.5' => '(GMT -3:30) Newfoundland',
            '-3.0' => '(GMT -3:00) Brazil, Buenos Aires, Georgetown',
            '-2.0' => '(GMT -2:00) Mid-Atlantic',
            '-1.0' => '(GMT -1:00 hour) Azores, Cape Verde Islands',
            '+0.0' => '(GMT) Western Europe Time, London, Lisbon, Casablanca',
            '+1.0' => '(GMT +1:00 hour) Brussels, Copenhagen, Madrid, Paris',
            '+2.0' => '(GMT +2:00) Kaliningrad, South Africa',
            '+3.0' => '(GMT +3:00) Baghdad, Riyadh, Moscow, St. Petersburg',
            '+3.5' => '(GMT +3:30) Tehran',
            '+4.0' => '(GMT +4:00) Abu Dhabi, Muscat, Baku, Tbilisi',
            '+4.5' => '(GMT +4:30) Kabul',
            '+5.0' => '(GMT +5:00) Ekaterinburg, Islamabad, Karachi, Tashkent',
            '+5.5' => '(GMT +5:30) Bombay, Calcutta, Madras, New Delhi',
            '+5.75' => '(GMT +5:45) Kathmandu',
            '+6.0' => '(GMT +6:00) Almaty, Dhaka, Colombo',
            '+7.0' => '(GMT +7:00) Bangkok, Hanoi, Jakarta',
            '+8.0' => '(GMT +8:00) Beijing, Perth, Singapore, Hong Kong',
            '+9.0' => '(GMT +9:00) Tokyo, Seoul, Osaka, Sapporo, Yakutsk',
            '+9.5' => '(GMT +9:30) Adelaide, Darwin',
            '+10.0' => '(GMT +10:00) Eastern Australia, Guam, Vladivostok',
            '+11.0' => '(GMT +11:00) Magadan, Solomon Islands, New Caledonia',
            '+12.0' => '(GMT +12:00) Auckland, Wellington, Fiji, Kamchatka',
        );

        return view('admin.member.add_office',compact('countries','contact_persons','timezones','company_id'));
    }

    public function office_store(Request $request)
        {
        $this->validate($request,[
            'office_name' => 'required',
            'email' => 'required',
            'office_country' => 'required',
            'address' => 'required',
            'timezone' => 'required',
            'holiday' => 'required',
            'working_start' => 'required',
            'working_end' => 'required',
            // 'contact_person' => 'required',
            'city' => 'required',
            'company_id' => 'required'

        ]);

        $office = new Office;
        $office->name = $request->office_name;
        $office->officetype = $request->office_type;
        $office->email = $request->email;
        $office->country_id = $request->office_country;
        $office->address = $request->address;
        $office->contact_person = 0;
        $office->timezone = $request->timezone;
        $office->holiday = json_encode($request->holiday,true);
        $office->city = $request->city;

        $work_hour = array(
            'start' => $request->working_start,
            'end' => $request->working_end,
        );

        $office->working_hour = json_encode($work_hour,true);

        $contact_details = array(
            'mob_code' => $request->mob_code,
            'mobile' => $request->mobile,
            'phone_code' => $request->phone_code,
            'phone' => $request->phone,
            'website' => $request->website
            
        );

        $office->contact_details = json_encode($contact_details,true);
        $office->company_id = $request->company_id;
        $office->added_by = 0;
        $office->save();

    $initial_setup_status = model('InitialSetupStatus')::where('company_id',$request->company_id)->first();
    if($initial_setup_status->office_setup_status==0){
        $company_setup = model('InitialSetupStatus')::find($initial_setup_status->id);
        $company_setup->office_setup_status=1;
        $company_setup->update();
    }



        //Code to assign admin to created office

        $admin_agent_ids=model('AgentRole')::where([
            'company_id'=>$agent->company_id,
            'role_id'=>1
        ])->pluck('agent_id')->toArray();

        $admin_agent_ids=array_unique($admin_agent_ids);

        $agent_roles=[];

        foreach($admin_agent_ids as $agent_id){

            array_push($agent_roles, [
                'company_id'=>$agent->company_id,
                'role_id'=>1,
                'agent_id'=>$agent_id,
                'office_id'=>$office->id
            ]);

        }

        \DB::table('agent_roles')->insert($agent_roles);

        //End of code to assign admin to created office


        return redirect()->action('Admin\MemberController@index')->with('success','Successfully Created!');
        }
    public function show($id){ 

        $company_details= model('Company')::with(
            'supervisor',
            'offices',
            'company_country',
            'company_calling_code',
            'agents',
            'channels',
            'crm_channels',
            'task_categories',
            'event_types',
            'contact_preferences',
            'market_categories',
            'services',
            'nationalities',
            'market_countries',
            'agent_universities',
            'agent_group_universities',
            'agent_uni_agreements',
            'setup_status',
            'com_agents',
            'logo',
            'company_agreements',
            'open_token',
            'complete_token'
        )->find($id);

        

        $director= model('Agent')::where('company_id',$id)->
        where('primary',1)->first();

        $admin_list = model('Admin')::where('status',1)->orderBy('name','ASC')->get();

        $director_contacts = model('AgentInformation')::where(
            'agent_id', $director->id
        )->first();


        $agents= model('Agent')::where('company_id', $id)->pluck('id')->toArray();
        $added_uni = model('University')::where('added_by_type','Agent')->whereIn('added_by_id',$agents)->get();
        $todays_task_count = CommsTask::where('company_id', $id)->where('date', date('d-m-Y', time()))->count();
        $mkc = $company_details->market_countries;
        $result=[];
        $offices = Office::where('company_id',$id)->pluck('id')->toArray(); 
        
        
        foreach($mkc as $row)
            {


                $uni = AgentUniversity::join('universities', 'agent_universities.university_id','=','universities.id')
                ->where('agent_universities.company_id', $id)->where('universities.country_id',$row->id)->where('uni_type','university')->count();
                $college = AgentUniversity::join('universities', 'agent_universities.university_id','=','universities.id')
                ->where('agent_universities.company_id', $id)->where('universities.country_id',$row->id)->where('uni_type','college')->count();
                $pathway = AgentUniversity::join('university_groups', 'agent_universities.uni_group_id','=','university_groups.id')
                ->where('agent_universities.company_id', $id)->where('university_groups.country_id',$row->id)->count();
              /*  $sams= AgentUniversity::join('universities', 'agent_universities.university_id','=','universities.id')->where('apply_approval',1)
               ->where('universities.country_id',$row->id)->count();*/
               
               $enr = Lead::join('lead_admissions', 'leads.id','=','lead_admissions.lead_id')->whereIn('office_id', $offices)->where('country_id',$row->id)->count();
            
               $result['uni'][$row->id] = $uni;
               $result['college'][$row->id] = $college;
               $result['pathway'][$row->id] = $pathway;
              // $result['sams'][$row->id] = $sams;
               $result['enr'][$row->id] = $enr;
              

               
         }
         $paid_invoices = model('SamsInvoice')::where('company_id',$id)->where('payment_status','Paid')->OrderBy(
            'id', 'DESC'
        )->get();
         $due_invoices = model('SamsInvoice')::where('company_id',$id)->where('payment_status','Due')->OrderBy(
            'id', 'DESC'
        )->get();

         $complete_token_count = model('ManageTicket')::where('company_id', $id)->where('status','!=','open')->where('status','!=','assigned')->where('status','!=','in_process')->count();
 

         $priority_images=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        $agreement = model('ApplyAgentAgreement')::where('company_id', $id)->orderBy('id','DESC')->first();

        return view('admin.member.show', compact('company_details','director','director_contacts','admin_list','added_uni','todays_task_count','result','mkc', 'priority_images','due_invoices','paid_invoices','complete_token_count','agreement'));

    }

    public function member_profile($id){
        $hash_ids=new \Hashids\Hashids('hashids_for_passing_url_id', 32);
		$dHash = $hash_ids->decode($id);
        $company_details= model('Company')::where('id',$dHash[0])->first();
        $data=[
			'api_token'=>auth_user('admin')->api_token,
			'profile_id'=> $id,
            'company_details' => $company_details
		];
        // return $data;
        return view('admin.member.profile', $data);
    }

    public function supervisor_change(Request $request){
        $supervisor = Company::first();
        //dd($supervisor);

        $supervisor->supervisor_id = $request->supervisor;
        $supervisor->update();
        return redirect()->back()->with('success', 'Successfully Updated!!');
    }

    public function change_agreement(Request $request){
        // dd($request->all());
        $sav = model('ApplyAgentAgreement')::find($request->id);
        $sav->agent_otp_exp_date = $request->agent_exp_date;
        $sav->apply_otp_exp_date = $request->apply_exp_date;
        $sav->franchise_otp_exp_date = $request->franchise_exp_date;
        $sav->update();

        return redirect()->back()->with('success', 'Successfully Updated!!');
    }

    public function edit($id){

    }

    public function update(Request $request, $id){

    }

    public function destroy($id){
        $member = Company::find($id);
        $agent = Auth::guard('admin')->user();
        
        Company::where('id', $id)->delete();
        Office::where('company_id', $id)->delete();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='OwnerSetting';
        $operation->summary     ='delete owner account';
        $operation->action_type ='delete';
        $operation->module_id   = $member->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect('/admin/members')->with('success', 'Successfully Deleted!');

    }

    public function post(Request $request, $name){

        $agent=Auth::guard('agent')->user();

        if($name=="send_email_verification_link"){

            $agent=model('Agent')::find($request->agent_id);

            Mail::send('email.agent', ['agent' => $agent], function ($m) use ($agent){

                $m->to(
                    $agent->email, $agent->name
                )->subject(
                    'Account Verification'
                )->cc("info@samsglobal.co.uk");

            });

            $agent_information = model('AgentInformation')::where(['agent_id'=>$agent->id])->first();

            $office = $agent_information->office;

            if($office){ 
                mail_counter($office);
            }

            return ['msg'=>'A email verification link sent to registered eamil address.'];

        }

    }

    public function change_supervisor(Request $request, $company_id){

        $admin=Auth::guard('admin')->user();

        $company=model('Company')::find($company_id);
        $company->supervisor_id=$request->supervisor_id;
        $company->save();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Account Manager';
        $operation->summary     ='change supervisor';
        $operation->action_type ='update';
        $operation->module_id   =$company->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return back()->with('success', 'Admin supervisor updated successfully!.');

    }

    public function get_remarks($company_id){

        $company=model('Company')::find($company_id);
        if (auth_user('admin')->type ==2) {
            $adminIds = model('Admin')::where('type',2)->pluck('id');

            $company_remarks = CompanyRemarks::with(['admin'])->where('company_id', $company_id)->whereIn('admin_id',$adminIds)->orderBy('pin_status', 'DESC')->orderBy('id', 'desc')->get();
        }else{
            $company_remarks = CompanyRemarks::with(['admin'])->where('company_id', $company_id)->orderBy('pin_status', 'DESC')->orderBy('id', 'desc')->get();
        }
        

        return view('admin.member.remarks.load', compact('company_remarks'));

    }

    public function store_remarks(Request $request){
        $admin=Auth::guard('admin')->user();
        $company_remarks = new CompanyRemarks;
        $company_remarks->remarks=$request->remarks;
        if ($request->pin_remarks == 'on') {
            CompanyRemarks::where('company_id',$request->company_id)->where('pin_status', 1)->update(['pin_status' => 0]);
		    $company_remarks->pin_status = 1;
		}else{
			$company_remarks->pin_status = 0;
		}
        $company_remarks->company_id=$request->company_id;
        $company_remarks->admin_id=$admin->id;
        $company_remarks->save();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Remarks';
        $operation->summary     ='create remarks';
        $operation->action_type ='add';
        $operation->module_id   = $request->company_id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->back()->with('success', 'Successfully Added!');

    }

    public function edit_remarks($id){

        $remarks = CompanyRemarks::find($id);

        return view('admin.member.remarks.edit_remarks', compact('remarks'));

    }

    public function update_remarks(Request $request, $id){

        $admin=Auth::guard('admin')->user();

        $company_remarks = CompanyRemarks::find($id);
        $company_remarks->remarks=$request->remarks;
        if ($request->pin_remarks == 1) {
            CompanyRemarks::where('company_id',$company_remarks->company_id)->where('pin_status', 1)->update(['pin_status' => 0]);
		    $company_remarks->pin_status = 1;
		}else{
			$company_remarks->pin_status = 0;
		}
        $company_remarks->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Remarks';
        $operation->summary     ='update remarks';
        $operation->action_type ='update';
        $operation->module_id   = $company_remarks->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->back()->with('success', 'Successfully Updated!');
    }

    public function pinIt($id){

        $admin=Auth::guard('admin')->user();

        $company_remarks = CompanyRemarks::find($id);
        CompanyRemarks::where('company_id',$company_remarks->company_id)->where('pin_status', 1)->update(['pin_status' => 0]);
        $company_remarks->pin_status=1;
        $company_remarks->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='RemarksPinIt';
        $operation->summary     ='update remarks pin status';
        $operation->action_type ='update';
        $operation->module_id   = $company_remarks->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return 'done';
    }

    public function delete_remarks($id){

        $admin=Auth::guard('admin')->user();

        $company_remarks = CompanyRemarks::find($id);
        CompanyRemarks::where('company_id',$company_remarks->company_id)->where('id', $id)->delete();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Remarks';
        $operation->summary     ='delete remarks';
        $operation->action_type ='delete';
        $operation->module_id   = $company_remarks->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return 'done';
    }

    public function get_coms($company_id){

        $company=model('Company')::find($company_id);
        if (auth_user('admin')->type ==2) {
            $adminIds = model('Admin')::where('type',2)->pluck('id');
            $company_comms = CompanyComms::with(['added_by_data'])->where('company_id', $company_id)->whereIn('created_by',$adminIds)->orderBy('id', 'desc')->get();
        }else{
            $company_comms = CompanyComms::with(['added_by_data'])->where('company_id', $company_id)->orderBy('id', 'desc')->get();
        }
       

        return view('admin.member.comms.list', compact('company_comms'));
    }

    public function add_coms($company_id){
        $channels = Crm_Channel::where('status', 1)->orderBy('name', 'asc')->get();
        $purposes = CompanyComsPurpose::where('status', 1)->orderBy('name', 'asc')->get();

        return view('admin.member.comms.add', compact('channels','purposes','company_id'));
    }

    public function store_coms(Request $request){
        $admin=Auth::guard('admin')->user();
        $company_comms = new CompanyComms;
        $company_comms->type=$request->type;
        $company_comms->channel_id=$request->channel;
        $company_comms->purpose_id=$request->purpose;
        $company_comms->remarks=$request->remark;
        $company_comms->company_id=$request->company_id;
        $company_comms->created_by=$admin->id;
        $company_comms->save();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='COMMS';
        $operation->summary     ='create comms';
        $operation->action_type ='add';
        $operation->module_id   = $company_comms->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->back()->with('success', 'Successfully Added!');

    }

    public function edit_coms($id){
        $comms = CompanyComms::find($id);
        $channels = Crm_Channel::where('status', 1)->orderBy('name', 'asc')->get();
        $purposes = CompanyComsPurpose::where('status', 1)->orderBy('name', 'asc')->get();

        return view('admin.member.comms.edit', compact('channels','purposes','comms'));
    }

    public function update_coms(Request $request, $id){
        $admin=Auth::guard('admin')->user();
        $company_comms = CompanyComms::find($id);
        $company_comms->type=$request->type;
        $company_comms->channel_id=$request->channel;
        $company_comms->purpose_id=$request->purpose;
        $company_comms->remarks=$request->remark;
        $company_comms->updated_by=$admin->id;
        $company_comms->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='COMMS';
        $operation->summary     ='update comms';
        $operation->action_type ='update';
        $operation->module_id   = $company_comms->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->back()->with('success', 'Successfully Updated!');

    }

    public function get_tasks($company_id){

        if (auth_user('admin')->type ==2) {
            $adminIds = model('Admin')::where('type',2)->pluck('id');
            $comms_tasks = CommsTask::with(['added_by_data'])->where('company_id', $company_id)->whereIn('added_by',$adminIds)->orderBy('id', 'desc')->get();
        }else{
            $comms_tasks = CommsTask::with(['added_by_data'])->where('company_id', $company_id)->orderBy('id', 'desc')->get();
        }
        

        return view('admin.member.tasks.list', compact('comms_tasks'));
    }

    public function add_tasks($company_id){
        $company=model('Company')::find($company_id);
        $taskType = CompanyTaskType::where('status', 1)->orderBy('name', 'asc')->get();
        $admins = Admin::where('status', 1)->orderBy('name', 'asc')->get();

        $task_times=[];

        /*$office_working_hour=cn($company, 'agent_info.office.working_hour');

        if($office_working_hour){
            $office_time=json_decode($office_working_hour);
            if(isset($office_time->start) && isset($office_time->end)){
                $task_open_time=strtotime('$office_time->start');
                $task_close_time=strtotime($office_time->end);

                for($i=$task_open_time; $i<$task_close_time; $i+=1800){
                    array_push($task_times, date("h:i A", $i));
                }

            }
        }*/

        $task_open_time=strtotime('9:00 am');
        $task_close_time=strtotime('5:30 pm');

        for($i=$task_open_time; $i<$task_close_time; $i+=1800){

            array_push($task_times, date("h:i A", $i));

        }

        return view('admin.member.tasks.add', compact('taskType','admins','company_id','task_times'));
    }


    public function store_tasks(Request $request){

        $admin=Auth::guard('admin')->user();

        $request->validate([
            'title' => 'required',
            'deadline' => 'required',
            'description' => 'required',
            'time'=>'required'
        ]);

        $task = new CommsTask;
        $task->title = $request->title;
        $task->company_id = $request->company_id;

        if(isset($request->important)){
            $task->priority = $request->important; 
        }else{
            $task->priority=0;
        }

        $task_date=now()->parse($request->deadline.' '.$request->time);
        
        $task->date = $request->deadline;
        $task->time = $request->time;
        $task->description = $request->description;
        $task->task_status = 1;
        $task->task_date=$task_date;
        $task->task_type=$request->task_type;
        $task->responsible_person=$request->responsible_person;
        $task->added_by=$admin->id;
        $task->save(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CommsTasks';
        $operation->summary     ='task created';
        $operation->action_type ='add';
        $operation->module_id   = $task->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->back()->with('success','Successfully Added!');
    }

    public function edit_tasks($id){
        $task = CommsTask::find($id);
        $taskType = CompanyTaskType::where('status', 1)->orderBy('name', 'asc')->get();
        $admins = Admin::where('status', 1)->orderBy('name', 'asc')->get();

        $task_times=[];

        $task_open_time=strtotime('9:00 am');
        $task_close_time=strtotime('5:30 pm');

        for($i=$task_open_time; $i<$task_close_time; $i+=1800){

            array_push($task_times, date("h:i A", $i));

        }

        return view('admin.member.tasks.edit', compact('taskType','admins','task','task_times'));
    }


    public function update_tasks(Request $request,$id){

        $admin=Auth::guard('admin')->user();

        $request->validate([
            'title' => 'required',
            'deadline' => 'required',
            'description' => 'required',
            'time'=>'required'
        ]);

        $task = CommsTask::find($id);
        $task->title = $request->title;

        if(isset($request->important)){
            $task->priority = $request->important; 
        }else{
            $task->priority=0;
        }

        $task_date=now()->parse($request->deadline.' '.$request->time);
        
        $task->date = $request->deadline;
        $task->time = $request->time;
        $task->description = $request->description;
        $task->task_date=$task_date;
        $task->task_type=$request->task_type;
        $task->responsible_person=$request->responsible_person;
        $task->updated_by=$admin->id;
        $task->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CommsTasks';
        $operation->summary     ='task updated';
        $operation->action_type ='update';
        $operation->module_id   = $task->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->back()->with('success','Successfully Updated!');
    }

    public function view_tasks($id)
    {
        $admin_id = Auth::guard('admin')->user()->id;
        $task = CommsTask::with(['added_by_data','taskRemarks','taskRemarks.added_by_data','task_activity_last'])->find($id);
        $get_comment = CommsTaskRemark::where('task_id',$id)->orderBy('pin_status','DESC')->orderBy('id','DESC')->get();
        $acivities = CrudOperation::where('module_type', 'CommsTasks')->where('module_id', $id)->orderBy('id', 'desc')->get();
        return view('admin.member.tasks.view',compact('task','get_comment','acivities','admin_id'));
    }

    public function statusUpdate($sval, $id)
    {
        $admin = Auth::guard('admin')->user();
        $current_time = Carbon::now()->toDateTimeString();
        $task = CommsTask::find($id);
        $task_info =CommsTaskActivity::where('task_id',$task->id)->orderBy('id','DESC')->first();
        if ($sval == 2 && $task->task_status==1) {
            $task_activity = new CommsTaskActivity;
            $task_activity->task_id = $task->id;
            $task_activity->start_time = $current_time;
            $task_activity->task_time = 0;
            $task_activity->save();
            $status = 'In Process';
        }elseif ($sval == 3) {
            $task_activity = CommsTaskActivity::find($task_info->id);
            $task_activity->end_time = $current_time;
            $start  = new Carbon($task_activity->start_time);
            $end    = new Carbon($task_activity->end_time);
            $waste_time = $end->diffInMinutes($start);
            $c_time = $task_activity->task_time + $waste_time;
            $task_activity->task_time = $c_time;
            $task_activity->update();
            $status = 'Paused';
        }elseif ($sval == 2 && $task->task_status==3) {
            $task_activity = new CommsTaskActivity;
            $task_activity->task_id = $task->id;
            $task_activity->start_time = $current_time;
            $task_activity->task_time = $task_info->task_time;
            $task_activity->save();
            $status = 'Paused Start';
        }elseif ($sval == 4) {
            $task_activity = CommsTaskActivity::find($task_info->id);
            $task_activity->end_time = $current_time;
            $start  = new Carbon($task_activity->start_time);
            $end    = new Carbon($task_activity->end_time);
            $waste_time = $end->diffInMinutes($start);
            $c_time = $task_activity->task_time + $waste_time;
            $task_activity->task_time = $c_time;
            $task_activity->update();
            $status = 'Completed';
        }
        $task->task_status = $sval;
        $task->update(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CommsTasks';
        $operation->summary     ='status changed';
        $operation->action_type = $status;
        $operation->module_id   = $task->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

    }

    public function task_comment_update($id, $value){

        $admin = Auth::guard('admin')->user();
        $remarks = CommsTaskRemark::find($id);
        $remarks->remarks = $value;
        $remarks->update(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CommsTasks';
        $operation->summary     ='task remarks updated';
        $operation->action_type = 'update';
        $operation->module_id   = $remarks->task_id; 
        $operation->user_id     = $admin->id;
        $operation->save();
        
    }

    public function getComment($task_id){
        $get_comment = CommsTaskRemark::where('task_id',$task_id)->orderBy('pin_status','DESC')->orderBy('id','DESC')->get(); 
        return view('admin.member.tasks.get_comment',compact('get_comment'));  
    }

    public function pinUpdate($value,$id){
        $comment = CommsTaskRemark::find($id);
        if ($value==1) {
            $comment->pin_status = 0;
        }
        else{
            $comment->pin_status = 1;
        }
        
        $comment->update();

    }

    public function remarks(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $task_remark = new CommsTaskRemark;
        $task_remark->task_id = $request->task_id;
        $task_remark->remarks = $request->remarks;
        if ($request->pin_remarks == 'on') {
            $task_remark->pin_status = 1;
        }
        else{
            $task_remark->pin_status = 0;
        }
        $task_remark->added_by = $admin->id;
        $task_remark->save(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CommsTasks';
        $operation->summary     ='task remarks created';
        $operation->action_type = 'add';
        $operation->module_id   = $task_remark->task_id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        echo 'success';
    }


    public function upload_company_logo(Request $req){

        if($req->img instanceof \Illuminate\Http\UploadedFile){

            $media=upload_media($req->img);
            $company=model('Company')::find($req->company_id);
            $company->logo_media_id=$media->id;
            $company->save();

        }

        return back();
    }


    public function mail_sent_report(Request $request){
        $request->flash();

        $office  =model('Office')::where('status',1)->orderBy('name','asc')->get(); 

        $mail_sent_count = model('MailCounter')::orderBy('created_at','DESC');

        if($request->from && $request->to) { 
            $mail_sent_count= $mail_sent_count->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString());  

        }

        if($request->office_id){ 
            
            $mail_sent_count = $mail_sent_count->where(
                'office_id',$request->office_id
            );  
        } 

        $mail_sent_count =$mail_sent_count->groupBy('office_id')->paginate(20); 

        return view('admin.mail_sent_report.index', compact('office','mail_sent_count'));
    }




    public function membersCrmExcelDownload(Request $req){

        if($req->qstr == 'trial') return $this->excelDownloadService->download_trial($req);
        elseif($req->qstr == 'paid') return $this->excelDownloadService->download_paid($req);
        elseif($req->qstr == 'incomplete') return $this->excelDownloadService->download_incomplete($req);
        elseif($req->qstr == 'expired') return $this->excelDownloadService->expired($req);
        elseif($req->qstr == 'all') return $this->excelDownloadService->all_data($req);

        
    }

    function remove_franchise($id){
        $sav = model('Company')::find($id);
        $sav->franchise_id = 0;
        $sav->update();
    }


    public function upcoming_renewals(Request $req) {
        
        $user_type = Auth::guard('admin')->user()->type;

        $last_month_end_date = new \DateTime("last day of last month");
       
        $member_list = model('Company')::whereNull('deleted_at')
            ->where('company_type', 0)
            ->whereIn('apply_preference_status', [1, 3])
            ->whereIn('package_id',[2,3,6])
            ->whereDate('expired_date','>',$last_month_end_date);
            
        if ($user_type == 1 || $user_type == 5 || $user_type == 113 || $user_type == 99) {

            $franchise = model('FranchiseCompany')::where(
                'status',
                1
            )->orderBy(
                'name'
            )->pluck('name', 'id');
        } elseif ($user_type == 2) {

            $franchise = model('FranchiseCompany')::where(
                'status',
                1
            )->where(
                'country_id',
                Auth::guard('admin')->user()->assigned_country
            )->orderBy(
                'name'
            )->pluck('name', 'id');

            $franchise_id = Auth::guard('admin')->user()->franchise_id;

            $member_list = $member_list->where('country_id', Auth::guard('admin')->user()->assigned_country);
        } else {

            $member_list = $member_list->where('supervisor_id', Auth::guard('admin')->user()->id);

            $franchise = model('FranchiseCompany')::where(
                'status',
                1
            )->orderBy(
                'name'
            )->pluck('name', 'id');
        }
        
        $req->flash();

        if ($req->client_name) {

            $member_list->where('name', 'like', "%{$req->client_name}%");
        }


        if ($req->country) {

            $member_list->where('country_id', $req->country);
        }

        if ($req->preference) {
            if ($req->preference == 2)
                $member_list->where('has_sams_apply', 0);
            else
                $member_list->where('has_sams_apply', 1);
        }


        if ($req->package) {

            $member_list->where('package_id', $req->package);
        }

        if ($req->franchise) {

            $member_list->where('franchise_id', $req->franchise);
        }

        if ($req->expired_date && $req->expired_date_to) {

            $member_list->whereDate('expired_date', '>=', Carbon::parse($req->expired_date))
                ->whereDate('expired_date', '<=', Carbon::parse($req->expired_date_to));
        }
        if ($req->expired_date) {
            $member_list->whereDate('expired_date', '>=', Carbon::parse($req->expired_date));
        }

        if ($req->expired_date_to) {
            $member_list->whereDate('expired_date', '<=', Carbon::parse($req->expired_date_to));
        }

        if ($req->expired_date_status == 'Yes') {
            $member_list->whereDate('expired_date', '<', Carbon::today()->toDateString());
        }

        if ($req->expired_date_status == 'No') {
            $member_list->whereDate('expired_date', '>', Carbon::today()->toDateString());
        }


        if ($req->email_verified) {


            if ($req->email_verified == "verified")

                $agent_company_ids = model('Agent')::where('primary', 1)->where('status', 1)->where('verified', 1)->pluck('company_id');
            else

                $agent_company_ids = model('Agent')::where('primary', 1)->where('status', 1)->where('verified', 0)->pluck('company_id');

            $member_list->whereIn('id', $agent_company_ids);
        }
        if ($req->invoice) {

            if ($req->invoice == "Missing") {

                $paid_company_ids = model('SamsInvoice')::pluck('company_id');

                $member_list->whereNotIn('id', $paid_company_ids);
            } else {
                $paid_company_ids = model('SamsInvoice')::where('payment_status', $req->invoice)->pluck('company_id');

                $member_list->whereIn('id', $paid_company_ids)->whereDate('expired_date', '>', now()->toDateString())->where('is_trial', 0);
            }
        }
        
        $tmp_arr = [];
        
        $month = intval(date('m'));

        for ($i=0; $i < 6; $i++) { 
            $value = $i+$month;
            if($value > 12){
                $m = $value - 12;
                $y = date("Y")+1;
                $date = $y."-".$m."-31";
                $company_ids = (clone $member_list)->whereMonth('expired_date', $m)->whereYear('expired_date',$y)->pluck('id');

                $total = 0;
                foreach ($company_ids as $key => $row) {
                    $exist = model("Company")::where('id',$row)->where('client_status',3)->exists();
                    if(!$exist){
                        $invoice = model('SamsInvoice')::where('company_id', $row)
                                ->whereIn('package_id',[2,3,6])
                                ->whereIn('payment_term',['new','renew'])
                                ->select('id','net_total','discount')
                                ->orderBy('id','desc')
                                ->first();

                        $total += $invoice->net_total - $invoice->discount;
                    }
                }



                $obj = [
                    'month'=>date("F", mktime(0, 0, 0, ($value - 12), 10)),
                    'total'=>round($total),
                    'list'=> (clone $member_list)->withCount('renewal_all_remarks')
                            ->with('company_invoice_last','renewal_remarks','company_package:id,company_id,name')
                            ->whereMonth('expired_date', $m)
                            ->whereYear('expired_date',$y)
                            ->orderBy('client_status','ASC')
                            ->get()
                ];

                array_push($tmp_arr, $obj);

            }else{
                $y = date("Y");
                $date = $y."-".$value."-31";
                $company_ids = (clone $member_list)->whereMonth('expired_date', $value)->whereYear('expired_date',$y)->pluck('id');
                $total = 0;
                foreach ($company_ids as $key => $row) {
                    $exist = model("Company")::where('id',$row)->where('client_status',3)->exists();
                    if(!$exist){
                        $invoice = model('SamsInvoice')::where('company_id', $row)
                                ->whereIn('package_id',[2,3,6])
                                ->whereIn('payment_term',['new','renew'])
                                ->select('id','company_id','net_total','discount')
                                ->orderBy('id','desc')
                                ->first();

                        $total += $invoice->net_total - $invoice->discount;
                    }
                }
                
                $obj = [
                    'month'=>date("F", mktime(0, 0, 0, $value, 10)),
                    'total'=>round($total),
                    'list'=> (clone $member_list)->withCount('renewal_all_remarks')
                            ->with('company_invoice_last','renewal_remarks','company_package:id,company_id,name')
                            ->whereMonth('expired_date', $value)
                            ->whereYear('expired_date',$y)
                            ->orderBy('client_status','ASC')
                            ->get()
                ];

                array_push($tmp_arr, $obj);
            }
        }

        $company_ids = model('SamsInvoice')::whereMonth('created_at', date("m"))
                        ->whereYear("created_at",date("Y"))
                        ->whereIn('package_id',[2,3,6])
                        ->where('payment_term','renew')
                        ->pluck("company_id");
                        
        $current_month_renewed_company_list = model("Company")::withCount('renewal_all_remarks')
                                            ->with('company_invoice_last','renewal_remarks','company_package:id,company_id,name')
                                            ->whereIn('id', $company_ids);


        // $data_array = NULL;

        
        $com_ids = (clone $member_list)->pluck('id')->toArray();
        $com_ids_2 = (clone $current_month_renewed_company_list)->pluck('id')->toArray();

        if(!empty($com_ids_2) && count($com_ids_2) > 0) {
            $data_array = array_merge($com_ids, $com_ids_2);
        }else{
            $data_array = $com_ids;
        } 

        
        $tmp_data = [];
        $login_data = [];
 
        foreach ($data_array as $key => $value) {
            // if($value['id'] == 1){
            $tmp_data[$key]['company_id'] = $value;

            // $query = model('CompanyLeadRecord')::where('company_id', $value);

            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value)->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();


            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value);

            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');

            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');


            //login data

            $login_data[$key]['company_id'] = $value;

            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');

            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');

            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);

            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);

            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);

            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);

        }


        $data = [
            'tmp_arr' => $tmp_arr,
            'countries' => model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package' => model('Package')::where(
                'status',
                1
            )->orderBy(
                'name'
            )->pluck('name', 'id'),

            'franchise' => $franchise,
            'auth_admin' => auth_user('admin'),
            'lead_counter' => $tmp_data,
            'login_data' => $login_data,
            'current_month_renewed_company_list' => (clone $current_month_renewed_company_list)->get()
        ];

        return view('admin.member.upcoming_renewals',$data);
    }

    public function download_upcoming_renewals(Request $req) {
        $user_type = Auth::guard('admin')->user()->type;
        // return $req->all();

        // $member_list = model('Company')::whereNull('deleted_at')
        //     ->where('company_type', 0)
        //     ->whereIn('apply_preference_status', [2, 3, 6]);

            $last_month_end_date = new \DateTime("last day of last month");
            $member_list = model('Company')::whereNull('deleted_at')
            ->where('company_type', 0)
            ->whereIn('apply_preference_status', [1, 3])
            ->whereIn('package_id',[2,3,6])
            ->whereDate('expired_date','>',$last_month_end_date);

        if ($user_type == 1 || $user_type == 5 || $user_type == 113 || $user_type == 99) {

            $franchise = model('FranchiseCompany')::where(
                'status',
                1
            )->orderBy(
                'name'
            )->pluck('name', 'id');
        } elseif ($user_type == 2) {

            $franchise = model('FranchiseCompany')::where(
                'status',
                1
            )->where(
                'country_id',
                Auth::guard('admin')->user()->assigned_country
            )->orderBy(
                'name'
            )->pluck('name', 'id');

            $franchise_id = Auth::guard('admin')->user()->franchise_id;

            $member_list = $member_list->where('country_id', Auth::guard('admin')->user()->assigned_country);
        } else {

            $member_list = $member_list->where('supervisor_id', Auth::guard('admin')->user()->id);

            $franchise = model('FranchiseCompany')::where(
                'status',
                1
            )->orderBy(
                'name'
            )->pluck('name', 'id');
        }

        if ($req->client_name) {

            $member_list->where('name', 'like', "%{$req->client_name}%");
        }


        if ($req->country) {

            $member_list->where('country_id', $req->country);
        }

        if ($req->preference) {
            if ($req->preference == 2)
                $member_list->where('has_sams_apply', 0);
            else
                $member_list->where('has_sams_apply', 1);
        }


        if ($req->package) {

            $member_list->where('package_id', $req->package);
        }

        if ($req->franchise) {

            $member_list->where('franchise_id', $req->franchise);
        }

        if ($req->expired_date && $req->expired_date_to) {

            $member_list->whereDate('expired_date', '>=', Carbon::parse($req->expired_date))
                ->whereDate('expired_date', '<=', Carbon::parse($req->expired_date_to));
        }
        if ($req->expired_date) {
            $member_list->whereDate('expired_date', '>=', Carbon::parse($req->expired_date));
        }

        if ($req->expired_date_to) {
            $member_list->whereDate('expired_date', '<=', Carbon::parse($req->expired_date_to));
        }

        if ($req->expired_date_status == 'Yes') {
            $member_list->whereDate('expired_date', '<', Carbon::today()->toDateString());
        }

        if ($req->expired_date_status == 'No') {
            $member_list->whereDate('expired_date', '>', Carbon::today()->toDateString());
        }


        if ($req->email_verified) {


            if ($req->email_verified == "verified")

                $agent_company_ids = model('Agent')::where('primary', 1)->where('status', 1)->where('verified', 1)->pluck('company_id');
            else

                $agent_company_ids = model('Agent')::where('primary', 1)->where('status', 1)->where('verified', 0)->pluck('company_id');

            $member_list->whereIn('id', $agent_company_ids);
        }
        if ($req->invoice) {

            if ($req->invoice == "Missing") {

                $paid_company_ids = model('SamsInvoice')::pluck('company_id');

                $member_list->whereNotIn('id', $paid_company_ids);
            } else {
                $paid_company_ids = model('SamsInvoice')::where('payment_status', $req->invoice)->pluck('company_id');

                $member_list->whereIn('id', $paid_company_ids)->whereDate('expired_date', '>', now()->toDateString())->where('is_trial', 0);
            }
        }
        
        $tmp_arr = [];
        
        $month = intval(date('m'));

        for ($i=0; $i < 6; $i++) { 
            $value = $i+$month;
            if($value > 12){
                $m = $value - 12;
                $y = date("Y")+1;
                $date = $y."-".$m."-31";
                $company_ids = (clone $member_list)->whereMonth('expired_date', $m)->whereYear('expired_date','>=',$date)->pluck('id');

                $total = 0;
                foreach ($company_ids as $key => $row) {
                    $invoice = model('SamsInvoice')::where('company_id', $row)->where('payment_status','paid')->select('id','net_total')->orderBy('id','desc')->first();
                    $total +=$invoice->net_total;
                }

                $obj = [
                    'month'=>date("F", mktime(0, 0, 0, ($value - 12), 10)),
                    'total'=>$total,
                    'list'=> (clone $member_list)->with('company_paid_invoice_last')->whereMonth('expired_date', $m)->whereYear('expired_date','>=',$date)->get()
                ];

                array_push($tmp_arr, $obj);

            }else{
                $y = date("Y");
                $date = $y."-".$value."-31";
                $company_ids = (clone $member_list)->whereMonth('expired_date', $value)->whereYear('expired_date','>=',$date)->pluck('id');
                $total = 0;
                foreach ($company_ids as $key => $row) {
                    $invoice = model('SamsInvoice')::where('company_id', $row)->where('payment_status','paid')->select('id','net_total')->orderBy('id','desc')->first();
                    $total +=$invoice->net_total;
                }

                $obj = [
                    'month'=>date("F", mktime(0, 0, 0, $value, 10)),
                    'total'=>$total,
                    'list'=> (clone $member_list)->with('company_paid_invoice_last')->whereMonth('expired_date', $value)->whereYear('expired_date','>=',$date)->get()
                ];

                array_push($tmp_arr, $obj);
            }
        }
        // dd($tmp_arr);
        // $data['tmp_arr'] =$tmp_arr;

        $data_array = (clone $member_list)->get();
        $tmp_data = [];
        $login_data = [];

        foreach ($data_array as $key => $value) {
            // if($value['id'] == 1){
            $tmp_data[$key]['company_id'] = $value['id'];

            $query = model('CompanyLeadRecord')::where('company_id', $value['id']);

            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(1))->sum('total');
            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(2))->sum('total');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(3))->sum('total');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(4))->sum('total');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(5))->sum('total');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(6))->sum('total');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(7))->sum('total');

            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subDays(7))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subDays(14))->sum('total');

            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subDays(14))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subDays(30))->sum('total');

            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subMonths(2))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subMonths(4))->sum('total');

            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subMonths(4))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subMonths(6))->sum('total');


            $login_data[$key]['company_id'] = $value['id'];

            // $login_query = model('LoginRecords')::where('company_id', $value['id'])->where('auth_type','agents')->groupBy('auth_id');
            $login_query = model('CompanyLoginRecord')::where('company_id', $value['id']);

            $login_data[$key]['day_1'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(1))->sum('total');
            $login_data[$key]['day_2'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(2))->sum('total');
            $login_data[$key]['day_3'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(3))->sum('total');
            $login_data[$key]['day_4'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(4))->sum('total');
            $login_data[$key]['day_5'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(5))->sum('total');
            $login_data[$key]['day_6'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(6))->sum('total');
            $login_data[$key]['day_7'] = (clone $login_query)->whereDate('created_at', '=', \Carbon\Carbon::now()->subDays(7))->sum('total');

            $login_data[$key]['day_7_14'] = (clone $login_query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subDays(7))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subDays(14))->sum('total');

            $login_data[$key]['day_14_30'] = (clone $login_query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subDays(14))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subDays(30))->sum('total');

            $login_data[$key]['month_2_4'] = (clone $login_query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subMonths(2))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subMonths(4))->sum('total');

            $login_data[$key]['month_4_6'] = (clone $login_query)->whereDate('created_at','<=', \Carbon\Carbon::now()->subMonths(4))
            ->whereDate('created_at','>=', \Carbon\Carbon::now()->subMonths(6))->sum('total');

        }


        $data = [
            'tmp_arr' => $tmp_arr,
            'countries' => model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package' => model('Package')::where(
                'status',
                1
            )->orderBy(
                'name'
            )->pluck('name', 'id'),

            'franchise' => $franchise,
            'auth_admin' => auth_user('admin'),
            'lead_counter' => $tmp_data,
            'login_data' => $login_data
        ];

        // return $tmp_arr;

        return Excel::download(new \App\Exports\UpcomingRenewalsExport($tmp_arr), "upcoming-renewals-".date("d-m-Y-H:i:s").'.xlsx');
    }

    public function billing_overdue(Request $req){
        // $date = date('Y-m-t', strtotime('-2 months'));
        // dd($date);
        // $paid_values = model('Company')::where('payment_status', 'Paid')->pluck('id')->toArray();
 
        // if(count($paid_values)){
        //     $paid_values = array_unique($paid_values);
        // }
 
        $user_type = Auth::guard('admin')->user()->type;
 
        if($user_type==1 || $user_type==5 || $user_type==113 || $user_type==99){
            $member_list =model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last','active_user')->whereNull('deleted_at')->where('company_type',0)->whereIn('membership', [2,3,6])->orderBy('id','DESC')->where('is_trial',0)->where('is_exclusive',0)->whereDate('expired_date', '<',Carbon::now());
           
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
 
            $member_list =model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last','active_user')->whereNull('deleted_at')->where('country_id', Auth::guard('admin')->user()->assigned_country)->orderBy('created_at','DESC')->where('is_trial',0)->where('is_exclusive',0)->whereIn('membership', [2,3,6])->whereDate('expired_date', '<',Carbon::now());
       
        }else{
           
            $member_list=model('Company')::with('company_paid_invoices.invoice_details_user','company_package','company_paid_invoice_last','active_user')->whereNull('deleted_at')->where('company_type',0)->where('supervisor_id',Auth::guard('admin')->user()->id)->orderBy('created_at','DESC')->whereIn('membership', [2,3,6])->whereDate('expired_date', '<',Carbon::now());
 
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
 
                $member_list->whereIn('id',$paid_company_ids)->whereDate('expired_date','<',now()->toDateString())->where('is_trial',0);
            }
           
        }
 
        $list=$member_list->paginate(50);
 
        $tmp_data = [];
        $login_data = [];
 
        foreach ($list as $key => $value) {
           
            $tmp_data[$key]['company_id'] = $value['id'];
 
            // $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id'])->selectRaw(
            //     "YEAR(created_at) as year, MONTH(created_at) as month, DAY(created_at) as day, sum(total_leads) as total_leads, sum(total_agent_login) as total_agent_login"
            // )->groupBy(\DB::raw("DAY(created_at)"))->get();
 
 
            $query = \DB::table('lead_create_and_agent_login_records')->where('company_id', $value['id']);
 
            $date = \Carbon\Carbon::today();
            $tmp_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_leads');
 
            $tmp_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_leads');
            $tmp_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_leads');
            $tmp_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_leads');
            $tmp_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_leads');
            $tmp_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_leads');
            $tmp_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_leads');
 
            $tmp_data[$key]['day_7_14'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                        ->sum('total_leads');
 
            $tmp_data[$key]['day_14_30'] = (clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_leads');
 
            $tmp_data[$key]['month_2_4'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_leads');
 
            $tmp_data[$key]['month_4_6'] = (clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_leads');
 
 
            //login data
 
            $login_data[$key]['company_id'] = $value['id'];
 
            $login_data[$key]['day_1'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-1 days')))->sum('total_agent_login');
 
            $login_data[$key]['day_2'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-2 days')))->sum('total_agent_login');
            $login_data[$key]['day_3'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-3 days')))->sum('total_agent_login');
            $login_data[$key]['day_4'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-4 days')))->sum('total_agent_login');
            $login_data[$key]['day_5'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-5 days')))->sum('total_agent_login');
            $login_data[$key]['day_6'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-6 days')))->sum('total_agent_login');
            $login_data[$key]['day_7'] = (clone $query)->whereDate('created_at', date('Y-m-d', strtotime('-7 days')))->sum('total_agent_login');
 
            $login_data[$key]['day_7_14'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-7 days')))
                                            ->whereDate('created_at','>=', date('Y-m-d', strtotime('-14 days')))
                                            ->sum('total_agent_login') / 8);
 
            $login_data[$key]['day_14_30'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-d', strtotime('-14 days')))
                                        ->whereDate('created_at','>=', date('Y-m-d', strtotime('-30 days')))
                                        ->sum('total_agent_login') / 17);
 
            $login_data[$key]['month_2_4'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-2 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-4 months')))
                                        ->sum('total_agent_login') / 90);
 
            $login_data[$key]['month_4_6'] = intval((clone $query)->whereDate('created_at','<=', date('Y-m-t', strtotime('-4 months')))
                                        ->whereDate('created_at','>=', date('Y-m-01', strtotime('-6 months')))
                                        ->sum('total_agent_login') / 90);
 
        }
 
       
 
        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'),
 
            // 'franchise'=>model('FranchiseCompany')::where(
            //     'status',1
            // )->orderBy(
            //     'name'
            // )->pluck('name','id'),
 
            'franchise'=>$franchise,
            'auth_admin'=>auth_user('admin'),
            'lead_counter' => $tmp_data,
            'login_data' => $login_data
        ];
 
        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];
 
        return view('admin.member.index', $data);
    }

}
