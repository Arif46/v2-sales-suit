<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\CrudOperation;
use App\Models\ManageTicket;
use App\Helpers\PageSL;
use App\Models\Permission;
use App\Models\Role;

use Auth;
use Mail;
use Session;
use Hash;

class AdminController extends Controller{

    public function __construct(){

        $this->middleware('admin');

    }

    public function dashboard(){

        $admin = Auth::guard('admin')->user();

        if($admin->type==2){
            return redirect('admin/crm_trail');
        }

        $carbon = new \Carbon\Carbon;

        $open_new = ManageTicket::where('status','in_process')->count();
        $unassigned = ManageTicket::whereNull('assigned_to')->count();
        $overdue = ManageTicket::where('created_at','<', $carbon->today())->count();
 
        if(Auth::guard('admin')->user()->type==1){ 
           $latestTicketList = ManageTicket::orderBy('id','DESC')->take(5)->get(); 

        }elseif(Auth::guard('admin')->user()->type==4){ 
           $latestTicketList = ManageTicket::where('assigned_to',$admin->id)->orderBy('id','DESC')->take(5)->get(); 
        }else{
            $latestTicketList = ManageTicket::where('creator_admin_id',$admin->id)->orderBy('id','DESC')->take(5)->get(); 
        }

        $data =[
          'open_new'  => $open_new, 
          'unassigned'=>$unassigned, 
          'overdue'   =>$overdue, 
          'latestTicketList'=>$latestTicketList 
        ];

        return view('admin.dashboard',$data);

    }

    public function index(){

        $admins = Admin::all();
        return view('admin.admins.list',compact('admins'));

    }
    public function active_user_list(){
        $company_ids = model('Company')::pluck('id')->toArray();
        $active_user = model('LoginRecords')::whereIn('company_id',$company_ids)->where('auth_type','agents')->orderBy('id','desc')->get()->unique('company_id');
        return view('admin.admins.active_user_list',compact('active_user')); 
    }

    public function create(){
        $country = model('Country')::where('status',1)->orderBy('name','ASC')->select('id','name')->get();
        $department_type = model('TicketDepartment')::where('status',1)->orderBy('department','ASC')->get();
        $roles = Role::where('guard_name', 'admin')->orderBy('name','ASC')->get();
        return view('admin.admins.create',compact('country','department_type','roles'));
    }

    public function store(Request $request){

        $admin_data = Auth::guard('admin')->user();

        $this->validate(request(), [
            'name' => 'required',
            'email' => 'required|email|unique:admins',
            // 'password' => 'required|min:6'
            'password' => 'required|min:6|same:confirm_password',
        ]);
        
        $admin = new Admin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        // $admin->type = $request->type;
        // if($admin->type==2){
        //     $admin->assigned_country=$request->country;
        // }

        // if($admin->type==4 || $admin->type==3 || $admin->type==2){
        //     $admin->department_id=$request->department_id;
        // }
        $admin->password = Hash::make($request->password);
        $admin->status= 1;

        if($request->attachment_id instanceof \Illuminate\Http\UploadedFile){
            $media=upload_aws_media($request->attachment_id);
            $admin->attachment_id=$media->id;
        }

        if($request->is_supervisor){ 
            $admin->is_supervisor =1;
        }else{
            $admin->is_supervisor =0;
        }


        $admin->save();

        $admin->assignRole($request->role);
        
       return redirect()->action('Admin\AdminController@index')->with('success','Successfully Added!');
    }

    public function show($id){

        $admin = Admin::find($id);
        return view('admin.admins.view',compact('admin'));

    }

    public function edit($id){
        $admin = Admin::find($id);
        $country = model('Country')::where('status',1)->orderBy('name','ASC')->select('id','name')->get();
        $department_type = model('TicketDepartment')::where('status',1)->select('id','department')->orderBy('department','ASC')->get();
        $roles = Role::where('guard_name', 'admin')->orderBy('name','ASC')->get();
        return view('admin.admins.edit',compact('admin','country','department_type','roles'));
    }

    public function update(Request $request, $id){
        
        $this->validate(request(), [
            'email' => 'unique:admins,email,'.$id,
            // 'password' => 'min:6,'.$id
        ]);
        
        $admin = Admin::find($id);
        $admin->name = $request->name;
        $admin->email = $request->email;
        // $admin->type = $request->type;
        // if($admin->type==2){
        //     $admin->assigned_country=$request->country;
        // }

        // if($admin->type==4 || $admin->type==3 || $admin->type==2){
        //     $admin->department_id=$request->department_id;
        // }

         if($request->is_supervisor){   

            $admin->is_supervisor =1;
        }else{
            $admin->is_supervisor =0;  
        }
        // $admin->password = Hash::make($request->password);
        $admin->status= 1;
        //dd($admin);

        if($request->attachment_id){  
            if($admin->attachment_id){
                delete_aws_media($admin->attachment_id); 
            }
           $media = upload_aws_media($request->attachment_id); 
           $admin->attachment_id =$media->id; 
         } 
         
        $admin->update();

        $admin->syncRoles($request->role);
        
       return redirect()->action('Admin\AdminController@index')->with('success','Successfully Updated!');
    }

    public function destroy($id){

        $admin = Admin::find($id);

        $operation = new CrudOperation;
        $operation->module_type = 'admins';
        $operation->action_type = 'delete';
        $operation->module_id = $admin->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Admin::whereId($id)->delete();
        return redirect()->action('Admin\AdminController@index')->with('success','Successfully Deleted!');

    }

    public function statusUpdate($id){

        $admin = Admin::find($id);

        if($admin->status == 0){
            $admin->status = 1;
            $status = 'published';
        }else{
            $admin->status = 0;
            $status = 'unpublished';
        }
        $admin->update();

        $operation = new CrudOperation;
        $operation->module_type = 'admins';
        $operation->action_type = $status;
        $operation->module_id = $admin->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        if($admin->status == 1){
            $subject = 'Account Confirmation';
            $name = $admin->name;
            $to = $admin->email;
            $data = array(
                'name' => $name,
                'body' => 'account_confirm'
            );
            Mail::send('emails.template.logo_header_footer', $data, function ($message) use ($subject,$to)
             {
                $message->from('ashik.revinr@gmail.com', 'Ashik.Revinr');
                $message->to($to)->subject($subject);
                //$message->cc('sabuj@revinr.com')->bcc('helal@revinr.com');
            });
        }
    }


    public function email(){

        $time = date('d M Y, h:i a', time());
        $subject = 'Test IECC email';
        $admin = Auth::guard('admin')->user();
        $id = $admin->id;
        $name = $admin->name;
        $to = $admin->email;
        $data = array(
            'id' => $id,
            'name' => $name,
            'time' => $time
        );
        Mail::send('emails.test', $data, function ($message) use ($subject,$to)
         {
            $message->from('ashik.revinr@gmail.com', 'Email Test');
            $message->to($to)->subject($subject);
            $message->cc('sabuj@revinr.com');
        });
        
    }


    public function download_media($id, $suffix=NULL){

        return download_aws_media($id, $suffix);

    }

    public function appointments(
        Request $req, $tab='overdue_and_today'
    ){

        $auth_admin=auth_user('admin');

        $list=model('Appointment')::where([
            'creator_type'=>get_class($auth_admin)
        ])->orderByRaw(
            "DATE_FORMAT(start_datetime, '%Y-%m-%d %H:%i:%s')"
        );

        //$admin_timezone=cn($auth_admin, 'last_logged_timezone', 'UTC');

        $current_date=now()->toDateTimeString();

        $canceled_ids=model('Appointment')::where([
            'status'=>'Canceled'
        ])->pluck('id')->toArray();

        $attended_ids=model('Appointment')::where([
            'status'=>'Attended'
        ])->pluck('id')->toArray();

        $confirmed_ids=model('Appointment')::where([
            'status'=>'Confirmed'
        ])->pluck('id')->toArray();

        $appointment_ids=array_merge(
            $canceled_ids, $attended_ids, $confirmed_ids
        );

        if($tab=="overdue_and_today"){

            $list->whereRaw("
                DATE_FORMAT(start_datetime, '%Y-%m-%d %H:%i:%s') <= '{$current_date}'
            ")->whereNotIn('id', $appointment_ids);

        }elseif($tab=="upcoming"){

            $current_date=now()->toDateTimeString();

            $list->whereRaw("
                DATE_FORMAT(start_datetime, '%Y-%m-%d %H:%i:%s') > '{$current_date}'
            ")->whereNotIn('id', $appointment_ids);

        }elseif($tab=="archived"){

            $list->whereIn('id', $appointment_ids);

        }

        if($auth_admin->type==1 || $auth_admin->id==38){

            $list->where([
                'assigned_user_type'=>get_class($auth_admin)
            ]);

        }else{

            $list->where([
                'assigned_user_type'=>get_class($auth_admin),
                'assigned_to'=>$auth_admin->id
            ]);

        }

        $list=$list->paginate(25);

        $data=[
            'list'=>$list,
            'page_sl'=>new PageSL($list),
            'carbon'=>new \Carbon\Carbon,
            'auth_admin'=>$auth_admin,
            'tab'=>$tab,
            'admin_timezone'=>cn($auth_admin, 'last_logged_timezone', 'UTC'),
            'overdue'=>collect([]),
            'upcoming'=>collect([]),
            'archived'=>collect([]),
        ];

        return view('admin.appointment.list', $data);

    }

    public function appointment_details(\App\Models\Appointment $appointment){

        $auth_admin=auth_user('admin');

        if($auth_admin->last_logged_timezone){
            $timezone=$auth_admin->last_logged_timezone;
        }else $timezone='UTC';

        if($auth_admin->type==1 || $auth_admin->id==38){

            $super_admin=TRUE;

        }else{

            $super_admin=FALSE;

        }

        $data=[
            'appointment'=>$appointment,
            'carbon'=>new \Carbon\Carbon,
            'auth_admin'=>$auth_admin,
            'timezone'=>$timezone,
            'email_logs'=>model('AppointmentActivityLog')::where([
                'type'=>'email',
                'appointment_id'=>$appointment->id
            ])->latest()->get(),
            'status_changed_logs'=>model('AppointmentActivityLog')::where([
                'type'=>'status_changed',
                'appointment_id'=>$appointment->id
            ])->latest()->get(),
            'super_admin'=>$super_admin
        ];

        return view('admin.appointment.details', $data);

    }

    public function tasks(){

        $auth_admin=auth_user('admin');

        $admin_task_ids=model('AdminTaskRelatedAdmin')::where([
            'admin_id'=>$auth_admin->id
        ])->pluck('admin_task_id'); 


        // $admin_responsive_task_ids=model('AdminTaskRelatedAdmin')::where([
        //     'admin_id'=>$auth_admin->id
        // ])->where(
        //     'type','Responsible Person'
        // )->pluck('admin_task_id'); 

        // $admin_assisting_task_ids=model('AdminTaskRelatedAdmin')::where([
        //     'admin_id'=>$auth_admin->id
        // ])->where(
        //     'type','Assisting'
        // )->pluck('admin_task_id');


        //  $admin_following_task_ids=model('AdminTaskRelatedAdmin')::where([
        //     'admin_id'=>$auth_admin->id
        // ])->where(
        //     'type','Following'
        // )->pluck('admin_task_id');

        // $admin_overdue_task_ids = $admin_responsive_task_ids->merge($admin_assisting_task_ids);
        //dd($admin_overdue_task_ids);

        $today=\Carbon\Carbon::today()->toDateString();
   
        $overdue=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $admin_task_ids
        )->where(
            'task_status','!=', 'Finish'
        )->whereDate(
            'task_date_time', '<=', $today
        )->orderBy(
            'id','DESC'
        )->get();

        $responsible=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $admin_task_ids
        )->where(
            'task_status', '!=', 'Finish'
        )->orderBy(
            'id','DESC'
        )->get();

        $admin_task_ids=model('AdminTaskRelatedAdmin')::where([
            'admin_id'=>$auth_admin->id,
            'type'=>'Assisting'
        ])->pluck('admin_task_id');

        $assisting=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $admin_task_ids
        )->where(
            'task_status', '!=', 'Finish'
        )->orderBy(
            'id','DESC'
        )->get();

        $admin_task_ids=model('AdminTaskRelatedAdmin')::where([
            'admin_id'=>$auth_admin->id,
            'type'=>'Following'
        ])->pluck('admin_task_id');

        $following=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $admin_task_ids
        )->where(
            'task_status', '!=', 'Finish'
        )->orderBy(
            'id', 'DESC'
        )->get();

        $created=model('AdminTask')::where([
            'creator_id'=>$auth_admin->id,
            ['task_status', '!=', 'Finish']
        ])->orderBy(
            'task_date_time','ASC'
        )->get();

        $assigned_task_ids=model('AdminTaskRelatedAdmin')::where([
            'admin_id'=>$auth_admin->id,
            'type'=>'Responsible Person'
        ])->pluck('admin_task_id');

        $todays=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $assigned_task_ids
        )->where(
            'task_status', '!=', 'Finish'
        )->whereDate(
            'task_date_time', '=', $today
        )->orderBy(
            'id','DESC'
        )->get();

        $upcoming=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $assigned_task_ids
        )->where(
            'task_status', '!=', 'Finish'
        )->whereDate(
            'task_date_time', '>', $today
        )->orderBy(
            'id','DESC'
        )->get(); 

        $completed=model('AdminTask')::with([
            'related_admins'
        ])->whereIn(
            'id', $assigned_task_ids
        )->where([
            ['task_status','=','Finish']
        ])->orderBy(
            'id','DESC'
        )->get();
        
        $data=[
            'auth_admin'=>$auth_admin,
            'overdue'=>$overdue,
            'responsible'=>$responsible,
            'assisting'=>$assisting,
            'following'=>$following,
            'created'=>$created,
            'todays'=>$todays,
            'upcoming'=>$upcoming,
            'completed'=>$completed
        ];

        return view('admin.task.index', $data);

    }

    public function tasks_report(){ 

        $list=\App\Models\AdminTask::orderBy(
            'task_date_time', 'desc'
        )->paginate(40);
 
        $data=[
            'list'=>$list,
            'page_sl'=>new PageSL($list),
            'auth_admin'=>auth_user('admin')
        ]; 

        return view('admin.task.task_report', $data);

    }

    public function tasks_overview(){

        $dates=[];

        for($i=0; $i<10; $i++){
            if($i) array_push($dates, now()->addDays($i));
            else array_push($dates, now());
        }

        $collected_dates=collect($dates);
        $start_date=$collected_dates->first();
        //$end_date=$collected_dates->last();

        $assigned_admins=model('AdminTaskRelatedAdmin')::where([
            'type'=>'Responsible Person'
        ])->get();

        $assigned_tasks=model('AdminTask')::whereIn(
            'id', $assigned_admins->pluck('admin_task_id')
        )->whereDate(
            'task_date_time', '>=', $start_date->toDateString()
        )->orderBy('start_date_time')->get();

        $admins=model('Admin')::whereIn(
            'id', $assigned_admins->whereIn('admin_task_id', $assigned_tasks->pluck('id'))->pluck('admin_id')
        )->get();

        $overview_matrix=[];

        foreach($admins as $admin){

            $temp=[
                'admin'=>$admin,
                'tasks'=>[]
            ];

            $tasks=model('AdminTask')::whereIn(
                'id',
                $assigned_admins->where(
                    'admin_id', $admin->id
                )->pluck('admin_task_id')
            )->whereDate(
                'task_date_time', '>=', $start_date->toDateString()
            )->orderBy('start_date_time')->get();

            foreach($tasks as $task){

                $status=$task->task_status;

                if($status=='Created' || $status=='Pause'){
                    $bg_color='bg-danger';
                }elseif($status=='Start'){
                    $bg_color='bg-warning';
                }elseif($status=='Finish'){
                    $bg_color='bg-success';
                }

                $inner_temp=[
                    'task'=>$task,
                    'bg_color'=>$bg_color
                ];

                $col_start=NULL;
                $col_end=NULL;

                foreach($dates as $key=>$date){

                    $start_date=now()->parse(
                        $task->start_date_time
                    )->startOfDay();

                    $end_date=now()->parse(
                        $task->task_date_time
                    )->startOfDay();

                    $start_of_date=$date->startOfDay();

                    if($start_of_date->gte($start_date) && is_null($col_start)){
                        $col_start=$key;
                    }

                    if($start_of_date->lte($end_date)){
                        $col_end=$key;
                    }

                }

                $inner_temp['col_start']=$col_start;
                $inner_temp['col_end']=$col_end;

                array_push($temp['tasks'], $inner_temp);

            }

            array_push($overview_matrix, $temp);

        }

        //dd($overview_matrix);

        $data=[
            'auth_admin'=>auth_user('admin'),
            'dates'=>$dates,
            'overview_matrix'=>$overview_matrix
        ];

        return view('admin.task.task_overview', $data);
        
    }

    public function extra_permission($id)
    {
        $user=Admin::find($id);
        $given_permission = $user->getPermissionsViaRoles()->pluck('id')->toArray();
        $extra_permission = array();
        if($user->extra_permission != null){
            $extra_permission = json_decode($user->extra_permission, true);
        }

        $data = array();
        $parent_permissions = Permission::where('guard_name', 'admin')->where('parent_id', 0)->get();
        foreach ($parent_permissions as $key => $parent) {
            $childs = Permission::where('guard_name', 'admin')->where('parent_id', $parent->id)->get();
            $data[] = array(
                'parent' => $parent,
                'childs' => $childs,
            );
        }
        return view('admin.admins.extra_permission',compact('user','given_permission','extra_permission','data'));
    }

    public function set_extra_permission(Request $request, $id)
    {
        $user=Admin::find($id);
        if($user->extra_permission != null){
            $extra_permission = json_decode($user->extra_permission, true);
            foreach ($extra_permission as $key => $value) {
                $user->revokePermissionTo($value);
            }
        }
        if(count($request->input('permissions')) > 0){
            foreach ($request->input('permissions') as $key => $value) {
                $user->givePermissionTo($value);
            }

            $user->extra_permission = json_encode($request->input('permissions'), true);
        }else{
            $user->extra_permission = null;
        }
        
        $user->update();

        return redirect()->action('Admin\AdminController@index')->with('success','Successfully Updated!');

    }



    public function lead_login_job(Request $req) {
        
        $date = new \DateTime($req->year.'-'.$req->month.'-01'); 
        $days = intval($date->format('t')) + 1;

        $ids = model("Company")::whereNull('deleted_at')
        ->where('company_type',0)->pluck('id');

        foreach ($ids as $key => $id) {
            $total_lead=0;
            $total_agent_login=0;

            for ($i=1; $i < $days; $i++) { 

                $date = \Carbon\Carbon::parse($req->year.'-'.$req->month.'-'.$i)->toDateString();

                $exists = \DB::table("lead_create_and_agent_login_records")->where('company_id',$id)->whereDate('created_at',$date)->exists();

                if(!$exists){

                    $total_leads = \DB::table('leads')->where('company_id', $id)->whereDate("created_at", $date)->count();
        
                    // $total_agent_login =  model('LoginRecords')::whereHas('agent_data', function($q) use($id){
                    //     $q->where("company_id", $id);
                    // })->whereDate("created_at", $date)->count();
                    $company_users = \DB::table('agents')->where('company_id', $id)->pluck('id');
    
                    $total_agent_login = \DB::table('login_records')
                                        ->where('auth_type', 'agents')
                                        ->whereDate("created_at",'=', $date)
                                        ->whereIn('auth_id', $company_users)
                                        ->distinct('auth_id')->count('auth_id');
    
                    
                    if($total_leads > 0 || $total_agent_login > 0){
                        \DB::table("lead_create_and_agent_login_records")->insert([
                            'company_id'=>$id,
                            'total_leads'=>$total_leads,
                            'total_agent_login'=>$total_agent_login,
                            'created_at'=>$date
                        ]);
                    }

                }
            }
            
        }


        echo "Successfully done.";
	}


    public function agent_acivity_job(Request $req) {
        $date = new \DateTime($req->year.'-'.$req->month.'-01'); 
        $days = intval($date->format('t'));

        $year = 0;
        $next_month = 0;
        $pre_month = 0;
        $pre_year = 0;

        if($req->month == 12){
            $year = $req->year + 1;
            $next_month = 01;
            $pre_month = 11;
            $pre_year = $req->year;
        }elseif($req->month == 1){
            $year = $req->year;
            $next_month = $req->month + 1;
            $pre_month = 12;
            $pre_year = $req->year - 1;
        }else{
            $year = $req->year;
            $next_month = $req->month + 1;
            $pre_month = $req->month - 1;
            $pre_year = $req->year;
        }


        $next_month_start_date = new \DateTime($year.'-'.$next_month.'-01');
        $pre_month_start_date = new \DateTime($pre_year.'-'.$pre_month.'-01');

        $query = model('Company')::whereIn('package_id',[2,3,6])->whereIn('apply_preference_status', [1,3]);

        $c_ids = (clone $query)->pluck('id');

        $agent_query = model('Agent')::whereIn('company_id', $c_ids)
                    ->where('type',1)
                    ->whereDate('created_at','>',$pre_month_start_date)
                    ->whereDate('created_at','<',$next_month_start_date);

        $total_user = (clone $agent_query)->withTrashed()->count();

        $active_user = (clone $agent_query)->withTrashed()->where('status',1)->count();

        $expired_c_ids =(clone $query)->whereMonth('expired_date', $req->month)
                        ->whereYear('expired_date', $req->year)
                        ->pluck('id');

        $lost_user = model('Agent')::where('type',1)->whereIn('company_id', $expired_c_ids)
                    ->withTrashed()
                    ->count();

        \DB::table('user_monthly_records')->insert([
            'month'=>date("F", mktime(null, null, null, $req->month)),
            'year'=>$req->year,
            'total_user'=>$total_user,
            'total_active_user'=>$active_user,
            'total_lost_user'=>$lost_user,
            'created_at'=> new \DateTime($req->year.'-'.$req->month.'-'.$days)
        ]);


        echo "Successfully done.";
	}

}
