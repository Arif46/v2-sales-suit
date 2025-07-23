<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Models\Admin;
use App\Models\Applyuser;
use Barryvdh\DomPDF\Facade\Pdf;

class ModalController extends Controller{

    public function get(Request $request, $name){

        $carbon=new \Carbon\Carbon;
        $admin=\Auth::guard('admin')->user();

        $data=[
            'name'=>$name,
            'carbon'=>$carbon,
            'admin'=>$admin
        ];

        if($name=='admin_add_market_country'){

            $company=model('Company')::find($request->company_id);

            $market_country_ids=$company->market_countries()->pluck('countries.id')->toArray();

            $countries=model('Country')::select(
                'id', 'name', 'iso_3166_2'
            );

            if(count($market_country_ids)){

                array_unshift($market_country_ids, 'id');
                $fields=implode(",", $market_country_ids);
                $countries->orderByRaw("FIELD({$fields}) DESC");

            }

            //\Log::info($fields);

            $data['company']=$company;

            $data['countries']=$countries->orderBy(
                'name'
            )->get();

            $data['market_country_ids']=$company->market_countries()->pluck('countries.id')->toArray();

        }elseif($name=="sams_invoice_details"){

            $data['invoice']=model('SamsInvoice')::with('company')->find($request->invoice_id);

        }elseif($name=="sams_invoice_details_n"){

            $data['invoice']=model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find($request->invoice_id);
            $data['bank_info'] = model('SamsBankAccount')::first();

        }elseif($name=="change_password"){

        }elseif($name=="add_company_user"){

            $data['company_id']=$request->company_id;

        }elseif($name=="admin_create_invoice"){

            $data['company']=model('Company')::find($request->company_id);

        }elseif($name=="admin_add_agreements"){

            $data['company_id']=$request->company_id;
            $data['countries']=model('Country')::select(
                'id', 'name'
            )->orderBy('name')->get();

        }elseif($name=="admin_edit_agreements"){

            $data['agreement']=model('CompanyAgreement')::find($request->agreement_id);
            $data['countries']=model('Country')::select(
                'id', 'name'
            )->orderBy('name')->get();

        }elseif($name=="admin_delete_agreements"){

            $data['agreement']=model('CompanyAgreement')::find($request->agreement_id);

        }elseif($name=="default_permissions"){

            $role=model('Role')::find($request->role_id);

            $data['role']=$role;
            $data['permissions']=model('Permission')::where('status', 1)->orderBy('parent_id')->get();
            $data['default_permissions']=model('DefaultPermission')::where(
                'user_role_id', $role->id
            )->pluck('permission_id')->toArray();

        }elseif($name=="requested_date_form"){

             $data['company_details'] = model('Company')::find($request->company_id);

        }elseif($name=="requested_date_approve"){

             $data['company_details'] = model('Company')::find($request->company_id);

        }elseif($name=="add_ticket_form"){

            //$data['products']= model('TicketProduct')::where('status',1)->orderBy('name','ASC')->get();
             // $data['priority']=model('TicketPriority')::orderBy('id','ASC')->get();

             $data['problem_area']=model('ProblemArea')::where('parent_id',0)->orderBy('area','ASC')->get();

            // $data['department_type']=model('TicketDepartment')::where('status',1)->orderBy('department','ASC')->get(); 

            $data['users']=model('Admin')::orderBy('name','ASC')->get();
            $data['tags']=model('TkTag')::orderBy('title','ASC')->get();

        }elseif($name=="edit_ticket_form"){ 

            $data['ticket']=model('ManageTicket')::find($request->ticket_id);
            $data['department_type']=model('TicketDepartment')::where('status',1)->orderBy('department','ASC')->get();
            $data['products']=model('TicketProduct')::where('status',1)->orderBy('name','ASC')->get();
            $data['users']=model('Admin')::where('status',1)->orderBy('name','ASC')->get();
            $data['priority']=model('TicketPriority')::orderBy('id','ASC')->get();

            $data['tags']=model('TkTag')::orderBy('title','ASC')->get();

            $data['tagsList']=model('ManageTicket')::find($request->ticket_id)->ticketTags->pluck('t_tag_id');

        }elseif($name=="edit_ticket_status_form"){ 
            $data['ticket']=model('ManageTicket')::find($request->ticket_id); 

        }elseif($name=="ticket_comment"){
            
            $data['ticket']=model('ManageTicket')::find($request->ticket_id);  

        }elseif($name=="reopen_ticket"){ 

            $data['ticket']=model('ManageTicket')::find($request->ticket_id); 

        }elseif($name=="add_edit_package_addon"){

            if($request->id){
                $data['package_addon']=model('PackageAddon')::find($request->id);
            }else{
                $data['package_addon']=new \App\Models\PackageAddon;
            }

            $data['packages']=model('Package')::where([
                'status'=>1
            ])->select(
                'id', 'name'
            )->pluck('name', 'id');

            $data['unit_types']=[
                'number'=>'Number',
                'GB'=>'GB'
            ];

            $data['feature_types']=[
                'user'=>'User',
                'email'=>'Email',
                'storage'=>'Storage',
            ];

        }elseif($name=="create_billing_invoice"){

            $data['packages']=model('Package')::where([
                'status'=>1
            ])->where('id','!=',1)->orderBy('id')->pluck('name', 'id');

            if(auth_user('admin')->id == 65){
                $data['companies']=model('Company')::where('id', 7)->orderBy(
                    'name'
                )->pluck('name', 'id');

            }else{
                $data['companies']=model('Company')::orderBy(
                    'name'
                )->pluck('name', 'id');
            }


        }elseif($name=="invoice_send_email"){

            $data['invoice_id']=$request->invoice_id;

        }elseif($name=="change_demo_appointment_status"){

            $appointment=model('Appointment')::find($request->appointment_id);
            $demo_booking=$appointment->demo_booking;

            $data['appointment']=$appointment;
            $data['demo_booking']=$demo_booking;


            $data['admins']=model('Admin')::where([
                'status'=>1
            ])->orderBy('name')->get();

            //$data['length']=range(10, 120, 10);
            $data['length']=[
                30, 45, 60
            ];

            $data['admin']=cn($demo_booking, 'time_slot.admin', NULL);

            $data['auth_admin_timezone']=cn($admin, 'last_logged_timezone', 'UTC');
            $data['appointment_timezone']=cn($appointment, 'timezone', 'UTC');

            //info($data['appointment_timezone']);

        }elseif($name=="update_admin_list_password"){
            $data['admin']=model('Admin')::find($request->admin_id);

        }elseif($name=="create_permission"){ 


        }elseif($name=="edit_permission"){
            $permission =model('Permission')::find($request->permission_id);
            $data['permission']= $permission;
            $data['parent']=model('Permission')::where([
                'parent_id'=>0,
                'guard_name'=>$permission->guard_name
            ])->orderBy('name','ASC')->get();

        }elseif($name=="add_new_sales_agent"){ 
            $data['countries']=model('Country')::where(
                'status',1
            )->orderBy('name','ASC')->get();
            $data['nationalities'] = model('Country')::orderBy('name', 'ASC')->whereNotIn('capital', ['Antartica'])->get();
            $data['channel'] = model('Channel')::where('status', 1)->orderBy('name', 'ASC')->get();


        }elseif($name=="edit_new_sales_agent"){ 

            $data['sales_agency']=model('SalesNewAgent')::find($request->agency_id);
            $data['countries']=model('Country')::where(
                'status',1
            )->orderBy('name','ASC')->get();
            $data['nationalities'] = model('Country')::orderBy('name', 'ASC')->whereNotIn('capital', ['Antartica'])->get();
            

        }elseif($name=="agency_remarks"){ 
            $data['sales_agency']=model('SalesNewAgent')::find($request->id);

        }elseif($name=="edit_agency_remarks"){ 
            $data['remarks']=model('CompanyRemarks')::find($request->id);

        }elseif($name=="add_agency_comms"){

            $data['sales_agency']=model('SalesNewAgent')::find($request->id);
            $data['channels'] = model('Crm_Channel')::where('status', 1)->orderBy('name', 'asc')->get();
            $data['purposes'] = model('CompanyComsPurpose')::where('status', 1)->orderBy('name', 'asc')->get();

        }elseif($name=="edit_agency_comms"){ 
            
            $data['comms']=model('CompanyComms')::find($request->id);

            $data['channels'] = model('Crm_Channel')::where('status', 1)->orderBy('name', 'asc')->get();
            $data['purposes'] = model('CompanyComsPurpose')::where('status', 1)->orderBy('name', 'asc')->get();

        }elseif($name=="add_agency_task"){

            $data['sales_agency']=model('SalesNewAgent')::find($request->id);
            $data['taskType'] = model('CompanyTaskType')::where('status', 1)->orderBy('name', 'asc')->get();
            $data['admins'] = model('Admin')::where('status', 1)->orderBy('name','asc')->get();

            $task_times=[];  

            $task_open_time=strtotime('9:00 am');
            $task_close_time=strtotime('5:30 pm');

            for($i=$task_open_time; $i<$task_close_time; $i+=1800){

                array_push($task_times, date("h:i A", $i));

            }

            $data['task_times']=$task_times;

        }elseif($name=="edit_agency_task"){ 

            $data['task']=model('CommsTask')::find($request->id);
            $data['taskType'] = model('CompanyTaskType')::where('status', 1)->orderBy('name', 'asc')->get();
            $data['admins'] = model('Admin')::where('status', 1)->orderBy('name','asc')->get();

            $task_times=[];  

            $task_open_time=strtotime('9:00 am');
            $task_close_time=strtotime('5:30 pm');

            for($i=$task_open_time; $i<$task_close_time; $i+=1800){

                array_push($task_times, date("h:i A", $i));

            }

            $data['task_times']=$task_times;

        }elseif($name=="view_agency_task"){ 

            $data['admin_id'] = $admin->id;
            $data['task']=model('CommsTask')::with('task_activity_last')->find($request->id);
            //info($data['task']);
            $data['get_comment'] = model('CommsTaskRemark')::where('task_id',$id)->orderBy('pin_status','DESC')->orderBy('id','DESC')->get();
            $data['acivities'] = model('AdminCrudOperation')::where('module_type', 'Agency CommsTasks')->where('module_id', $request->id)->orderBy('id', 'desc')->get();

        }elseif($name=="company_wise_franchise_user"){  

            $data['franchise_company']=model('FranchiseCompany')::find($request->company_id); 

        }elseif($name=="edit_company_wise_franchise_user"){  

            $data['apply_user']=model('Applyuser')::find($request->apply_id); 
            $data['franchise_company']=model('FranchiseCompany')::find($request->company_id); 

        }elseif($name =="invoice_payment_status_change"){
 
           $data['invoices'] = model('SamsInvoice')::find($request->id);
           
           
        }elseif($name =="invoice_payment_status_cancel"){ 

           $data['invoices'] = model('SamsInvoice')::find($request->id); 
          
        }elseif($name=="admin_role_create"){
            $data['permissions'] = model('Permission')::with(['child'])->where('guard_name', 'admin')->where('status',1)->where('is_crm',1)->where('parent_id', 0)->get();
        }elseif($name == "create_remarks"){
            $data['company_id'] = $request->company_id;
        }else $name='default';

        return view("admin.modal_pages.{$name}", $data);

    }


    public function post(Request $request, $name){

        $admin=\Auth::guard('admin')->user();
        $carbon=new \Carbon\Carbon;

        if($name=='admin_add_market_country'){

            $validator=\Validator::make($request->all(), [
                'company_id'=>'required',
                'country_ids'=>'required|array'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $company=model('Company')::find($request->company_id);
            $company->market_countries()->sync($request->country_ids);

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Destination';
            $operation->summary     ='destination market country created';
            $operation->action_type ='add';
            $operation->module_id   = $company->id; 
            $operation->user_id     = $admin->id;
            $operation->save();

            return ['msg'=>'Market countries updated successfully!.'];

        }elseif($name=="change_password"){

            $validator=\Validator::make($request->all(), [
                'old_password'=>'required',
                'new_password'=>'required',
                'confirm_password'=>'required|same:new_password'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $admin=auth_user('admin');

            if(\Hash::check($request->old_password, $admin->password)){

                 $admin->password=\Hash::make($request->new_password);
                 $admin->save();
                 
                 return ['msg'=>'Login password updated successfully!.'];

            }else return response(['msg'=>'Old password do not match'], 403);

        }elseif($name=="add_company_user"){

            $validator=\Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|max:255|unique:agents',
                'password' => 'required|confirmed'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $user = new \App\Models\Agent;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->type = 2;
            $user->password = bcrypt($request->password);
            $user->company_id = $request->company_id;
            $user->save();

            /*$subagent_user = new \App\Models\SubagentUser;
            $subagent_user->subagent_id = $request->subagent_id;
            $subagent_user->agent_id = $user->id;
            $subagent_user->added_by = NULL;
            $subagent_user->save();

            $operation = new \App\Models\CrudOperation;
            $operation->module_type = 'subsubagent_users';
            $operation->action_type = 'insert';
            $operation->module_id = $subagent_user->id;
            $operation->login_record = NULL;
            $operation->save();

            $operation = new \App\Models\CrudOperation;
            $operation->module_type = 'agents';
            $operation->action_type = 'insert';
            $operation->module_id = $user->id;
            $operation->login_record = NULL;
            $operation->save();*/

            return ['msg'=>"Company User Created Successfully!."];

        }elseif($name=="admin_add_agreements"){

            $validator=\Validator::make($request->all(), [
                'start_date' => 'required',
                'end_date' => 'required',
                'tier' => 'required',
                'file'=>'nullable|file|mimes:jpeg,jpg,png,pdf',
                'territory'=>'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $ca = new \App\Models\CompanyAgreement;
            $ca->company_id = $request->company_id;
            $ca->start_date = now()->parse($request->start_date);
            $ca->end_date = now()->parse($request->end_date);
            $ca->tier = $request->tier;
            $ca->added_by = $admin->id;
            
            if ($request->territory) {
                $ca->territory = json_encode($request->territory,true);
            }else{
                $ca->territory = "[]";
            }

            if($request->file !=''){
                $aws_media=upload_aws_media($request->file, [
                    'model'=>get_class($ca),
                    'model_id'=>$ca->id,
                    'document_type'=>'others',
                    'creator_type'=>'admin',
                    'creator_id'=>$admin->id
                ]);
                $ca->aws_media_id=$aws_media->id;
            }
            $ca->save();

            return ['msg'=>"Created Successfully!."];

        }elseif($name=="admin_edit_agreements"){

            $validator=\Validator::make($request->all(), [
                'id' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'tier' => 'required',
                'file'=>'nullable|file|mimes:jpeg,jpg,png,pdf',
                'territory'=>'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $ca = \App\Models\CompanyAgreement::find($request->id);
            $ca->start_date = now()->parse($request->start_date);
            $ca->end_date = now()->parse($request->end_date);
            $ca->tier = $request->tier;
            $ca->updated_by = $admin->id;
            if ($request->territory) {
                $ca->territory = json_encode($request->territory,true);
            }else{
                $ca->territory = "[]";
            }

            if($request->file !=''){
                if ($ca->aws_media_id) {
                    update_aws_media(
                        $ca->aws_media_id,
                        $request->file
                    );
                }else{
                    $aws_media=upload_aws_media($request->file, [
                        'model'=>get_class($ca),
                        'model_id'=>$ca->id,
                        'document_type'=>'others',
                        'creator_type'=>'admin',
                        'creator_id'=>$admin->id
                    ]);
                    $ca->aws_media_id=$aws_media->id;
                }
            }
            $ca->update();

            return ['msg'=>"Updated Successfully!."];

        }elseif($name=="admin_delete_agreements"){

            $validator=\Validator::make($request->all(), [
                'id' => 'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $ca = \App\Models\CompanyAgreement::find($request->id);
            $ca->delete();

            return ['msg'=>"Deleted Successfully!."];

        }elseif($name=="update_default_permission"){

            $validator=\Validator::make($request->all(), [
                'role_id'=>'required|exists:roles,id',
                'permission_id'=>'required',
                'checked'=>'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $role=model('Role')::find($request->role_id);

            $permission_exists=model('DefaultPermission')::where([
                'permission_id'=>$request->permission_id,
                'user_role_id'=>$role->id
            ])->exists();

            if($request->checked=="true" && empty($permission_exists)){

                model('DefaultPermission')::create([
                    'permission_id'=>$request->permission_id,
                    'user_role_id'=>$role->id,
                    'added_by'=>1,
                    'status'=>1,
                    'created_at'=>now()
                ]);

            }elseif($permission_exists){

                model('DefaultPermission')::where([
                    'permission_id'=>$request->permission_id,
                    'user_role_id'=>$role->id
                ])->delete();

            }

            /* Code to assign default permission to current user */

            $role_related_agent_ids=model('AgentRole')::where([
                'role_id'=>$role->id
            ])->pluck('agent_id')->unique();

            if($request->checked=="true"){

                $insert_data=[];

                foreach($role_related_agent_ids as $agent_id){

                    $agent_permission_not_exists=\DB::table('model_has_permissions')->where([
                        'permission_id'=>$request->permission_id,
                        'model_id'=>$agent_id,
                        'model_type'=>'App\Models\Agent'
                    ])->doesntExist();

                    if($agent_permission_not_exists){

                        array_push($insert_data, [
                            'permission_id'=>$request->permission_id,
                            'model_id'=>$agent_id,
                            'model_type'=>'App\Models\Agent'
                        ]);

                    }

                }

                \DB::table('model_has_permissions')->insert($insert_data);

            }else{

                \DB::table('model_has_permissions')->where([
                    'permission_id'=>$request->permission_id,
                    'model_type'=>'App\Models\Agent'
                ])->whereIn(
                    'model_id', $role_related_agent_ids
                )->delete();

            }

            /* Code to assign default permission to current user */

            return ['msg'=>'Default permission status is updated to this selected role.'];

        }elseif($name=="requested_date_form"){
            
             $validator=\Validator::make($request->all(), [
                'requested_date'=>'required' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $company=model('Company')::find($request->company_id); 

            $company->requested_date = now()->parse($request->requested_date);
            $company->requested_by   = $admin->id;
            $company->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Members';
            $operation->summary     ='add requested date';
            $operation->action_type ='add';
            $operation->module_id   =$request->company_id; 
            $operation->user_id     = $admin->id;
            $operation->save();

            return ['msg'=>'Requested Date successfully saved!.'];

        }elseif($name=="requested_date_approve"){

             $company=model('Company')::find($request->company_id);
             $requested_date = $company->requested_date;

             $company->expired_date   = $requested_date;
             $company->requested_date = NULL;
             $company->requested_by   = NULL;

             $company->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Members';
            $operation->summary     ='approved requested date';
            $operation->action_type ='approved';
            $operation->module_id   =$request->company_id; 
            $operation->user_id     = $admin->id;
            $operation->save();

             return ['msg'=>'Requested Date Approved Successfully!.'];

        }elseif($name=="add_ticket_form"){

            // info($request->all());  

            $validator=\Validator::make($request->all(), [
                //'subject'         =>'required',
                //'product_id'      =>'required',  
                //'priority'        =>'required',  
                //'department_type' =>'required', 
                'problem_area_id'=>'required', 
                'attachment'      =>'nullable|array' 
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            } 
 
            $tickets =new \App\Models\ManageTicket; 
            //$tickets->subject         = $request->subject;
            //$tickets->product_id      = $request->product_id;
            //$tickets->priority        = $request->priority;
            //$tickets->department_type = $request->department_type;
            $tickets->problem_area_id   = $request->problem_area_id;
            $tickets->child_problem_area_id   = $request->child_problem_area_id;
            $tickets->description     = $request->description;
            

            // if($request->on_behalf_of){ 
            //     $tickets->requester_id= $request->on_behalf_of; 
            // } 

            $tickets->creator_admin_id= $admin->id; 
            $tickets->status          = 'open';


            if($request->assigned_to){
                $tickets->assigned_to = $request->assigned_to;
                $tickets->status      = 'assigned';
            }

            

            //$tickets->ticket_number =uniqid();
            $tickets->ticket_number = ticketNoGenerate();
           

            //$deparment_name = model('TicketDepartment')::where('id',$request->department_type)->pluck('department'); // select department name for ticket number generate

            //$tickets->creator_type = strtoupper(substr($deparment_name[0],0,1));  // First String Department Name 

            $tickets->save(); 
             

            //Ticket Number generate 
            //$new_ticket = model('ManageTicket')::find($tickets->id); 

            //$count=0;

            //$count = model('ManageTicket')::where('creator_type',substr($deparment_name[0],0,1))->count();  
            //$ticket_number = $count++; 

            //$new_ticket->ticket_number = strtoupper(substr($deparment_name[0],0,1)).$ticket_number; 

            //$new_ticket->update();



             
             // Multiple Attachment 
            foreach($request->attachment as $file) {

                if($file instanceof \Illuminate\Http\UploadedFile){
                    upload_aws_media($file, [ 
                     'model' =>get_class($tickets),
                     'model_id'=>$tickets->id
                    ]); 
                } 
            } 

            // Multiple Tags 
            if(!empty($request->t_tag_id)){  
                $input = $request->all();
                $tags =$input['t_tag_id']; 
                foreach ($tags as  $key=>$row) { 
                    model('TicketTag')::create([ 
                        'ticket_id' =>$tickets->id,
                        't_tag_id'  => $input['t_tag_id'][$key],
                        'created_by'=>$admin->id, 
                    ]);
                }
            }

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $summary     ='created the token #'.$tickets->ticket_number; 

            // if($request->on_behalf_of){
            //     $on_behalf_user =model('Admin')::where('id',$request->on_behalf_of)->first();
            //     $summary.=' on behalf of'.' '.$on_behalf_user->name;
            // }
            if($request->assigned_to){
                $assigned_to = model('Admin')::where('id',$request->assigned_to)->first();
                $summary.=' and assigned to'.' '.$assigned_to->name;
            }
            $operation->summary = $summary;
            $operation->creator_type ='admin';
            $operation->action_type ='created';
            $operation->module_id   = $tickets->id; 
            $operation->user_id     = $admin->id;
            $operation->save(); 

            $userToNotify = model('Admin')::where('is_supervisor',1)->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($tickets,'Open',$admin));
                }
            } 

            // $userToAdminNotify = model('Admin')::where('type',1)->get();

            // if (count($userToAdminNotify)>0) {
            //     foreach ($userToAdminNotify as $key => $user) {
            //         \Notification::send($user, new \App\Notifications\TicketNotification($tickets,'Open',$admin));
            //     }
            // }
            

            return ['msg'=> '#'.$tickets->ticket_number.' '.'token created Successfully!.']; 

        }elseif($name=="edit_ticket_form"){

            // info($request->attachment);
            // die();

            $validator=\Validator::make($request->all(), [
                'subject'    =>'required',
                'product_id' =>'required',  
                'attachment' =>'nullable|array' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $ticket =model('ManageTicket')::find($request->ticket_id); 
            $ticket->department_type  = $request->department_type;
            $ticket->product_id       = $request->product_id;
            $ticket->subject          = $request->subject;
            $ticket->description      = $request->description;
            $ticket->priority         = $request->priority;

            if($request->assigned_to){
                $ticket->assigned_to  = $request->assigned_to;
                $ticket->start_time   = $carbon->now(); 
            }
           
            // $ticket->ticket_number    = uniqid();   
            $ticket->status           = $request->status; 

            if($request->status=='fixed'){ 
               $ticket->end_time = $carbon->now(); 
            }else{
               $ticket->end_time = NULL;
            }

            $ticket->creator_admin_id = $admin->id; 
            $ticket->update(); 


            // if($request->attachment){ 
            //     model('Media')::where('model_id', $request->ticket_id)->delete();
            // }

            // foreach($request->attachment as $file) {   

            //     if($file instanceof \Illuminate\Http\UploadedFile){  
            //         upload_media($file, [ 
            //          'model' =>get_class($ticket),
            //          'model_id'=>$ticket->id
            //         ]); 
            //     } 
            // }
           

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='edit ticket';
            $operation->action_type ='updated';
            $operation->module_id   = $request->ticket_id; 
            $operation->user_id     = $admin->id;
            $operation->save(); 

            return ['msg'=>'Ticket update Successfully!.'];

        }elseif($name=="edit_ticket_status_form"){  

            $ticket= model('ManageTicket')::find($request->ticket_id); 
            $ticket->status = $request->status; 

            if($request->status=='fixed'){ 
               $ticket->end_time = $carbon->now(); 
            }else{
               $ticket->end_time = NULL;
            }
            $ticket->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='edit ticket status';
            $operation->action_type ='update';
            $operation->module_id   = $request->ticket_id; 
            $operation->user_id     = $admin->id;
            $operation->save();

            return ['msg'=>'Ticket status update Successfully!.']; 
            
        }elseif($name=="ticket_comment"){

            $validator=\Validator::make($request->all(), [
                'comment'    =>'required' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }
            
            $ticket =model('ManageTicket')::find($request->ticket_id); 

            $comment = new \App\Models\TicketComment();
            $comment->comment    = $request->comment;
            $comment->created_by = $admin->id; 
            $comment->creator_type = 'admin'; 

            if($request->attachment instanceof \Illuminate\Http\UploadedFile){
                $media=upload_aws_media($request->attachment,[ 
                     'model' =>get_class($ticket),
                     'model_id'=>$ticket->id
                    ]);
                $comment->attachment=$media->id;
            }
 

            $comment->ticket_id = $ticket->id; 
            $comment->save();

            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='has provided a comment on token #'.$ticket->ticket_number;
            $operation->action_type  ='comment';
            $operation->creator_type ='admin';
            $operation->module_id    = $ticket->id; 
            $operation->user_id      = $admin->id;
            $operation->save();

            $user_ticket_info = model('ManageTicket')::where('id',$ticket->id)->first();

            if($admin->is_supervisor ==1 || $admin->type ==1){ 
                 $userToNotify = model('Admin')::where('id',$user_ticket_info->assigned_to)->first();
                  
                 if(!empty($userToNotify)) {

                    \Notification::send($userToNotify, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));  
                } 
            }

            if($user_ticket_info->assigned_to == $admin->id){   
                $userToNotify = model('Admin')::where('is_supervisor',1)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) { 
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));
                    }
                } 
            } 

            // Agent Company Notification  

            $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

             if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));
                }
            }

            return ['msg'=>'#'.$ticket->ticket_number.' '.'token comment created Successfully!.'];

        }elseif($name=="reopen_ticket"){  

            $validator=\Validator::make($request->all(), [
                'comment'    =>'required' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $ticket= model('ManageTicket')::find($request->ticket_id); 
            $count = 0;
            $count = $ticket->redo;

            $ticket->status ='in_process';
            $ticket->redo = $count + 1;
            $ticket->update(); 

            $comment = new \App\Models\TicketComment();
            $comment->comment    = $request->comment;
            $comment->ticket_id  = $ticket->id; 
            $comment->created_by = $admin->id;
            $comment->creator_type = 'admin';
            $comment->save();

            // Multiple Attachment 
            foreach($request->attachment as $file) { 
                if($file instanceof \Illuminate\Http\UploadedFile){
                    upload_media($file, [ 
                     'model' =>get_class($ticket),
                     'model_id'=>$ticket->id
                    ]); 
                } 
            }  

            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='has reopened token #'.$ticket->ticket_number;
            $operation->action_type ='reopen';
            $operation->creator_type ='admin';
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $admin->id;
            $operation->save();
 
             
            $user_ticket_info = model('ManageTicket')::where('id',$ticket->id)->first(); 
            // If Assign Supervisor Reopen Notification   
            $userToNotify = model('Admin')::where('id',$user_ticket_info->assigned_to)->first();  
            if(!empty($userToNotify)){

                \Notification::send($userToNotify, new \App\Notifications\TicketNotification($ticket,"Reopen",$admin));
            } 

            // If Other Supervisor Reopen
            $assigned_to = model('AdminCrudOperation')::where('module_id',$ticket->id)->where('action_type','assigned')->first();

            if($assigned_to->user_id != $admin->id){  

                $userToNotify = model('Admin')::where('id',$assigned_to->user_id)->first(); 
                if(!empty($userToNotify)){ 
                    \Notification::send($userToNotify, new \App\Notifications\TicketNotification($ticket,"Reopen",$admin)); 
                } 
            }

            // Agent Company wise Notification  
            if($user_ticket_info->creator_agent_id !=NULL){

                $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

                 if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Reopen",$admin));
                    }
                }
            }

            if($user_ticket_info->creator_applyuser_id !=NULL){ 
                $userToNotify= model('Applyuser')::whereIn('type', [1,2])->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Reopen",$admin));
                    }
                }

            }

            if($user_ticket_info->creator_franchise_id !=NULL){

                $userToNotify= model('Applyuser')::where('type',3)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Reopen",$admin));
                    }
                } 
            }

            if($user_ticket_info->creator_franchise_id !=NULL && $user_ticket_info->company_id !=NULL){ 
                
               $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Reopen",$admin));
                    }
                }

            }

            return ['msg'=>'#'.$ticket->ticket_number.' '.'token reopened Successfully!.']; 
             
        }elseif($name=="add_edit_package_addon"){

            $validator=\Validator::make($request->all(), [
                'package_id'=>'required',
                'unit_type'=>'required',
                'unit_quantity'=>'required',
                'feature_type'=>'required',
                'feature_price'=>'required',
            ]);

            if($validator->fails()){                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            if($request->id){

                $package_addon=model('PackageAddon')::find($request->id);
                $package_addon->fill($request->all());
                $package_addon->update();

                $msg=['msg'=>'Package addon updated successfully!.'];

            }else{

                $package_addon=model('PackageAddon')::create($request->all());

                $msg=['msg'=>'Package addon added successfully!.'];
            }

            return $msg;

        }elseif($name=="create_billing_invoice"){

            $company=model('Company')::find($request->company);
        
            if($request->subscrip_type == 'subscription'){
                $validator = \Validator::make($request->all(), [
                    'company'=>'required|exists:companies,id',
                    'package_id'=>'required|exists:packages,id',
                    'add_user'=>'nullable|digits_between:1,10',
                    'pricing_period'=>'required|digits_between:1,10'
                ]);
                
                if($validator->fails()) {
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }

                // dd($request->all());

                
                $package=model('Package')::find($request->package_id);

                if($request->add_user < $package->num_of_user){
                    return response(['msg'=>'Invalid user quantity.'], 403);
                }

                $additonal_amount = $request->additional_user != 0 ? $request->additional_user * 50 : 0;

                if(!empty($package)){

                    $add_user = $request->add_user - $package->num_of_user;
                    $net_total = ($package->per_user_price * $request->add_user) * $request->pricing_period + $additonal_amount;
                    $discount = 0;
                    if ($request->pricing_period >=6 && $request->pricing_period<12) {
                        $discount = ($net_total*$package->semi_annually_discount)/100; 
                    }elseif ($request->pricing_period>=12) {
                        $discount = ($net_total*$package->annually_discount)/100;
                    }

                    if($request->spacal_discount){
                        $discount = $discount + (float)$request->spacal_discount;
                    }

                    $previous_invoice = model("SamsInvoice")::where([
                        'company_id'=>$company->id,
                        'invoice_type'=>'Package',
                        'payment_status'=>'Paid'
                    ])->first();

                    $invoice = new \App\Models\SamsInvoice;
                    $invoice->company_id = $company->id;
                    $invoice->package_id = $package->id;
                    $invoice->pricing_period = $request->pricing_period;
                    $invoice->invoice_type = 'Package';
                    $invoice->net_total = $net_total;
                    $invoice->discount = $discount;
                    $invoice->payment_term = empty($previous_invoice) ? 'new' : 'renew';
                    $invoice->grand_total = $net_total -$discount;
                    if($company->country_id==826){
                        $invoice->vat_amount = $invoice->grand_total*20/100;
                        $invoice->grand_total = $invoice->grand_total+$invoice->vat_amount;
                    }
                    $invoice->invoice_date = now();
                    $invoice->payment_status = 'Due';
                    $invoice->addon_type = $request->additional_user != 0 ? 'User' : NULL;
                    $invoice->created_by = 0;
                    $invoice->save();
                    $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$company->id.''.$invoice->id;
                    
                    // if(!empty($company->company_package_current)) {
                    //    $invoice->is_adjustment = 1;
                    // }

                    $invoice->update();

                    $invoice_details = new \App\Models\SamsInvoiceDetail;
                    $invoice_details->invoice_id = $invoice->id;
                    $invoice_details->company_id = $company->id;
                    $invoice_details->type = 'Package';
                    $invoice_details->amount = $package->num_of_user*$package->per_user_price*$request->pricing_period + $additonal_amount;
                    $invoice_details->unit_price = $package->per_user_price;
                    $invoice_details->unit = $package->num_of_user;
                    $invoice_details->num_of_office = $package->num_of_office;
                    $invoice_details->num_of_user = $package->num_of_user;
                    $invoice_details->num_of_leads = $package->num_of_leads;
                    $invoice_details->num_of_email = $package->num_of_email;
                    $invoice_details->num_of_storage = $package->num_of_storage;
                    $invoice_details->created_by = $admin->id;
                    $invoice_details->save();

                    if ($add_user && empty($request->additional_user)) {
                        $per_user_email = $package->num_of_email/$package->num_of_user;
                        $ide = new \App\Models\SamsInvoiceDetail;
                        $ide->invoice_id = $invoice->id;
                        $ide->company_id = $company->id;
                        $ide->type = 'Extra';
                        $ide->unit_price = $package->per_user_price;
                        $ide->unit = $add_user;
                        $ide->amount = $package->per_user_price * $add_user*$request->pricing_period;
                        $ide->num_of_user = $add_user;
                        $ide->num_of_email = $add_user * $per_user_email;
                        $ide->created_by = $admin->id;
                        $ide->save();
                    }

                    if (!empty($request->additional_user)) {
                        $ide = new \App\Models\SamsInvoiceDetail;
                        $ide->invoice_id = $invoice->id;
                        $ide->company_id = $company->id;
                        $ide->type = 'Extra';
                        $ide->unit_price = 50;
                        $ide->unit = $request->additional_user;
                        $ide->amount = $additonal_amount;
                        $ide->num_of_user = $request->additional_user;
                        $ide->num_of_email = 0;
                        $ide->created_by = $admin->id;
                        $ide->save();
                    }

                    
                    $company->is_invoice = 1;
                    $company->update();

                    $invoice = model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find($invoice->id);

                    $data = [
                        'invoice'=> $invoice,
                        'bank_info'=> model('SamsBankAccount')::first()
                    ];

                    $pdf = PDF::loadView('exports.invoice_pdf', $data);

                    $pdf->save(public_path("/static/sams-invoice-{$invoice->id}.pdf"));
                    
                    return response(['msg'=>'Invoice created successfully.']);
                }else{
                    return response(['msg'=>'Sorry package not found!.'], 403);
                }
            }else{
                $validator = \Validator::make($request->all(), [
                    'company'=>'required|exists:companies,id',
                    'add_on'=>'required',
                    'unit_quantity'=>'required',
                    'unit_amount'=>'required',
                    'total_val' => 'required'
                ]);

                if($validator->fails()) {
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }

                // $company_info = model('Company')::find($request->company);

                $invoice = new \App\Models\SamsInvoice;
                $invoice->company_id = $request->company;
                $invoice->pricing_period = $request->months;
                $invoice->invoice_type = 'Addon';
                $invoice->net_total = $request->total_val + $request->discount;
                $invoice->discount = $request->discount ?? 0.00;
                $invoice->grand_total = $request->total_val;
                if($company->country_id==826){
                    $invoice->vat_amount = $invoice->grand_total*20/100;
                    $invoice->grand_total = $invoice->grand_total+$invoice->vat_amount;
                }
                $invoice->invoice_date = now();
                $invoice->payment_status = 'Due';
                $invoice->remarks = $request->remarks;
                $invoice->created_by = 0;
                $invoice->save();
                $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$request->company.''.$invoice->id;
                $invoice->save();

                $invoice_details = new \App\Models\SamsInvoiceDetail;
                $invoice_details->invoice_id = $invoice->id;
                $invoice_details->company_id = $request->company;
                $invoice_details->type = $request->add_on;
                $invoice_details->amount = $request->total_val;
                $invoice_details->unit_price = $request->unit_amount;
                $invoice_details->unit = $request->unit_quantity;
                if($request->add_on == 'Email'){
                    $invoice_details->num_of_email = $request->quantity;
                }else{
                    $invoice_details->num_of_user = $request->quantity;
                }
                
                // $invoice_details->num_of_storage = $package->num_of_storage;
                $invoice_details->created_by = $admin->id;
                $invoice_details->save();

                // $company_info->is_invoice = 1;
                // $company_info->update();

                return response(['msg'=>'Invoice created successfully.']);
            }

        }elseif($name=="invoice_send_email"){
            $validator = \Validator::make($request->all(), [
                'invoice_id'=>'required'
            ]);

            if($validator->fails()) {
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            
            $invoice=model('SamsInvoice')::find($request->invoice_id);
            try{

                $notification_mail=new \App\Mail\DueInvoiceNotification($invoice);

                if($notification_mail->to_email){

                    \Mail::to(
                        $notification_mail->to_email
                    )->cc(
                        'sales@samscrm.co.uk'
                    )->queue($notification_mail);

                    $invoice_company = $invoice->company; 

                    if($invoice_company){
                        
                        $offices = $invoice_company->offices;

                        if($offices){ 
                            $office = $offices->where('officetype','Head Office')->first();

                            if($office){
                                mail_counter($office); 
                            }
                        } 
                    }
 
                }
                
            }catch(\Exception $e){

                info($e->getMessage());

            }
                
            return response(['msg'=>'Invoice email send successfully.']);
            

        }elseif($name=="change_demo_appointment_status"){

            $validator=\Validator::make($request->all(), [
                'appointment_status'=>'required',
                'id'=>'required|exists:appointments'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $appointment=model('Appointment')::find($request->id);

            if($request->appointment_status=='Rescheduled'){

                $validator=\Validator::make($request->all(), [
                    'demo_booking_id'=>'required',
                    'user'=>'required',
                    'date'=>'required',
                    'start_time'=>'required',
                    'length'=>'required',
                    'type'=>'required',
                    'resource'=>'required'
                ], [
                    'resource.required'=>'Meeting URL field is required.'
                ]);

                if($validator->fails()){
                    
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);

                }

                $auth_admin_timezone=cn($admin, 'last_logged_timezone', 'UTC');
                $appointment_timezone=cn($appointment, 'timezone', 'UTC');

                $start_datetime=$carbon->parse(
                    $request->date.''.$request->start_time, $auth_admin_timezone
                )->setTimezone($appointment_timezone);

                $end_datetime=clone $start_datetime;

                $end_datetime->addMinutes(
                    $request->length
                );

                $date=$carbon->parse($request->date)->toDateString();

                $user_type=get_class($admin);

                $appointment_check=model('Appointment')::where([
                    'assigned_user_type'=>$user_type,
                    'assigned_to'=>$request->user
                ])->whereBetween('start_datetime', [
                    $start_datetime->toDateTimeString(),
                    $end_datetime->toDateTimeString()
                ]);

                if($request->id){
                    $appointment_check->where('id', '!=', $request->id);
                }

                if($appointment_check->exists()){

                    return response(['msg'=>'This date time slot already allocated for another appointment.'], 403);

                }

                $demo_booking=model('DemoBooking')::find($request->demo_booking_id);

                $appointment->fill([
                    'module_type'=>'Demo Booking',
                    'service_id'=>NULL,
                    'office_id'=>NULL,
                    'event_id'=>NULL,
                    'company_id'=>NULL,
                    'status'=>'Pending',
                    'creator_type'=>$user_type,
                    'added_by'=>$admin->id,
                    'preference'=>$request->preference,
                    'date'=>$date,
                    'start_time'=>$start_datetime->format('g:i A'),
                    'length'=>$request->length,
                    'end_time'=>$end_datetime->format('g:i A'),
                    'type'=>$request->type,
                    'resource'=>$request->resource,
                    'start_datetime'=>$start_datetime->toDateTimeString(),
                    'end_datetime'=>$end_datetime->toDateTimeString(),
                    'auto_email'=>empty($request->auto_email)?0:1,
                    'assigned_user_type'=>$user_type,
                    'assigned_to'=>$request->user
                ]);

                $appointment->save();

                $demo_booking->assigned_admin_id=$request->user;
                $demo_booking->meeting_media_url=$request->resource;
                $demo_booking->save();

                try{

                    $mail=new \App\Mail\DemoBooking\DemoBookingRescheduled($demo_booking);
                    \Mail::to($mail->to_email)->cc(
                        config(
                            'mail.from.appointment_address',
                            'appointment@samsglobal.co.uk'
                        )
                    )->queue($mail);
                    
                }catch(\Exception $ex){

                    info($ex->getMessage());

                }

            }else{

                $appointment->status=$request->appointment_status;
                $appointment->update();

            }

            return ['msg'=>'Demo booking appointment status updated successfully!.'];

        }elseif($name=="create_permission"){

            $validator=\Validator::make($request->all(), [
                'guard_name'=>'required',
                'name'=>'required'
                //'name'=>'required|unique:permissions,name'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $permission = new \App\Models\Permission;
            $permission->title = $request->name;
            $permission->name = \Illuminate\Support\Str::replace(' ', '_', strtolower(trim($request->name))); 
            $permission->guard_name = $request->guard_name;

            if($request->parent_id !=""){
                $permission->parent_id = $request->parent_id;
            }

            $permission->save();

            $permission->name = ($request->parent_id?$request->parent_id.':':'').\Illuminate\Support\Str::replace(' ', '_', strtolower(trim($request->name))).':'.$permission->id;
            $permission->update();

            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Permission'; 
            $operation->action_type ='added';
            $operation->creator_type ='admin';
            $operation->module_id   = $permission->id; 
            $operation->user_id     = $admin->id;
            $operation->save();

            return ['msg'=>'Permssion create successfully!.'];
            

        }elseif($name=="edit_permission"){

             $validator=\Validator::make($request->all(), [
                'name'    =>'required',
                //'name'    =>'required|unique:permissions,name',
                'guard_name' =>'required',  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $permission = model('Permission')::find($request->permission_id); 

            $permission->title = $request->name;
            $permission->name = ($request->parent_id?$request->parent_id.':':'').\Illuminate\Support\Str::replace(' ', '_', strtolower(trim($request->name))).':'.$permission->id; 

            $permission->guard_name = $request->guard_name;

            if($request->parent_id !=""){
                $permission->parent_id = $request->parent_id;
            }

            $permission->update();

            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Permission'; 
            $operation->action_type ='update';
            $operation->creator_type ='admin';
            $operation->module_id   = $permission->id; 
            $operation->user_id     = $admin->id;
            $operation->save();

            return ['msg'=>'Permssion update successfully!.'];


        }elseif($name=="update_admin_list_password"){

            $validator=\Validator::make($request->all(), [
                'new_password'    =>'required', 
                'confirm_password'=>'required|same:new_password' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $admin = model('Admin')::find($request->admin_id);
            $admin->password = \Hash::make($request->new_password);
            $admin->update();

            return ['msg'=>'Pasword update successfully!.'];


        }elseif($name=="add_new_sales_agent"){

             $validator=\Validator::make($request->all(), [
                'agency_name'    =>'required', 
                'main_contact_person'=>'required', 
                'designation_of_the_contact_person'=>'required', 
                'website'=>'required', 
                'email'=>'required', 
                'business_email'=>'required', 
                'phone_country_id'=>'required', 
                'phone'=>'required' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $agency = new \App\Models\SalesNewAgent;
            $agency->agency_name = $request->agency_name;
            $agency->main_contact_person = $request->main_contact_person;
            $agency->designation = $request->designation_of_the_contact_person;
            $agency->website = $request->website;
            $agency->reference = $request->reference;
            $agency->email = $request->email;
            $agency->business_email = $request->business_email;
            $agency->phone_country_id = $request->phone_country_id;
            $agency->phone = $request->phone;
            $agency->country_id = $request->country_id;
            $agency->type = $request->type;
            $agency->channel_id = $request->channel_id;
            $agency->created_by = $admin->id;


            $country_sort_name = model('Country')::where('id',$request->country_id)->select('id','iso_3166_3')->first();  

            //$agency->country_type = $country_sort_name->iso_3166_3; 
            $agency->save(); 

            //lead_ref_no count
            $new_lead_ref_no =model('SalesNewAgent')::find($agency->id);
            $count=0;
            //$count = model('SalesNewAgent')::where('country_type',$country_sort_name->iso_3166_3)->count();

            $count = model('SalesNewAgent')::where('country_id',$request->country_id)->count();
            $lead_no =$count++;
            $new_lead_ref_no->lead_ref_no = $country_sort_name->iso_3166_3.'00'.$lead_no;
            $new_lead_ref_no->update(); 


            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Created New Agent';
            $operation->action_type ='create';
            $operation->module_id   =$agency->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Successfully created!.'];

        }elseif($name=="edit_new_sales_agent"){

             $validator=\Validator::make($request->all(), [
                'agency_name'    =>'required', 
                'main_contact_person'=>'required', 
                'designation_of_the_contact_person'=>'required', 
                'website'=>'required', 
                'email'=>'required', 
                'phone_country_id'=>'required', 
                'phone'=>'required' 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $agency = model('SalesNewAgent')::find($request->id);
            $agency->agency_name = $request->agency_name;
            $agency->main_contact_person = $request->main_contact_person;
            $agency->designation = $request->designation_of_the_contact_person;
            $agency->website = $request->website;
            $agency->reference = $request->reference;
            $agency->email = $request->email;
            $agency->phone_country_id = $request->phone_country_id;
            $agency->phone = $request->phone;
            $agency->country_id = $request->country_id;
            $agency->created_by = $admin->id;
            $agency->update(); 

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Updated Sales Agency';
            $operation->action_type ='update';
            $operation->module_id   =$agency->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Successfully updated!.'];

        }elseif($name=="agency_remarks"){ 

            $validator=\Validator::make($request->all(), [
                'remarks'    =>'required'  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $sales_agency=model('SalesNewAgent')::find($request->id);

            $remarks = new \App\Models\CompanyRemarks; 
            $remarks->remarks = $request->remarks;
            $remarks->sales_lead_id = $sales_agency->id; 
            $remarks->company_id = $sales_agency->company_id; 
            if ($request->pin_remarks == true) {
                $remarks->pin_status = 1;
            } else {
                $remarks->pin_status = 0;
            }
            $remarks->admin_id = $admin->id;
            $remarks->save();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Remarks';
            $operation->action_type ='create';
            $operation->module_id   =$remarks->sales_lead_id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Successfully created!.'];

        }elseif($name=="edit_agency_remarks"){ 

            $validator=\Validator::make($request->all(), [
                'remarks'    =>'required'  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $remarks=model('CompanyRemarks')::find($request->id); 
            $remarks->remarks = $request->remarks; 
            // if ($request->pin_remarks == true) {
            //     $remarks->pin_status = 1;
            // } else {
            //     $remarks->pin_status = 0;
            // }
            $remarks->admin_id = $admin->id;
            $remarks->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Updated Remarks';
            $operation->action_type ='update';
            $operation->module_id   =$remarks->sales_lead_id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Successfully updated!.'];

        }elseif($name=="add_agency_comms"){
            $validator=\Validator::make($request->all(), [
                'channel'  =>'required',  
                'purpose'  =>'required',  
                'type'     =>'required'  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $sales_agency=model('SalesNewAgent')::find($request->id); 
          
            $company_comms = new \App\Models\CompanyComms;
            $company_comms->type=$request->type;
            $company_comms->channel_id=$request->channel;
            $company_comms->purpose_id=$request->purpose;
            $company_comms->sales_lead_id=$sales_agency->id;
            $company_comms->remarks=$request->remark;
            $company_comms->company_id=$sales_agency->company_id;
            $company_comms->created_by=$admin->id;
            $company_comms->save();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Created COOMS';
            $operation->action_type ='add';
            $operation->module_id   = $company_comms->sales_lead_id; 
            $operation->user_id     = $admin->id;
            $operation->save();


            return ['msg'=>'Successfully saved!.'];

        }elseif($name=="edit_agency_comms"){ 

            $validator=\Validator::make($request->all(), [
                'channel'  =>'required',  
                'purpose'  =>'required',  
                'type'     =>'required'  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $company_comms = model('CompanyComms')::find($request->id);
            $company_comms->type=$request->type;
            $company_comms->channel_id=$request->channel;
            $company_comms->purpose_id=$request->purpose;
            $company_comms->remarks=$request->remark;
            $company_comms->updated_by=$admin->id;
            $company_comms->update();
             

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Updated COMMS';
            $operation->action_type ='update';
            $operation->module_id   =$company_comms->sales_lead_id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Successfully updated!.'];

        }elseif($name=="add_agency_task"){

             $validator=\Validator::make($request->all(), [
                 'title' => 'required',
                 'deadline' => 'required',
                 'description' => 'required',
                 'time'=>'required'  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $sales_agency =model('SalesNewAgent')::find($request->id);

            $task = new \App\Models\CommsTask;
            $task->title = $request->title;
            $task->company_id = $sales_agency->company_id;

            if(isset($request->important)){
                $task->priority = $request->important; 
            }else{
                $task->priority=0;
            }

            $task_date=now()->parse($request->deadline.' '.$request->time);
            
            $task->date = $request->deadline;
            $task->time = $request->time;
            $task->sales_lead_id = $sales_agency->id;
            $task->description = $request->description;
            $task->task_status = 1;
            $task->task_date=$task_date;
            $task->task_type=$request->task_type;
            $task->responsible_person=$request->responsible_person;
            $task->added_by=$admin->id;
            $task->save(); 

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Task created';
            $operation->action_type ='add';
            $operation->module_id   = $sales_agency->id; 
            $operation->user_id     = $admin->id;
            $operation->save();


            if($request->responsible_person){  

                $userToNotify = model('Admin')::where('id',$request->responsible_person)->first(); 
                if(!empty($userToNotify)){ 
                    \Notification::send($userToNotify, new \App\Notifications\SalesSuitsNotification($task,"Sales Suits",$admin)); 
                } 
            }

             return ['msg'=>'Successfully saved!.'];

        }elseif($name=="edit_agency_task"){

             $validator=\Validator::make($request->all(), [
                 'title' => 'required',
                 'deadline' => 'required',
                 'description' => 'required',
                 'time'=>'required'  
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $task =model('CommsTask')::find($request->id); 
            $task->title = $request->title;
            //$task->company_id = $sales_agency->company_id;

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
            $task->update(); 

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Task updated';
            $operation->action_type ='update';
            $operation->module_id   = $task->sales_lead_id; 
            $operation->user_id     = $admin->id;
            $operation->save();

             return ['msg'=>'Successfully updated!.'];

        }elseif($name=="company_wise_franchise_user"){  

            $validator=\Validator::make($request->all(), [
                'given_name' => 'required',
                'family_name' => 'required',
                'email' => 'required|email|max:255|unique:applyusers',
                'password' => 'required|min:6|confirmed'
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $franchise_company=model('FranchiseCompany')::find($request->company_id); 

            $franchise_user = new Applyuser();
            $franchise_user->name = $request->given_name.' '.$request->family_name;
            $franchise_user->email = $request->email;
            $franchise_user->designation = $request->designation; 
            $franchise_user->type = 3;

            $franchise_user->password = bcrypt($request->password);
            $franchise_user->company_id = $request->franchise_company_id;
     
            if($request->photo instanceof \Illuminate\Http\UploadedFile){
                $media=upload_aws_media($request->photo,[ 
                     'model' =>get_class($franchise_user),
                     'model_id'=>$franchise_user->id
                    ]);
                $franchise_user->photo=$media->id;
            } 
            $franchise_user->save();

            return ['msg'=>'Successfully Saved!.'];

        }elseif($name=="edit_company_wise_franchise_user"){   

            $data['franchise_company']=model('FranchiseCompany')::find($request->franchise_company_id);
            
            $data =model('Applyuser')::find($request->apply_id); 

            $data['name']=$request->name;
            $data['email']=$request->email;
            $data['designation']=$request->designation;
            $data['company_id']=$request->franchise_company_id; 
            $data['type'] = 3;

            if($request->photo){  
                if($data->photo){
                    delete_aws_media($data->photo); 
                } 
                $media=upload_aws_media($request->photo,[ 
                     'model' =>get_class($data),
                     'model_id'=>$data->id
                    ]);
                $data->photo=$media->id;
            }  

            $data->update();

            return ['msg'=>'Successfully Updated!.'];

        }elseif($name =="invoice_payment_status_change"){

            $validator=\Validator::make($request->all(), [
                'payment_date' => 'required', 
                'payment_method' => 'required', 
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

            $invoices = model('SamsInvoice')::with('package')->find($request->id); 

            $com_package_last_entry = model('CompanyPackage')::where('company_id', $invoices->company_id)->whereNull('deleted_at')->orderBy('id', 'DESC')->first();
            if($com_package_last_entry){

                $new_start_date = \Carbon\Carbon::parse($com_package_last_entry->expired_date)->addDays(1)->format('Y-m-d');
                // return $new_start_date;
            }

            $invoices->payment_date =now()->parse($request->payment_date);
            $invoices->payment_method =$request->payment_method;
            $invoices->payment_status ='Paid';
            $invoices->start_date = $new_start_date ? $new_start_date : date("Y-m-d");  // old expire date + 1 day
            $invoices->end_date = $new_start_date ? \Carbon\Carbon::parse($new_start_date)->addMonths($invoices->pricing_period)->format('Y-m-d') : $carbon->now()->addMonth($invoices->pricing_period); // new start date + pricing period
            $invoices->update(); 


            if($invoices->invoice_type != 'Addon'){
                $new_exp_date = $carbon->now()->addMonth($invoices->pricing_period)->toDateString();
                $company =model('Company')::find($invoices->company_id);
                $company->is_trial =0;
                $company->is_invoice=0;
                $company->membership =$invoices->package_id;
                $company->package_id =$invoices->package_id;
                $company->expired_date =$new_exp_date;
                $company->update();
            }
           
            $last_cp =model('SamsInvoiceDetail')::where('invoice_id',$invoices->id)->orderBy('id','asc')->first();
            $total_user =model('SamsInvoiceDetail')::where('invoice_id',$invoices->id)->sum('num_of_user');
            $package_id = $invoices->package_id; 

            if($invoices->invoice_type == 'Addon'){
                
                $current_month = (int)date('m');
                $current_date = date("Y-m-d");
                $end_months = ($current_month+$invoices->pricing_period)-1;

                $com_package_info = model('CompanyPackage')::where('company_id', $invoices->company_id)->where('expired_date', '>=', $current_date)->where('billing_month', '>=', $current_month)->where('billing_month', '<=', $end_months)->pluck('id')->toArray();

                foreach($com_package_info as $key=>$val){
                    $package_upd = model('CompanyPackage')::find($val);
                    $package_upd->num_of_user = $package_upd->num_of_user + $total_user;
                    $package_upd->package_id = $invoices->package_id;
                    $package_upd->num_of_email = $package_upd->num_of_email + $last_cp->num_of_email;
                    $package_upd->package_id= $package_id;
                    $package_upd->update();
                }
            }else{

                for($i=0; $i< $invoices->pricing_period; $i++){
                    
                    $expired_date = $carbon->now()->addMonth($invoices->pricing_period)->toDateString();

                    if($com_package_last_entry){
                        if($com_package_last_entry->expired_date >= now()){
                            
                            $billing_month = $com_package_last_entry->billing_month + $i> 12? $i: $com_package_last_entry->billing_month;
                            $billing_year =$com_package_last_entry->billing_month + $i>12?$com_package_last_entry->billing_year +1: now()->year;

                            $expired_date =\Carbon\Carbon::parse($com_package_last_entry->expired_date)->addMonth($invoices->pricing_period)->toDateString();
                        
                        }else{
                            $billing_month =now()->month + $i> 12? $i: now()->month + $i;
                            $billing_year =now()->month + $i>12?now()->year +1: now()->year;
                            
                        }
                        
                    }
                    else{
                        $billing_month =now()->month + $i> 12? $i: now()->month + $i;
                        $billing_year =now()->month + $i>12?now()->year +1: now()->year;
                    }
                  
                    model('CompanyPackage')::create([
                        'company_id'=>$invoices->company_id,
                        'name'=>$invoices->package->name,
                        'price'=>$last_cp->price,
                        'expired_date'=>$expired_date, // old_expiryDate + pricing period 
                        'num_of_office'=>$last_cp->num_of_office,
                        'num_of_user'=>$total_user,
                        'num_of_leads'=>$last_cp->num_of_leads,
                        'billing_month'=> $billing_month,
                        'billing_year'=> $billing_year,
                        'num_of_email'=>$last_cp->num_of_email,
                        'num_of_storage'=>$last_cp->num_of_storage,
                        'package_id'=>$package_id,
                        'status'=>1,
                        'added_by'=>0
                    ]);
                }

                model('Company')::where('id', $invoices->company_id)->whereNull('deleted_at')->update([
                    'is_expired'=>1
                ]);
            }
                
            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Invoice';
            $operation->summary     ='Payment method status change';
            $operation->action_type ='update';
            $operation->module_id   = $invoices->id; 
            $operation->user_id     = $admin->id;
            $operation->save();

            return ['msg'=>'Payment Method updated successffully!.'];
   
        }elseif($name =="invoice_payment_status_cancel"){ 

            $validator=\Validator::make($request->all(), [
                'summary' => 'required', 
            ]);

             if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422); 
            }

           $invoices = model('SamsInvoice')::find($request->id);

           $invoices->payment_status ='Cancelled';
           $invoices->update();

           $sams_invoice_reason =new \App\Models\SamsInvoiceReason;
           $sams_invoice_reason->invoice_id =$invoices->id;
           $sams_invoice_reason->reason_type ='cancel';
           $sams_invoice_reason->summary =$request->summary;
           $sams_invoice_reason->created_by=$admin->id;
           $sams_invoice_reason->save();


           $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Invoice';
            $operation->summary     ='Sams Invoice Reason';
            $operation->action_type ='add';
            $operation->module_id   = $sams_invoice_reason->id; 
            $operation->user_id     = $admin->id;
            $operation->save();

           return ['msg'=>'Successfully saved!.']; 
          
        }elseif($name=='admin_role_create'){
            $validator = \Validator::make($request->all(), [
                'role_name'=>'required',
                'permissions'=>'required|array'
            ]);

            if($validator->fails()) {
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $role = new \App\Models\Role;
            $role->name = $request->role_name;
            $role->guard_name = 'agent';
            $role->company_id = $agent->company_id;
            $role->save();

            $company_roles = new \App\Models\CompanyRole;
            $company_roles->company_id = $agent->company_id;
            $company_roles->role_id = $role->id;
            $company_roles->save();
            
            if(count($request->input('permissions')) > 0){
                foreach ($request->input('permissions') as $key => $value) {
                    $role->givePermissionTo($value);
                }
            }

            return response(['msg'=>'Role created successfully.']);

        }elseif($name=='admin_role_edit'){
            $validator = \Validator::make($request->all(), [
                'role_id'=>'required',
                'role_name'=>'required',
                'permissions'=>'required|array'
            ]);

            if($validator->fails()) {
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $role = model('Role')::find($request->role_id);

            if($agent->company_id !=$role->company_id){
                return response(['msg'=>'Invalid role infomation!.'], 403);
            }
            $role->name = $request->role_name;
            $role->update();

            \DB::table("role_has_permissions")->where("role_has_permissions.role_id",$request->role_id)->delete();
            
            if(count($request->input('permissions')) > 0){
                foreach ($request->input('permissions') as $key => $value) {
                    $role->givePermissionTo($value);
                }
            }

            return response(['msg'=>'Role updated successfully.']);

        }elseif($name=='admin_role_delete'){
            $validator = \Validator::make($request->all(), [
                'role_id'=>'required'
            ]);

            if($validator->fails()) {
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $role = model('Role')::find($request->role_id);

            if($agent->company_id !=$role->company_id){
                return response(['msg'=>'Invalid role infomation!.'], 403);
            }
            $role->delete();

            \DB::table("role_has_permissions")->where("role_has_permissions.role_id",$request->role_id)->delete();
            return response(['msg'=>'Role deleted successfully.']);

        }elseif($name == "create_remarks"){
            model("CompanyRenewalRemarks")::create([
                'company_id'=>$request->company_id,
                'remarks'=>$request->remarks,
                'created_by'=>$admin->id
            ]);

            return response(['msg'=>'Remarks added successfully.']);
        }



        return response(['msg'=>'No named argument specified.'], 403);

    }

}
