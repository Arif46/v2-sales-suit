<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ManageTicket;
use App\Models\CrudOperation;
use App\Models\LoginRecords;
use App\Models\TicketComment;
use App\Models\TicketDepartment;
use App\Models\TicketProduct;
use App\Models\TicketPriority;
use App\Models\TicketAttachment;
use App\Models\Admin;
use App\Models\AdminCrudOperation;
use App\Models\TkTag;
use App\Models\Media;
use App\Models\TicketTag;
use App\Models\AwsMedia;
use Session;
use Illuminate\Support\Facades\Mail;
use Auth;
use DateTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ManageTicketController extends Controller{


    public function token_dashboard(){

        $admin =Auth::guard('admin')->user();  

        $data['open']=model('ManageTicket')::where('status','open')->whereNotNull('creator_agent_id')->count();
        $data['assigned'] =model('ManageTicket')::where('status','assigned')->whereNotNull('creator_agent_id')->count();
        $data['working'] =model('ManageTicket')::where('status','in_process')->whereNotNull('creator_agent_id')->where('redo','=',0)->count(); 

        $fixed_ticket_ids =model('ManageTicket')::where(
                'status', 'fixed'
            )->whereNotNull(
                'creator_agent_id'
            )->whereMonth(
                'created_at',now()->month
            )->pluck('id');

        $close_ticket_ids = model('ManageTicket')::where(
                'status','close'
            )->whereNotNull(
                'creator_agent_id'
            )->whereMonth(
                'created_at',now()->month
            )->pluck('id');

        $ticket_ids = $fixed_ticket_ids->merge($close_ticket_ids); 

        $data['fixed_close_total'] =model('ManageTicket')::whereIn(
                'id',  $ticket_ids
            )->whereNotNull('creator_agent_id')->count();

        $data['reopen']=model('ManageTicket')::where(
            'status','in_process'
        )->whereNotNull('creator_agent_id')->where('redo','>',0)->count();
        

        $data['user_wise_assigned_total'] =model('ManageTicket')::where(
                'status','assigned'
            )->whereNotNull('creator_agent_id')->where(
                'assigned_to',$admin->id
            )->count();

        $data['user_wise_start_total'] =model('ManageTicket')::where(
                'status','in_process' 
            )->whereNotNull('creator_agent_id')->where(
                'redo','=',0
            )->where(
                'assigned_to',$admin->id
            )->count(); 

        $data['user_wise_fixed_close_total'] =model('ManageTicket')::whereIn(
                'id',  $ticket_ids
            )->whereNotNull('creator_agent_id')->where(
                'assigned_to',$admin->id
            )->count(); 

        $data['user_wise_reopen_total']=model('ManageTicket')::where(
                'status','in_process'
            )->whereNotNull('creator_agent_id')->where(
                'assigned_to',$admin->id
            )->where(
                'redo','>',0
            )->count();

        $data['user_last_activity']=model('AdminCrudOperation')::where(
                'module_type','Ticket' 
            )->where(
                'creator_type','agent'
            )->whereDate(
                'created_at','=',Carbon::today()
            )->orderBy('created_at','DESC')->get();

        $data['user_last_activity_user_wise']=model('AdminCrudOperation')::where(
                'module_type','Ticket'
            )->where(
                'creator_type','agent'
            )->where(
                'user_id', $admin->id
            )->whereDate(
                'created_at','=',Carbon::today()
            )->orderBy('created_at','DESC')->get();

       return view('admin.manage_tickets.dashboard',$data); 
    }

	public function index(Request $request){ 
 
        $admin =Auth::guard('admin')->user(); 

         $request->flash();

         //dd($request->has_comment); 

        if(Auth::guard('admin')->user()->is_supervisor ==1){
 
        $tickets = model('ManageTicket')::with('company')->whereNotNull('creator_agent_id')->orderBy('id','DESC');


        if($request->type =='apply'){

            $tickets->whereNotNull('creator_applyuser_id');

        }elseif($request->type =='franchise'){

            $tickets->whereNotNull('creator_franchise_id');
        }  

        if($request->assigned_to){ 
            $tickets->where('assigned_to', $request->assigned_to); 
        } 

        if($request->status){ 
              $tickets->where('status', 'like', "%{$request->status}%"); 
        }else{
            $tickets->whereIn('status', ['assigned','open','in_process','fixed']); 
        }  

        if($request->from && $request->to){ 
            $tickets->whereDate('created_at', '>=',Carbon::parse($request->from))
                        ->whereDate('created_at', '<=',Carbon::parse($request->to)); 
        }


        if($request->has_comment =='on'){

            $ticket_ids =model('TicketComment')::pluck('ticket_id')->toArray();
            $tickets->whereIn('id', $ticket_ids); 
        }


       

        $data=[ 
            'tickets'    =>$tickets->get(),
            'users'      => Admin::orderBy('name','ASC')->where('status',1)->get(),
            'products'   => TicketProduct::where('status',1)->orderBy('name','ASC')->get(),
            'has_comment' => $request->has_comment, 
        ];  

        return view('admin.manage_tickets.index', $data);  

        

        }elseif(Auth::guard('admin')->user()->is_supervisorn !=1){  
          
            // Normal user   
            $tickets = model('ManageTicket')::where('assigned_to',$admin->id)
                                            ->whereNotNull('creator_agent_id') 
                                            ->orWhere('requester_id',$admin->id) 
                                            ->orWhere('creator_admin_id',$admin->id)   
                                            ->orderBy('id','DESC'); 


            if($request->type =='apply'){

                $tickets->whereNotNull('creator_applyuser_id');

            }elseif($request->type =='franchise'){

                $tickets->whereNotNull('creator_franchise_id');
            }
             

            if($request->assigned_to){ 
                $tickets->where('assigned_to', $request->assigned_to); 
            } 

            if($request->status){ 
                $tickets->where('status', 'like', "%{$request->status}%"); 
            }  

            if($request->from && $request->to){ 
                $tickets->whereDate('created_at', '>=',Carbon::parse($request->from))
                        ->whereDate('created_at', '<=',Carbon::parse($request->to)); 
            }

            if($request->has_comment =='on'){
                $ticket_ids =model('TicketComment')::pluck('ticket_id')->toArray();
                $tickets->whereIn('id', $ticket_ids); 
            } 

           

            $data=[   
                'tickets' => $tickets->get(), 
                'users' => Admin::orderBy('name','ASC')->where('status',1)->get(), 
            ]; 

            return view('admin.manage_tickets.index', $data); 

        }

	}

    public function getAssignToList(Request $request){

          $users= model('Admin')::where('department_id',$request->department_id)->where('status',1)->orderBy('name','ASC')->pluck('name','id'); 
           
          return response()->json($users);
    }

    public function create(){

        $data=[
            'department_type' => TicketDepartment::where('status',1)->orderBy('department','ASC')->get(), 
            'products' => TicketProduct::where('status',1)->orderBy('name','ASC')->get(),
            'users'    =>model('Admin')::where('status',1)->orderBy('name','ASC')->get(),
            'priority' =>model('TicketPriority')::orderBy('id','ASC')->get() 
          ];

        return view('admin.manage_tickets.add',$data);
    }

    public function store(Request $request){ 

        $admin = Auth::guard('admin')->user();

        $carbon =new \Carbon\Carbon();
        $request->validate( [
            'department_type'=>'required',
            'product_id'     =>'required', 
            'subject'        =>'required'  
        ]);

            $ticket = new ManageTicket; 
            $ticket->department_type  = $request->department_type;
            $ticket->product_id       = $request->product_id;
            $ticket->subject          = $request->subject;
            $ticket->description      = $request->description;
            $ticket->priority         = $request->priority; 
            if($request->assigned_to){
                $ticket->assigned_to  = $request->assigned_to;
                $ticket->start_time   = now(); 
            }
            
            $ticket->ticket_number    = uniqid(); 
            $ticket->creator_admin_id = $admin->id; 
            $ticket->status           = $request->status;

            if($request->status=="completed"){
                $ticket->end_time =now();
            }else{
               $ticket->end_time =NULL;
            }  

            // if(isset($request->attachment)){

            //     foreach($request->attachment as $file){ 

            //         upload_media($file, [ 
            //             'model_id'=>$ticket->id
            //         ]); 
            //     }

            //     $ticket->attachment=$media->id;
            // }
            
            $ticket->save();

            

        //attachment upload
        $input_all = $request->all();

        if(isset($request->attachment)){
            foreach($input_all['attachment'] as $key => $attach){
                $data=new TicketAttachment;
                $data->ticket_id   = $ticket->id;
                $data->uploaded_by = $admin->id;
                $destinationPath   =   public_path('/uploads/files/ticket_attachment');
                $file = $input_all['attachment'][$key];
                //$file = $attach;
                $ext = $file->getClientOriginalExtension();
                $fileName = uniqid().'.'.$ext;
                if(file_exists($destinationPath.'/'.$fileName)){
                    @unlink($destinationPath.'/'.$fileName);
                }
                $file->move($destinationPath, $fileName);
                $data->attachment = $fileName;
                $data->save(); 
            } 
        }

        

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='create ticket';
            $operation->action_type ='add';
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $admin->id;
            $operation->save();   

            return redirect('admin/manage-tickets')->with('success', 'Ticket Inserted Successfully.');

    }

	public function assign($id,$asign){
        
        $admin = Auth::guard('admin')->user();

        $carbon = new \Carbon\Carbon;

        $check_assigned = ManageTicket::where('id',$id)->whereNotNull('assigned_to')->first();


		$data = ManageTicket::find($id);
		$data->assigned_to = $asign;
        if($check_assigned){
           $data->previous_assigned = $check_assigned->assigned_to; 
        }
        $data->status = 'assigned';
        $data->start_time =$carbon->now();
		$data->update();  

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket'; 

        $assigned_user =model('Admin')::where('id',$asign)->first(); 
        $by_user =model('Admin')::where('id',$admin)->first(); 
           
        if($check_assigned){
            $operation->summary = 'has reassigned token #'.$data->ticket_number.' '.'to '.$assigned_user->name.' '.$by_user->name;

            $operation->action_type  ='reassigned';
            $operation->creator_type ='admin';
            $operation->module_id    = $data->id; 
            $operation->user_id      = $admin->id;
            $operation->save();

        }else{
            $operation->summary = 'has assigned token #'.$data->ticket_number.' '.'to '.$assigned_user->name.' '.$by_user->name;
            $operation->action_type  ='assigned';
            $operation->creator_type ='admin';
            $operation->module_id    = $data->id; 
            $operation->user_id      = $admin->id;
            $operation->save();
        }
         
        $userToNotify = model('Admin')::where('id',$asign)->first();

        if(!empty($userToNotify)){

            $notification =\Notification::send($userToNotify, new \App\Notifications\TicketNotification($data,"Assigned",$admin)
            );

       }


        try{

            $token=$data;

            $assignment_notification=new \App\Mail\SupportToken\AssignmentNotification($token);

            if(cn($assignment_notification, 'admin.email', NULL)){

                \Mail::to(
                    $assignment_notification->admin->email
                )->queue($assignment_notification);

            }
           
        }catch(\Exception $ex){

            info($ex->getMessage());
           
        }


	}

    public function assisting($id,$assisting){
        $admin = Auth::guard('admin')->user();

        $carbon = new \Carbon\Carbon;

        $data = ManageTicket::find($id);
        $data->assisting = $assisting;
        $data->status = 'assigned';
        //$data->start_time =$carbon->now();
        $data->update(); 

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->summary     ='ticket assisting udated';
        $operation->action_type ='updated';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();
    }

	public function status($id,$status){

        $admin = Auth::guard('admin')->user(); 

        $carbon = new \Carbon\Carbon;

		$data = ManageTicket::find($id);
		$data->status   = $status;

        // if($status=='fixed'){
        //     $data->end_time = $carbon->now(); 
        // }else{
        //     $data->end_time = NULL;
        // }
        
		$data->update(); 

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->summary     ='has '.$status.' on token #'.$data->ticket_number; 
        $operation->action_type = $status;
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();
	}


    public function productUpdate($id,$product){

        $admin = Auth::guard('admin')->user();  

        $data = ManageTicket::find($id);
        $old_product = $data->ticket_product->name; 
        $data->product_id = $product; 
        $data->update(); 

        $changed_product = TicketProduct::where('id',$product)->first();
        $new_product     = $changed_product->name;

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->summary     ='updated the product from '.$old_product. ' to '.$new_product;
        $operation->action_type ='updated';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

    }

    public function departmentUpdate($id,$department){

        $admin = Auth::guard('admin')->user();  

        $data = ManageTicket::find($id);
        $old_department = $data->department_types->department; 
        $data->department_type = $department; 
        $data->update(); 

        $changed_department = TicketDepartment::where('id',$department)->first();
        $new_department     = $changed_department->department;

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->creator_type ='admin';
        $operation->summary     ='updated the department from '.$old_department. ' to '.$new_department. ' this ticket #'.$data->ticket_number;
        $operation->action_type ='updated';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

    }

    public function priorityUpdate($id,$priority){

        $admin = Auth::guard('admin')->user();  

        $data = ManageTicket::find($id);
        $old_priority = $data->ticket_priority->name; 
        $data->priority = $priority; 
        $data->update(); 

        $changed_priority = TicketPriority::where('id',$priority)->first();
        $new_priority     = $changed_priority->name;

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->creator_type ='admin';
        $operation->summary     ='has updated the priority from '.$old_priority. ' to '.$new_priority. ' this token #'.$data->ticket_number;
        $operation->action_type ='updated';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

    }

    public function ticket_tags_update(Request $request){
          
        $tags = $request->tags; 

        $selected_tags_count = count($tags);

        $admin = Auth::guard('admin')->user();  

        $ticket = ManageTicket::find($request->ticket_id); 

        $count_tags = TicketTag::where('ticket_id',$request->ticket_id)->count();

        //$tag_name = TkTag::where('id',$request->tags)->first(); 


        TicketTag::where('ticket_id',$request->ticket_id)->delete();

        if(is_array($tags)) {  

            foreach ($tags as $row) { 
                $multi_tags               = new TicketTag;
                $multi_tags->ticket_id    = $ticket->id;
                $multi_tags->t_tag_id     = $row;
                $multi_tags->created_by   = $admin->id;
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
            $operation->user_id     = $admin->id;
            $operation->save();

         }else{ 
            $operation= new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='has removed the tag from token #'.$ticket->ticket_number;
            $operation->action_type ='updated';
            $operation->creator_type ='admin';
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $admin->id;
            $operation->save();

         }
             

    }

	public function details($id){
		$ticket = ManageTicket::find($id);
        $users =model('Admin')::get();
		$comments = TicketComment::where('ticket_id',$ticket->id)->orderBy('id', 'DESC')->get();
        $priority =model('TicketPriority')::orderBy('id','ASC')->get();
        $products = TicketProduct::where('status',1)->orderBy('name','ASC')->get();
		return view('admin.manage_tickets.details', compact('ticket','comments','priority','users','products'));
	}

	public function comment_store(Request $request){
		$this->validate(request(), [
             'comment'=>'required' 
        ]);

        $admin = Auth::guard('admin')->user(); 

        //$ticket = ManageTicket::find($id);
        $ticket =model('ManageTicket')::find($request->ticket_id);
        
        $comment = new TicketComment();
        $comment->comment    = $request->comment;
        $comment->created_by = $admin->id; 
        $comment->creator_type = 'admin';

        // if($request->attachment instanceof \Illuminate\Http\UploadedFile){
        // 	$media=upload_media($request->attachment);
        // 	$comment->attachment=$media->id;
        // }

        if($request->attachment instanceof \Illuminate\Http\UploadedFile){
            $media=upload_aws_media($request->attachment,[ 
                 'model' =>get_class($ticket),
                 'model_id'=>$request->ticket_id
                ]);
            $comment->attachment=$media->id;
        }

        //$comment->ticket_id = $ticket->id;
        $comment->ticket_id = $request->ticket_id;
         
        $comment->save(); 

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->summary     ='has provided a comment on token #'.$ticket->ticket_number;
        $operation->action_type ='comment';
        $operation->module_id   = $request->ticket_id; 
        $operation->user_id     = $admin->id;
        $operation->creator_type = 'admin'; 
        $operation->save();

        $user_ticket_info = model('ManageTicket')::where('id',$request->ticket_id)->first();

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
        if($user_ticket_info->creator_agent_id !=NULL){
            $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));
                }
            }
        }


        if($user_ticket_info->creator_applyuser_id !=NULL){ 
            $userToNotify= model('Applyuser')::whereIn('type', [1,2])->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));
                }
            }

        } 

        if($user_ticket_info->creator_franchise_id !=NULL){ 
            $userToNotify= model('Applyuser')::where('type',3)->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));
                }
            }

        } 

        if($user_ticket_info->creator_franchise_id !=NULL && $user_ticket_info->company_id !=NULL){ 
           $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Comment",$admin,$comment));
                }
            }

        } 

        // $receiver = $ticket->creator_agent->first();
        // Mail::send('email.comment', ['receiver' => $receiver], function ($m) use ($receiver) {
        //     $m->from('admin@iecc.co.uk', 'SAMS Global');
        //     $m->to($receiver->email, $receiver->name)->subject('New Comment Added.');
        // });
        
       return redirect()->action('Admin\ManageTicketController@ticket_details', $ticket->id)->with('success','#'.$ticket->ticket_number.' '.'token comment created Successfully!.');
	}

    public function destroy($id){

        $ticketAttachment = TicketAttachment::where('ticket_id', $id)->delete();
        $ticket = ManageTicket::find($id);
        $admin = Auth::guard('admin')->user();

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->summary     ='ticket delete';
        $operation->action_type ='delete';
        $operation->module_id   = $ticket->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        ManageTicket::whereId($id)->delete();
        return redirect()->action('Admin\ManageTicketController@index')->with('success','Successfully Deleted!');
    }

    public function destroy_token($id){

        $ticket  = ManageTicket::find($id);
        $admin   = Auth::guard('admin')->user();
        $comment = TicketComment::where('ticket_id',$id)->delete();
        $tags    = TicketTag::where('ticket_id',$id)->delete();

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->summary     ='deleted this token # '.$ticket->ticket_number;
        $operation->action_type ='delete';
        $operation->module_id   = $ticket->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        ManageTicket::whereId($id)->delete();
        return redirect()->action('Admin\ManageTicketController@index')->with('success', 'Token #'.$ticket->ticket_number.' Successfully Deleted!');
    }


    public function ticket_details(ManageTicket $ticket){ 
        
        $admin =Auth::guard('admin')->user();  

        $users =model('Admin')::where('status',1)->orderBy('name','ASC')->get();
        //$products = TicketProduct::where('status',1)->orderBy('name','ASC')->get();
        $priority = TicketPriority::where('status',1)->orderBy('name','ASC')->get();
        $department = TicketDepartment::where('status',1)->orderBy('department','ASC')->get();

        $ticket_tags = TkTag::orderBy('title','ASC')->get();
        $tag_count = TicketTag::where('ticket_id', $ticket->id)->count();

        if($ticket->ticketTags){
            $tags_array = $ticket->ticketTags->pluck('t_tag_id')->toArray();
        }else{
            $tags_array =[];
        } 

        $comments = TicketComment::where('ticket_id',$ticket->id)->orderBy('id', 'DESC')->get(); 

        $total_comment = model('TicketComment')::where('ticket_id',$ticket->id)->count(); 
      

        $activity_logs = AdminCrudOperation::with('activity_user')->where('module_type','Ticket')->where('module_id',$ticket->id)->orderBy('id','DESC')->get(); 

        $last_activity =AdminCrudOperation::where('module_type','Ticket')->where('module_id',$ticket->id)->orderBy('id','DESC')->first();

        // $count_attachment = Media::where('model_id',$id)->where('model','App\Models\ManageTicket')->count();

         $count_attachment = AwsMedia::where('model_id',$ticket->id)->where('model','App\Models\ManageTicket')->count();
 

         // Token Duration Summery 

        $create_time=AdminCrudOperation::where('module_type','Ticket')->where('action_type','created')->where('module_id',$ticket->id)->first();


        $open_time = Carbon::parse($create_time->created_at);

         //$start_time_create = new DateTime($create_time->created_at); 


        $assigned_time=AdminCrudOperation::where('module_type','Ticket')->where('action_type','assigned')->where('module_id',$ticket->id)->first();


        if($assigned_time !=NULL){
             //$assign_time_create = new DateTime($assigned_time->created_at);  
            $start_assigned_time = Carbon::parse($assigned_time->created_at);

            if($start_assigned_time){
              $assign_time_duration = $open_time->diff($start_assigned_time); 
            }  
        } 
  
        $start_time=AdminCrudOperation::where('module_type','Ticket')->where('action_type','in_process')->where('module_id',$ticket->id)->first();

        if($start_time !=NULL){
             //$start_time_create = new DateTime($start_time->created_at); 
            $start_working_time = Carbon::parse($start_time->created_at); 

            if($start_working_time && $start_assigned_time ){
                 $start_time_duration = $start_assigned_time->diff($start_working_time);
            } 
        }  

        $fixed_time=AdminCrudOperation::where('module_type','Ticket')->where('action_type','fixed')->where('module_id',$ticket->id)->first();

        if($fixed_time !=NULL){
            //$fixed_time_create = new DateTime($fixed_time->created_at); 
            $start_fixed_time = Carbon::parse($fixed_time->created_at); 

            if($start_fixed_time && $start_working_time){
                $fixed_time_duration = $start_working_time->diff($start_fixed_time);
            }  
        }  

        $reopen_time=AdminCrudOperation::where('module_type','Ticket')->where('action_type','reopen')->where('module_id',$ticket->id)->first();

        $close_time=AdminCrudOperation::where('module_type','Ticket')->where('action_type','close')->where('module_id',$ticket->id)->first();

        if($close_time !=NULL){ 
            //$close_time_create = new DateTime($close_time->created_at);
            $start_close_time = Carbon::parse($close_time->created_at);
            
            if($start_close_time && $start_fixed_time){
              $close_time_duration = $start_fixed_time->diff($start_close_time);
            }  
        }  

         // $total_time_calculation = ($assign_time_duration + $start_time_info + $fixed_time_info + $close_time_info);
         //dd($total_time_calculation);

        $token = "token";  

        return view('admin.manage_tickets.ticket_list_details', compact('ticket','comments','activity_logs','priority','department','last_activity','count_attachment','ticket_tags','tags_array','total_comment','tag_count','users','create_time','assign_time_duration','start_time_duration','fixed_time_duration','reopen_time','close_time_duration','token')); 

    }


    public function close_status_update($status){

        $admin = Auth::guard('admin')->user();  

        $data = ManageTicket::find($status);
        $data->status = "close"; 
        $data->update(); 

        $comment = new TicketComment;
        $token_number = "'#$data->id'";
        $msg = "This token is now closed, If you want to discuss further about this, please create another token quoting this reference number '{$token_number}'";
        $comment->comment    = $msg;
        $comment->created_by = $admin->id; 
        $comment->creator_type = 'admin';  
        $comment->ticket_id = $data->id;
         
        $comment->save();

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='Ticket';
        $operation->creator_type ='admin';
        $operation->summary     ='has confirmed to close token #'.$data->ticket_number;
        $operation->action_type ='close';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();


        $user_ticket_info = model('ManageTicket')::where('id',$data->id)->first();
            
        // If Supervisor Close Notification  
        $userToNotify = model('Admin')::where('id',$user_ticket_info->assigned_to)->first();  
        if(!empty($userToNotify)){
        \Notification::send($userToNotify, new \App\Notifications\TicketNotification($data,"Close",$admin)); 
        }

        // If Not Assign From Person 
        $assigned_to = model('AdminCrudOperation')::where('module_id',$data->id)->where('action_type','assigned')->first();

        if($assigned_to->user_id != $admin->id){ 

            $userToNotify = model('Admin')::where('id',$assigned_to->user_id)->first();
            if(!empty($userToNotify)){
               \Notification::send($userToNotify, new \App\Notifications\TicketNotification($data,"Close",$admin)); 
           }
        }

        // Agent Company wise Notification  
        if($user_ticket_info->creator_agent_id !=NULL){
            
            $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

             if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($data,"Close",$admin));
                }
            }
        }

        if($user_ticket_info->creator_applyuser_id !=NULL){ 
            $userToNotify= model('Applyuser')::whereIn('type', [1,2])->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($data,"Close",$admin));
                }
            }

        }

        if($user_ticket_info->creator_franchise_id !=NULL){

            $userToNotify= model('Applyuser')::where('type',3)->where('company_id',$user_ticket_info->company_id)->get();

             if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($data,"Close",$admin));
                }
            }

        }


        if($user_ticket_info->creator_franchise_id !=NULL && $user_ticket_info->company_id !=NULL){ 
           $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

            if (count($userToNotify)>0) {
                foreach ($userToNotify as $key => $user) {
                    \Notification::send($user, new \App\Notifications\TicketNotification($data,"Close",$admin));
                }
            }

        }

        //Try to snd email to agent admin and creator about token close status.

        try{

            if($user_ticket_info->creator_agent_id !=NULL){

                $notification_mail=new \App\Mail\AgentSupportIssueClosed($data);

                $notify_admin_email=new \App\Mail\AgentSupportIssueClosed($data, ['agent_admin'=>TRUE]);

                $agent_email=cn($notification_mail, 'ticket.creator_agent.email', NULL);

                if($agent_email){

                    \Mail::to(
                        $agent_email
                    )->queue($notification_mail);

                    $agent_information = model('AgentInformation')::where(['agent_id'=>$data->creator_agent_id])->first();

                    $office = $agent_information->office;

                    if($office){ 
                        mail_counter($office);
                    }

                }

                if(isset($notify_admin_email->agent_admin) && $user_ticket_info->creator_agent_id !=$notify_admin_email->agent_admin->id){

                    \Mail::to(
                        $notify_admin_email->agent_admin->email
                    )->queue($notify_admin_email);

                    $agent_information = model('AgentInformation')::where(['agent_id'=>$data->creator_agent_id])->first();

                    $office = $agent_information->office;

                    if($office){ 
                        mail_counter($office);
                    }

                }
            }

            // Applyuser
            if($user_ticket_info->creator_applyuser_id !=NULL){ 

                $notification_apply_mail=new \App\Mail\SupportToken\ApplyuserSupportIssueClosed($data);

                $notify_apply_admin_email=new \App\Mail\SupportToken\ApplyuserSupportIssueClosed($data, ['apply_admin'=>TRUE]);


                $apply_email=cn($notification_apply_mail, 'ticket.creator_applyuser.email', NULL);

                if($apply_email){

                    \Mail::to(
                        $apply_email
                    )->queue($notification_apply_mail); 
                }

                if(isset($notify_apply_admin_email->apply_admin) && $user_ticket_info->creator_applyuser_id !=$notify_apply_admin_email->apply_admin->id){

                    \Mail::to(
                        $notify_apply_admin_email->apply_admin->email
                    )->queue($notify_apply_admin_email); 
                }
            }



            // Franchise
            if($user_ticket_info->creator_franchise_id !=NULL){
                
                $notification_franchise_mail=new \App\Mail\SupportToken\FranchiseSupportIssueClosed($data); 

                $franchise_email=cn($notification_franchise_mail, 'ticket.creator_franchise.email', NULL);

                if($franchise_email){

                    \Mail::to(
                        $franchise_email
                    )->queue($notification_franchise_mail); 
                }
            }

            /*if(isset($notify_franchise_admin_email->franchise_email)){

                \Mail::to(
                    $notify_franchise_admin_email->franchise_email->email
                )->queue($notify_franchise_admin_email); 
            }*/



        }catch(\Exception $ex){

            info($ex->getMessage());

        }

        return redirect()->route("admin.manage-tickets.index")->with('success', '#'.$data->ticket_number.' '.'token successfully closed.'); 

    }

    public function ticket_details_new($id){

        $ticket = ManageTicket::with('media')->find($id); 
        //$products = TicketProduct::where('status',1)->orderBy('name','ASC')->get();
        $priority = TicketPriority::where('status',1)->orderBy('name','ASC')->get();
        $department = TicketDepartment::where('status',1)->orderBy('department','ASC')->get();

        $ticket_tags = TkTag::orderBy('title','ASC')->get();
        $tag_count = TicketTag::where('ticket_id', $ticket->id)->count();

        $tags_array =$ticket->ticketTags->pluck('t_tag_id')->toArray();

        $comments = TicketComment::where('ticket_id',$ticket->id)->orderBy('id', 'DESC')->get();

        $total_comment = model('TicketComment')::where('ticket_id',$ticket->id)->count(); 
      

        $activity_logs = AdminCrudOperation::with('activity_user')->where('module_type','Ticket')->where('module_id',$id)->orderBy('id','DESC')->get();  


        $last_activity =AdminCrudOperation::where('module_type','Ticket')->where('module_id',$id)->orderBy('id','DESC')->first();

        // $count_attachment = Media::where('model_id',$id)->where('model','App\Models\ManageTicket')->count();

         $count_attachment = AwsMedia::where('model_id',$id)->where('model','App\Models\ManageTicket')->count(); 

        return view('admin.manage_tickets.ticket_list_details_new_OLD', compact('ticket','comments','activity_logs','priority','department','last_activity','count_attachment','ticket_tags','tags_array','total_comment','tag_count'));

    }


    public function archived_tickets(){

       /* if(admin_not_permitted('token_archived:155')){

         return redirect()->route('admin.admin_dashboard');
        }*/

       $data=[
            'tickets'    => ManageTicket::with('department_types')->whereNotNull('creator_agent_id') 
                            ->where('status','=','close') 
                            ->orderBy('id','DESC')
                            ->get(),
            'users'      => Admin::where('type',4)->get(), 
            'products'   => TicketProduct::where('status',1)->orderBy('name','ASC')->get(),
            
        ]; 

        return view('admin.manage_tickets.archived_tickets', $data);  
    }

    public function index_new(Request $request){ 

        $admin =Auth::guard('admin')->user(); 
         
        // $avg_time = ManageTicket::whereNotNull('start_time')->whereNotNull('end_time')->get();

        // $duration =0;
        // $count =0;
        // $avg_duration=0;

        // if($avg_time){

        //     foreach ($avg_time as $key => $row) {

        //         $start = \Carbon\Carbon::parse($row->start_time);
        //         $end = \Carbon\Carbon::parse($row->end_time); 
        //         $duration += $end->diff($start)->format('%H:%I:%S');  
        //         $count++; 
        //     }

        //     $avg_duration =round($duration/$count);
        // } 

        if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor ==1 || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor ==1 ||  Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor ==1){

        $data=[
            'tickets'    => ManageTicket::orderBy('id','DESC')->paginate(10),
            'users'      => Admin::orderBy('name','ASC')->get(),
            'products'   => TicketProduct::where('status',1)->orderBy('name','ASC')->get(),

            // $last_activity =AdminCrudOperation::where('module_type','Ticket')->where('module_id',$id)->orderBy('id','DESC')->first();
            // 'open_new'   => ManageTicket::where('status','in_process')->count(),
            // 'fixed'      => ManageTicket::where('status','completed')->count(),
            // 'closed'     => ManageTicket::where('status','closed')->count(),
            // 'unassigned' => ManageTicket::whereNull('assigned_to')->count(), 
            // 'avg_time'   => $avg_duration
        ]; 

        //dd($data);

        return view('admin.manage_tickets.index_new_OLD', $data); 

        // }

        // elseif(Auth::guard('admin')->user()->type==2 || Auth::guard('admin')->user()->type==3){ 

        //     //Only Ticket Creator show List

        //     $data=[
        //         'tickets'    => ManageTicket::where('creator_admin_id',$admin->id)->orderBy('id','DESC')->paginate(10),
        //         'users'      => Admin::where('type',4)->get(), 
        //         'products'   => TicketProduct::where('status',1)->orderBy('name','ASC')->get(),
        //         'open_new'   => ManageTicket::where('status','in_process')->count(),
        //         'fixed'      => ManageTicket::where('status','completed')->count(),
        //         'closed'     => ManageTicket::where('status','closed')->count(),
        //         'unassigned' => ManageTicket::whereNull('assigned_to')->count(), 
        //         'avg_time'   => $avg_duration
        //     ];


        //     return view('admin.manage_tickets.index_new', $data);


        }elseif(Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisorn !=1 || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisorn !=1 || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisorn !=1){ 
            // Normal user  
            $data=[  
                'tickets'    => ManageTicket::where('assigned_to',$admin->id) 
                                ->orWhere('requester_id',$admin->id) 
                                ->orWhere('creator_admin_id',$admin->id)   
                                ->orderBy('id','DESC')->paginate(10), 

                // 'open_new'   => ManageTicket::where('status','in_process')->count(),
                // 'fixed'      => ManageTicket::where('status','completed')->count(),
                // 'closed'     => ManageTicket::where('status','closed')->count(),
                // 'unassigned' => ManageTicket::whereNull('assigned_to')->count(), 
                // 'avg_time'   => $avg_duration
            ];


            //dd($data);

            return view('admin.manage_tickets.index_new', $data);

             // return view('admin.manage_tickets.ticket_list', $data); 

        }

    }

    public function child_problem_areas(Request $request){

        $child_problem_areas = model('ProblemArea')::where('parent_id',$request->problem_area_id)->orderBy('serial')->select('id','area')->get();

        return [
            'msg'=>'Child problem areas data',
            'data'=>[
                'child_problem_areas'=>$child_problem_areas
            ]
        ];

    }

    public function status_wise_token_list($slug){

         $admin =Auth::guard('admin')->user();  
         
         if($slug =='reopened'){
            $status ="in_process";  
         }elseif($slug =='working'){
            $status ="in_process";  
         }else{
            $status =$slug;
         }
 
    
        if(Auth::guard('admin')->user()->is_supervisor ==1){

         

            if($slug=="fixed_and_close"){
                $fixed_ticket_ids = ManageTicket::where(
                        'status', 'fixed'
                    )->whereNotNull(
                        'creator_agent_id'
                    )->whereMonth(
                        'created_at',now()->month
                    )->pluck('id');

                $close_ticket_ids = ManageTicket::where(
                        'status','close'
                    )->whereNotNull(
                        'creator_agent_id'
                    )->whereMonth(
                        'created_at',now()->month
                    )->pluck('id');

                $ticket_ids = $fixed_ticket_ids->merge($close_ticket_ids);

                $tickets = ManageTicket::whereIn(
                     'id',  $ticket_ids
                    )->whereNotNull(
                        'creator_agent_id'
                    )->orderBy('id','DESC');

            }else{ 

                $tickets = ManageTicket::with('company')->where(
                       'status', $status
                    )->whereNotNull(
                        'creator_agent_id'
                    )->orderBy('id','DESC');
            } 

            if($slug =='reopened'){
                $tickets->where('redo','>',0);
            } 

            $data=[
                'tickets'    => $tickets->get(),
                'users'      => Admin::where('status',1)->orderBy('name','ASC')->get(),
                'products'   => TicketProduct::where('status',1)->orderBy('name','ASC')->get() 
            ]; 

        return view('admin.manage_tickets.status_wise_token_list', $data);

        }else{ 

       /* elseif(Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisorn !=1 || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisorn !=1 || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisorn !=1){*/ 
            // Normal user 

            /*if(admin_not_permitted('token_dashboard:153')){

             return redirect()->route('admin.admin_dashboard');
            }*/

            $tickets = ManageTicket::with('company')->where(
                'status', $status
            )->whereNotNull(
                'creator_agent_id'
            )->where(
                'assigned_to',$admin->id
            )->orWhere(
                'requester_id',$admin->id
            )->orWhere(
                'creator_admin_id',$admin->id
            )->orderBy('id','DESC');

            if($slug=="fixed_and_close"){
                $fixed_ticket_ids = ManageTicket::where(
                        'status', 'fixed'
                    )->whereNotNull(
                        'creator_agent_id'
                    )->whereMonth(
                        'created_at',now()->month
                    )->pluck('id');

                $close_ticket_ids = ManageTicket::where(
                        'status','close'
                    )->whereNotNull(
                        'creator_agent_id'
                    )->whereMonth(
                        'created_at',now()->month
                    )->pluck('id');

                $ticket_ids = $fixed_ticket_ids->merge($close_ticket_ids);

                $tickets = ManageTicket::whereIn(
                    'id',  $ticket_ids
                )->whereNotNull(
                    'creator_agent_id'
                )->where(
                    'assigned_to',$admin->id
                )->orWhere(
                    'requester_id',$admin->id
                )->orWhere(
                    'creator_admin_id',$admin->id
                )->orderBy('id','DESC');

            }else{ 

                $tickets = ManageTicket::with('company')->where(
                    'status', $status
                )->whereNotNull(
                    'creator_agent_id'
                )->where(
                    'assigned_to',$admin->id
                )->orWhere(
                    'requester_id',$admin->id
                )->orWhere(
                    'creator_admin_id',$admin->id
                )->orderBy('id','DESC');
            }
           

            if($slug =='reopened'){
                $tickets->where('redo','>',0);
            }

            $data=[  
                'tickets' => $tickets->get()  
            ]; 

          return view('admin.manage_tickets.status_wise_token_list', $data);

        } 
    }
          

}
