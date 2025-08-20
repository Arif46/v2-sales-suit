<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\SalesSuiteTag;
use Auth;
use File; 
use Excel;
use DB;
use Schema;
use App\Exports\FeatureUsageExport;
 

class SalesSuitsController extends Controller
{
     
    public function index(Request $request)
    {

        $request->flash(); 

        $new_agent =model('SalesNewAgent')::where('status',0 ); 

        if($request->query('agency_name'))
        {
            $new_agent->where('agency_name','LIKE', '%'.trim($request->query('agency_name')).'%');
        }

        if($request->query('main_contact_person'))
        {
            $new_agent->where('main_contact_person','LIKE', '%'.trim($request->query('main_contact_person')).'%');
        }

         if($request->query('country_id')){

            $new_agent->where('country_id', $request->query('country_id'));

        } 

        if($request->query('agent_priority')){

            $new_agent->where('agent_priority', $request->query('agent_priority'));

        }   

        $priority_images=[
            'Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];


        $data=[

          'new_agent' => $new_agent->orderBy(
                'id','DESC'
            )->paginate(20),
          'countries'=>model('Country')::where(
                'status',1
            )->orderBy('name','ASC')->get(),

          'priority_images'=>$priority_images
        ];  

       return view('admin.sales_suits.index', $data);
    } 
    
    public function agency_remarks_delete($id)
    {
        $remarks=model('CompanyRemarks')::find($id);  
        $remarks->delete();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Sales Suits';
        $operation->summary     ='Deleted Remarks';
        $operation->action_type ='update';
        $operation->module_id   =$remarks->sales_lead_id; 
        $operation->user_id     = $admin->id; 
        $operation->save();
    }


    public function remarks_pin_update($id){

        $admin=Auth::guard('admin')->user();
        $remarks=model('CompanyRemarks')::find($id);

        if($remarks->pin_status==1){

            $remarks->pin_status=0;

        }else{ 
            $remarks->pin_status = 1; 
        }

        $remarks->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Sales Suits';
        $operation->summary     ='Remarks pin updated';
        $operation->action_type ='update';
        $operation->module_id   =$remarks->sales_lead_id; 
        $operation->user_id     = $admin->id; 
        $operation->save();

    } 


     public function statusUpdate($sval, $id)
    {
        $admin = Auth::guard('admin')->user();
        $current_time = Carbon::now()->toDateTimeString();
        $task = model('CommsTask')::find($id);
        $task_info =model('CommsTaskActivity')::where('task_id',$task->id)->orderBy('id','DESC')->first();
        if ($sval == 2 && $task->task_status==1) {
            $task_activity = new \App\Models\CommsTaskActivity;
            $task_activity->task_id = $task->id;
            $task_activity->start_time = $current_time;
            $task_activity->task_time = 0;
            $task_activity->save();
            $status = 'In Process';
        }elseif ($sval == 3) {
            $task_activity = model('CommsTaskActivity')::find($task_info->id);
            $task_activity->end_time = $current_time;
            $start  = new Carbon($task_activity->start_time);
            $end    = new Carbon($task_activity->end_time);
            $waste_time = $end->diffInMinutes($start);
            $c_time = $task_activity->task_time + $waste_time;
            $task_activity->task_time = $c_time;
            $task_activity->update();
            $status = 'Paused';
        }elseif ($sval == 2 && $task->task_status==3) {
            $task_activity = new \App\Models\CommsTaskActivity;
            $task_activity->task_id = $task->id;
            $task_activity->start_time = $current_time;
            $task_activity->task_time = $task_info->task_time;
            $task_activity->save();
            $status = 'Paused Start';
        }elseif ($sval == 4) {
            $task_activity = model('CommsTaskActivity')::find($task_info->id);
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
        $operation->module_type ='Sales Suits';
        $operation->summary     ='Status changed '.$status;
        $operation->action_type = $status;
        $operation->module_id   = $task->sales_lead_id; 
        $operation->user_id     = $admin->id;
        $operation->save();

    }

     public function getComment($task_id){
        $get_comment = model('CommsTaskRemark')::where('task_id',$task_id)->orderBy('pin_status','DESC')->orderBy('id','DESC')->get(); 
        return view('admin.sales_suits.task.get_comment',compact('get_comment'));  
    }


    public function remarks(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $task_remark = new \App\Models\CommsTaskRemark;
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

        $task =model('CommsTask')::find($task_remark->task_id);

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Sales Suits';
        $operation->summary     ='Task remarks created';
        $operation->action_type = 'add';
        $operation->module_id   = $task->sales_lead_id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        echo 'success';
    }


    public function task_comment_update($id, $value){

        $admin = Auth::guard('admin')->user();
        $remarks = model('CommsTaskRemark')::find($id);
        $remarks->remarks = $value;
        $remarks->update(); 

        $task =model('CommsTask')::find($remarks->task_id);


        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Sales Suits';
        $operation->summary     ='Task remarks updated';
        $operation->action_type = 'update';
        $operation->module_id   = $task->sales_lead_id; 
        $operation->user_id     = $admin->id;
        $operation->save();
        
    }

    public function pinUpdate($value,$id){
        $comment = model('CommsTaskRemark')::find($id);
        if ($value==1) {
            $comment->pin_status = 0;
        }
        else{
            $comment->pin_status = 1;
        }
        
        $comment->update();

    }




    public function list(Request $request)
    {

        

        $request->flash();
        //dd($request->query('agency_name'));

        $new_agent =model('SalesNewAgent')::with('agency_task')->where('status',0 );  

        if($request->query('agency_name'))
        {
            $new_agent->where('agency_name','LIKE', '%'.trim($request->query('agency_name')).'%');
        }

        if($request->query('main_contact_person'))
        {
            $new_agent->where('main_contact_person','LIKE', '%'.trim($request->query('main_contact_person')).'%');
        }

         if($request->query('country_id')){

            $new_agent->where('country_id', $request->query('country_id'));

        } 

        if($request->query('agent_priority')){

            $new_agent->where('agent_priority', $request->query('agent_priority'));

        }   

        $priority_images=[
            'Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];


        $data=[

          'new_agent' => $new_agent->orderBy(
                'id','DESC'
            )->paginate(5),
          'countries'=>model('Country')::where(
                'status',1
            )->orderBy('name','ASC')->get(),

          'priority_images'=>$priority_images
        ];  

        // dd($request->all());

       return view('admin.sales_suits.list', $data);
    } 


    public function profile($id){


      $auth_admin=auth_user('admin');
      $sales_details =model('SalesNewAgent')::find($id);

      $tags =model('SalesSuiteTag')::orderBy('tags','ASC')->get();  
 

       return view('admin.sales_suits.full_profile', compact('sales_details','auth_admin','tags'));
    }


    public function image_store(Request $request)
    {
         
        $admin = Auth::guard('admin')->user();
        $sales_details =model('SalesNewAgent')::find($request->sales_agency_id);  

        if($request->img != ''){  
            if($sales_details->profile_image_id){
                delete_aws_media($sales_details->profile_image_id); 
            } 
            $media=upload_aws_media($request->img,[ 
                 'model' =>get_class($sales_details),
                 'model_id'=>$sales_details->id
                ]);
            $sales_details->profile_image_id=$media->id;
            $sales_details->update();
 

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='profile image';
            $operation->action_type = 'updated';
            $operation->module_id   = $sales_details->id; 
            $operation->user_id     = $admin->id;
            $operation->save();
        } 
        return back()->with('success', 'Successfully Updated!');
    }


    public function application_accept($id)
    {
        $admin=auth_user('admin');

        $sales_details = model('SalesNewAgent')::find($id);
        
        if (empty($sales_details->accept_status)) {
            $sales_details->accept_status = 1;
            $sales_details->accepted_supervisor_by = $admin->id;
            $sales_details->accepted_at = now();
            $sales_details->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='accepted';
            $operation->action_type = 'updated';
            $operation->module_id   = $sales_details->id; 
            $operation->user_id     = $admin->id;
            $operation->save();
        }
        return redirect()->back()->with('success','Updated Successfully');
    }




     public function converted($id)
    {
        $admin=auth_user('admin');

        $sales_details = model('SalesNewAgent')::find($id);
        
        $company = \App\Models\Company::create([
            'name'           => $sales_details->agency_name, 
            'country_id'     => $sales_details->country_id,
            'business_email' => $sales_details->business_email, 
            'business_contact_country_id'=> $sales_details->phone_country_id,
            'business_contact'=> $sales_details->phone,
            'website'         => $sales_details->website,
            'key_contact_name'=> $sales_details->main_contact_person,
            'key_contact_designation'=> $sales_details->designation,
            'key_contact_country_id' => $sales_details->phone_country_id,
            'key_contact_email'      => $sales_details->email,
            'key_contact_no'         => $sales_details->phone, 
            'apply_preference_status'=> 1,
            'company_type' => 0,
            'portal_access'=> 1,
            'has_demo'     => 1,
            'status'       => 1,
            'priority'     => 'Highest Priority',
            'expired_date' => now()->addDays(30),
            'auto_invoice_date' => now()->addDays(21),
            'has_training' => 1,
            'is_trial'     => 1,
            'is_invoice'   => 0,
            'membership'   => 3,
            'create_by'    => 0
        ]);

        $sales_details->company_id =$company->id;
        $sales_details->status =1;
        $sales_details->update(); 


        $agent= model('Agent')::create([
            'name'=>$sales_details->main_contact_person,
            'email'=>$sales_details->email,
            'password'=>bcrypt('bangladesh123'),
            'verified'=>0,
            'token'=>\Illuminate\Support\Str::random(50),
            'status'=>1,
            'active_status'=>0,
            'type'=>1,
            'primary'=>1,
            'company_id'=>$company->id
        ]);


        $default_permission_for_super_admin=model('DefaultPermission')::where([
            'user_role_id'=>1
        ])->pluck('permission_id')->toArray();

        $agent->givePermissionTo($default_permission_for_super_admin);

        
        $roles = model('Role')::where('guard_name','agent')->where('company_id',0)->get();
        if (count($roles)>0) {
            foreach ($roles as $key => $value) {
                $company_roles = model('CompanyRole')::where('company_id',$agent->company_id)->where('role_id',$value->id)->first();
                if (empty($company_roles)) {
                    $data = new \App\Models\CompanyRole;
                    $data->company_id = $agent->company_id;
                    $data->role_id = $value->id;
                    $data->save();
                }
            }
        }


        $agent_information= model('AgentInformation')::create([
            'agent_id'=>$agent->id,
            /*'office_id'=>$office->id,*/
            'given_name'=>$sales_details->main_contact_person,
            'family_name'=>$sales_details->main_contact_person,
            'dob'=>NULL,
            'gender'=>NULL,
            'contact_country_id'=>$sales_details->phone_country_id,
            'contact'=>$sales_details->phone,
            'designation'=>$sales_details->designation,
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
            'present_address'=>NULL,
            'permanent_address'=>NULL,
            'emergency_contact'=>json_encode([
                "name"=>NULL,
                "contact"=>NULL,
                "address"=>NULL,
                "relation"=>NULL
            ]),
            'level'=>3,
            'added_by'=>0,
            'joining_date'=>now()->toDateString()
        ]);



        $agent_role= model('AgentRole')::create([
            'role_id'=>1,
            'company_id'=>$company->id,
            'agent_id'=>$agent->id,
            /*'office_id'=>$office->id*/
        ]);


        \Mail::to(
            $agent->email
        )->bcc(
            "info@samsglobal.co.uk"
        )->send(new \App\Mail\MemberSignupConfirmation($agent)); 


        $str = "company-".$company->id;
        $folderPath =   public_path('uploads/'.$str);
        if (!File::exists($folderPath)){
            File::makeDirectory($folderPath, 0777, true, true);
        }


        $channel = model('Channel')::where('status',1)->get();
        foreach ($channel as $key => $value) {
            $value->companies()->attach($company->id);
        }

        $crm_channel = model('Crm_Channel')::where('status',1)->get();
        foreach ($crm_channel as $key => $value1) {
            $value1->companies()->attach($company->id);
        }

        $TaskCategory = model('TaskCategory')::where('status',1)->get();
        foreach ($TaskCategory as $key => $tc) {
            $tc->companies()->attach($company->id);
        }
        $Country = model('Country')::all();
        foreach ($Country as $key => $row) {
            $row->companies()->attach($company->id);
            //$row->market_companies()->attach($company->id);
        } 

        
        return redirect()->back()->with('success','Successfully converted. A sign up request has been sent to the agents email.');
    }


    public function importExcelFile(Request $request){ 
        
        //validate the xls file
        $this->validate($request, array(
            'file'      => 'required'
        ));

        $admin=auth_user('admin');
 
        if($request->hasFile('file')){
            $extension = File::extension($request->file->getClientOriginalName());
            if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {
 
                $path = $request->file->getRealPath();
                $data = Excel::load($path, function($reader) {
                })->get(); 
                
                
                if(!empty($data) && $data->count()){
                    $sales_suites = [];
                    $insertData = '';
 
                    foreach ($data as $key => $value) {
                        // dd($value->agency_name);


                        $country_sort_name = model('Country')::where('id',$value->country)->select('id','iso_3166_3')->first(); 
                        $count=0;

                        $count = model('SalesNewAgent')::where('country_id',$value->country)->count();

                        $lead_no =++$count;
                        //$new_lead_ref_no = $country_sort_name->iso_3166_3.'00'.$lead_no;
                        if($value->agency_name){
                            $sales_suites[] = [
                            'agency_name'      => $value->agency_name,
                            'business_email'   => $value->business_email,
                            'country_id'       => $value->country,
                            'website'          => $value->website,
                            'type'             => $value->type,
                            'channel_id'       => $value->channel,
                            'main_contact_person' => $value->contact_person,
                            'designation'      => $value->designation,
                            'phone_country_id' => $value->phone_country,
                            'phone'            => $value->phone,
                            'email'            => $value->email,
                            'reference'        => $value->reference,
                            'lead_ref_no'      => $country_sort_name->iso_3166_3.'00'.$lead_no,  
                            'created_by'       => $admin->id,
                            
                            ];
                        }

                        
                        $insertData = DB::table('sales_new_agents')->insert($sales_suites); 
                        
                    }

                    if ($insertData != '') {
                        return redirect()->back()->with('success','Your Data has successfully imported');
                    }else {                        
                         
                        return redirect()->back()->with('error','Error inserting the data..');
                    } 
                    
                }
 
                return back();
 
            }else { 
                 return redirect()->back()->with('error','File is a '.$extension.' file.!! Please upload a valid xls/csv file..!!');
            }
        }
    }


    public function tags(Request$request){ 

        $this->validate($request, array(
            'tags' => 'required'
        ));

         $tags=$request->tags;
         $sales_id =$request->sales_id;

         model('SalesSuiteTag')::where('sales_lead_id',$sales_id)->delete();

            if(is_array($tags)){

                foreach($tags as $row){ 
                $multi_tags = new SalesSuiteTag;
                $multi_tags->sales_lead_id = $sales_id;
                $multi_tags->tags     = $row; 
                $multi_tags->save();
                }  
            }  

            return redirect()->back()->with('success','successfully saved');

    }

    public function featureAnalysis()
    {
        $features = [
            ['label' => 'leads', 'table' => 'leads', 'company_column' => 'company_id', 'join_leads' => false],
            ['label' => 'subagentLeads', 'table' => 'leads', 'company_column' => 'company_id', 'join_leads' => false, 'whereNotNull' => 'subagent'],
            ['label' => 'referral', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 24]],
            //['label' => 'studentQuality', 'table' => 'leads', 'company_column' => 'company_id', 'join_leads' => false, 'whereNotNull' => 'potential_status'],
            //['label' => 'enrollment', 'table' => 'enrollments', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'facebookLeads', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 1]],
            ['label' => 'importedLeads', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 22]],
            ['label' => 'qForm', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 19]],
            ['label' => 'comms', 'table' => 'crm', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['crm_type' => 'crm']],
            ['label' => 'reminders', 'table' => 'reminders', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'tasks', 'table' => 'tasks', 'company_column' => 'company_id', 'join_leads' => false],
            ['label' => 'membershipFees', 'table' => 'lead_initial_payments', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'remarks', 'table' => 'lead_remarks', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'applicationServices', 'table' => 'apply_applications', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'emailCampaign', 'table' => 'batch_emails', 'company_column' => 'company_id', 'join_leads' => false],
            ['label' => 'events', 'table' => 'events', 'company_column' => 'company_id', 'join_leads' => false],
        ];

        // Get eligible companies
        $companies = DB::table('companies as c')
            ->whereNotIn('c.id', [7,2192])
            ->whereIn('membership', [2, 3, 6])
            ->where('expired_date', '>', now())
            ->select('c.id as company_id', 'c.name as company_name', 'c.expired_date')
            ->get()
            ->keyBy('company_id');

        $report = [];

        // Initialize report
        foreach ($companies as $company) {
            $report[$company->company_id] = [
                'company_id' => $company->company_id,
                'company_name' => $company->company_name,
                'expired_date' => $company->expired_date,
            ];
        }

        foreach ($features as $feature) {
            $label = $feature['label'];
            $table = $feature['table'];
            $column = $feature['company_column'];
            $joinLeads = $feature['join_leads'] ?? false;

            if (!Schema::hasTable($table)) {
                continue;
            }

            // Get usage data
            if ($joinLeads) {
                $query = DB::table($table . ' as t')
                    ->join('leads as l', 't.lead_id', '=', 'l.id')
                    ->select('l.company_id', DB::raw('COUNT(*) as usage_count'))
                    ->groupBy('l.company_id');
            
                // Apply where conditions if defined
                if (!empty($feature['where'])) {
                    foreach ($feature['where'] as $col => $val) {
                        $query->where("t.$col", $val);
                    }
                }
            
                if (!empty($feature['whereNotNull'])) {
                    $query->whereNotNull("t." . $feature['whereNotNull']);
                }
            
                $usageData = $query->get()->keyBy('company_id');
            
            } else {
                $query = DB::table($table)
                    ->select($column . ' as company_id', DB::raw('COUNT(*) as usage_count'))
                    ->groupBy($column);
            
                if (!empty($feature['where'])) {
                    foreach ($feature['where'] as $col => $val) {
                        $query->where($col, $val);
                    }
                }
            
                if (!empty($feature['whereNotNull'])) {
                    $query->whereNotNull($feature['whereNotNull']);
                }
            
                $usageData = $query->get()->keyBy('company_id');
            }

            // First pass: populate counts
            foreach ($report as $companyId => &$company) {
                $company[$label . '_count'] = $usageData[$companyId]->usage_count ?? 0;
            }

            // Calculate total count for this feature
            $totalCount = array_sum(array_column($report, $label . '_count'));

            // Second pass: calculate percentage
            foreach ($report as &$company) {
                $count = $company[$label . '_count'];
                $company[$label . '_percent'] = $totalCount > 0
                    ? round(($count / $totalCount) * 100, 2)
                    : 0;
            }
        }

        return view('admin.feature-usage', [
            'report' => $report,
            'features' => $features,
        ]);
    }

    public function exportFeatureUsageReport()
    {
        $features = [
            ['label' => 'leads', 'table' => 'leads', 'company_column' => 'company_id', 'join_leads' => false],
            ['label' => 'subagentLeads', 'table' => 'leads', 'company_column' => 'company_id', 'join_leads' => false, 'whereNotNull' => 'subagent'],
            ['label' => 'referral', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 24]],
            //['label' => 'studentQuality', 'table' => 'leads', 'company_column' => 'company_id', 'join_leads' => false, 'whereNotNull' => 'potential_status'],
            //['label' => 'enrollment', 'table' => 'enrollments', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'facebookLeads', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 1]],
            ['label' => 'importedLeads', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 22]],
            ['label' => 'qForm', 'table' => 'lead_sources', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['channel' => 19]],
            ['label' => 'comms', 'table' => 'crm', 'company_column' => 'company_id', 'join_leads' => true, 'where' => ['crm_type' => 'crm']],
            ['label' => 'reminders', 'table' => 'reminders', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'tasks', 'table' => 'tasks', 'company_column' => 'company_id', 'join_leads' => false],
            ['label' => 'membershipFees', 'table' => 'lead_initial_payments', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'remarks', 'table' => 'lead_remarks', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'applicationServices', 'table' => 'apply_applications', 'company_column' => 'company_id', 'join_leads' => true],
            ['label' => 'emailCampaign', 'table' => 'batch_emails', 'company_column' => 'company_id', 'join_leads' => false],
            ['label' => 'events', 'table' => 'events', 'company_column' => 'company_id', 'join_leads' => false],
        ];

        // Get eligible companies
        $companies = DB::table('companies as c')
            ->whereNotIn('c.id', [7,2192])
            ->whereIn('membership', [2, 3, 6])
            ->where('expired_date', '>', now())
            ->select('c.id as company_id', 'c.name as company_name', 'c.expired_date')
            ->get()
            ->keyBy('company_id');

        $report = [];

        // Initialize report
        foreach ($companies as $company) {
            $report[$company->company_id] = [
                'company_id' => $company->company_id,
                'company_name' => $company->company_name,
                'expired_date' => $company->expired_date,
            ];
        }

        foreach ($features as $feature) {
            $label = $feature['label'];
            $table = $feature['table'];
            $column = $feature['company_column'];
            $joinLeads = $feature['join_leads'] ?? false;

            if (!Schema::hasTable($table)) {
                continue;
            }

            // Get usage data
            if ($joinLeads) {
                $query = DB::table($table . ' as t')
                    ->join('leads as l', 't.lead_id', '=', 'l.id')
                    ->select('l.company_id', DB::raw('COUNT(*) as usage_count'))
                    ->groupBy('l.company_id');
            
                // Apply where conditions if defined
                if (!empty($feature['where'])) {
                    foreach ($feature['where'] as $col => $val) {
                        $query->where("t.$col", $val);
                    }
                }
            
                if (!empty($feature['whereNotNull'])) {
                    $query->whereNotNull("t." . $feature['whereNotNull']);
                }
            
                $usageData = $query->get()->keyBy('company_id');
            
            } else {
                $query = DB::table($table)
                    ->select($column . ' as company_id', DB::raw('COUNT(*) as usage_count'))
                    ->groupBy($column);
            
                if (!empty($feature['where'])) {
                    foreach ($feature['where'] as $col => $val) {
                        $query->where($col, $val);
                    }
                }
            
                if (!empty($feature['whereNotNull'])) {
                    $query->whereNotNull($feature['whereNotNull']);
                }
            
                $usageData = $query->get()->keyBy('company_id');
            }

            // First pass: populate counts
            foreach ($report as $companyId => &$company) {
                $company[$label . '_count'] = $usageData[$companyId]->usage_count ?? 0;
            }

            // Calculate total count for this feature
            $totalCount = array_sum(array_column($report, $label . '_count'));

            // Second pass: calculate percentage
            foreach ($report as &$company) {
                $count = $company[$label . '_count'];
                $company[$label . '_percent'] = $totalCount > 0
                    ? round(($count / $totalCount) * 100, 2)
                    : 0;
            }
        }

        return Excel::download(new FeatureUsageExport($report, $features), 'feature_usage_report.xlsx');

    }
 
}
