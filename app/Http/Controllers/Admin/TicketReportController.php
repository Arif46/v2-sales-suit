<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Input;

class TicketReportController extends Controller
{
    //Activity Log Report
    public function index(Request $request)
    {  
        $request->flash(); 
        
        $users_name = model('Admin')::select('id','name')->where('status',1)->orderBy('name','ASC')->get();

        $user_activity_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->orderBy('created_at','DESC'); 

        if($request->from && $request->to) { 
            $user_activity_list= $user_activity_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString()); 

        }elseif($request->from){
            $user_activity_list= $user_activity_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()); 

        }elseif($request->to){
            $user_activity_list= $user_activity_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

        }elseif($request->user){

            $userIDs = model('Admin')::where('id',$request->user)->pluck('id'); 
            
            $user_activity_list = $user_activity_list->whereIn(
                'user_id',$userIDs
            )->where('creator_type','admin'); 

        }

        // elseif($request->user && $request->from && $request->to){

        //     $userIDs = model('Admin')::where('id', $request->user)->pluck('id'); 
            
        //     $user_activity_list = $user_activity_list->whereIn(
        //         'user_id',$userIDs
        //     )->whereDate(
        //         'created_at','>=',Carbon::parse($request->from)->toDateString()
        //     )->whereDate(
        //         'created_at','<=',Carbon::parse($request->to)->toDateString()
        //     )->where('creator_type','admin'); 
            
        // }elseif($request->user && $request->from){

        //     $userIDs = model('Admin')::where('id', $request->user)->pluck('id'); 
            
        //     $user_activity_list = $user_activity_list->whereIn(
        //         'user_id',$userIDs
        //     )->whereDate(
        //         'created_at','>=',Carbon::parse($request->from)->toDateString()
        //     )->where('creator_type','admin');

        // }elseif($request->user && $request->to){

        //     $userIDs = model('Admin')::where('id', $request->user)->pluck('id'); 
            
        //     $user_activity_list = $user_activity_list->whereIn(
        //         'user_id',$userIDs
        //     )->whereDate(
        //         'created_at','<=',Carbon::parse($request->to)->toDateString()
        //     )->where('creator_type','admin');

        // }

        else{

            $from_date = \Carbon\Carbon::now();
            $to_date = \Carbon\Carbon::now(); 
            $from = $from_date->format('Y-m-d');
            $to = $to_date->format('Y-m-d');

            $user_activity_list= $user_activity_list->whereDate(
                'created_at','>=',$from
            )->whereDate('created_at','<=',$to);
        }  
 

        $user_activity_list = $user_activity_list->get();  
        
        return view('admin.ticket_report.activities_report',compact('users_name','user_activity_list'));
    } 

    // Status wise report
    public function status_wise_report(Request $request)
    {
        $request->flash();

        $company_name = model('Company')::where(
                    'status',1
                )->select(
                    'id','name'
                )->orderBy(
                    'name','ASC'
                )->get();

        //creation
        $user_creator_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','created')->orderBy('created_at','DESC'); 

        //assign
        $user_assigned_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','assigned')->orderBy('created_at','DESC'); 

        //working
        $user_working_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','in_process')->orderBy('created_at','DESC');

        //fixed
        $user_fixed_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','fixed')->orderBy('created_at','DESC');

        //closed
        $user_closed_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','close')->orderBy('created_at','DESC');

        //comment
        $user_comment_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','comment')->orderBy('created_at','DESC');

        //reassigned
        $user_reassigned_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','reassigned')->orderBy('created_at','DESC');

        if($request->from && $request->to) {  
            // creation
            $user_creator_list= $user_creator_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString());

            //assign
            $user_assigned_list= $user_assigned_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //working
            $user_working_list= $user_working_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString()); 

            //fixed
            $user_fixed_list= $user_fixed_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //closed
            $user_closed_list= $user_closed_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //comment
            $user_comment_list= $user_comment_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

           //reassigned
            $user_reassigned_list= $user_reassigned_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

        }elseif($request->from){
            //creation
            $user_creator_list= $user_creator_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()); 
            //assign
            $user_assigned_list= $user_assigned_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString());

            //working
            $user_working_list= $user_working_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()); 

            //fixed
            $user_fixed_list= $user_fixed_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()); 

            //closed
            $user_closed_list= $user_closed_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString());

            //comment
            $user_comment_list= $user_comment_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString());

            //reassigned
            $user_reassigned_list= $user_reassigned_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString());

        }elseif($request->to){
            //creation
            $user_creator_list= $user_creator_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());
            //assign
            $user_assigned_list= $user_assigned_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //working
            $user_working_list= $user_working_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //fixed
            $user_fixed_list= $user_fixed_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //closed
            $user_closed_list= $user_closed_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //comment
            $user_comment_list= $user_comment_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

            //reassigned
            $user_reassigned_list= $user_reassigned_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

        }else{
            $from_date = \Carbon\Carbon::now();
            $to_date = \Carbon\Carbon::now(); 
            $from = $from_date->format('Y-m-d');
            $to = $to_date->format('Y-m-d');

            //creation
            $user_creator_list= $user_creator_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);
            //assign
            $user_assigned_list= $user_assigned_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to); 
            //working
            $user_working_list= $user_working_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);
            //fixed
            $user_fixed_list= $user_fixed_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);

            //closed
            $user_closed_list= $user_closed_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);

            //comment
            $user_comment_list= $user_comment_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);

            //reassigned
            $user_reassigned_list= $user_reassigned_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);
        }   


        if($request->company){

            $tokenIDs = model('ManageTicket')::where('company_id', $request->company)->pluck('id');  
            //creator
            $user_creator_list = $user_creator_list->whereIn('module_id',$tokenIDs); 
            //comment
            $user_comment_list = $user_comment_list->whereIn('module_id',$tokenIDs); 

        }elseif($request->company && $request->from && $request->to ){

            $tokenIDs = model('ManageTicket')::where('company_id', $request->company)->pluck('id');  
            //creator
            $user_creator_list = $user_creator_list->whereIn(
                'module_id',$tokenIDs
            )->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString()); 
            //comment
            $user_comment_list = $user_comment_list->whereIn(
                'module_id',$tokenIDs
            )->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString());

        }elseif($request->company && $request->from){

            $tokenIDs = model('ManageTicket')::where('company_id', $request->company)->pluck('id');  
            //creator
            $user_creator_list = $user_creator_list->whereIn(
                'module_id',$tokenIDs
            )->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            ); 
            //comment
            $user_comment_list = $user_comment_list->whereIn(
                'module_id',$tokenIDs
            )->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            );

        }elseif($request->company && $request->to) {

           $tokenIDs = model('ManageTicket')::where('company_id', $request->company)->pluck('id');  
            //creator
            $user_creator_list = $user_creator_list->whereIn(
                'module_id',$tokenIDs
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString()); 
            //comment
            $user_comment_list = $user_comment_list->whereIn(
                'module_id',$tokenIDs
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString());


        }

        $user_creator_list    = $user_creator_list->get();
        $user_assigned_list   = $user_assigned_list->get();
        $user_working_list    = $user_working_list->get();
        $user_fixed_list      = $user_fixed_list->get();
        $user_closed_list     = $user_closed_list->get();
        $user_comment_list    = $user_comment_list->get();
        $user_reassigned_list = $user_reassigned_list->get();
        

    return view('admin.ticket_report.status_wise_report',compact('company_name','user_creator_list','user_assigned_list','user_working_list','user_fixed_list','user_closed_list','user_comment_list','user_reassigned_list'));
    } 

    // Reassigned report
    public function reassigned_report(Request $request)
    {
        $request->flash();

        $user_activity_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','reassigned')->orderBy('created_at','DESC'); 


        if($request->from && $request->to) { 
            $user_activity_list= $user_activity_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString()); 

        }elseif($request->from){
            $user_activity_list= $user_activity_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()); 

        }elseif($request->to){
            $user_activity_list= $user_activity_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

        }else{
            $from_date = \Carbon\Carbon::now();
            $to_date = \Carbon\Carbon::now(); 
            $from = $from_date->format('Y-m-d');
            $to = $to_date->format('Y-m-d');

            $user_activity_list= $user_activity_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);
        }   

        $user_activity_list = $user_activity_list->get();

       return view('admin.ticket_report.reassigned_report',compact('user_activity_list'));
    }

    // Reopened report
    public function reopened_report(Request $request)
    {
        $request->flash();

        $user_activity_reopened_list = model('AdminCrudOperation')::where(
            'module_type','Ticket'
        )->where('action_type','reopen')->orderBy('created_at','DESC'); 


        if($request->from && $request->to) { 
            $user_activity_reopened_list= $user_activity_reopened_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()
            )->whereDate('created_at','<=',Carbon::parse($request->to)->toDateString()); 

        }elseif($request->from){
            $user_activity_reopened_list= $user_activity_reopened_list->whereDate(
                'created_at','>=',Carbon::parse($request->from)->toDateString()); 

        }elseif($request->to){
            $user_activity_reopened_list= $user_activity_reopened_list->whereDate(
                'created_at','<=',Carbon::parse($request->to)->toDateString());

        }else{
            $from_date = \Carbon\Carbon::now();
            $to_date = \Carbon\Carbon::now(); 
            $from = $from_date->format('Y-m-d');
            $to = $to_date->format('Y-m-d');

            $user_activity_reopened_list= $user_activity_reopened_list->whereDate(
                'created_at','>=',$from)->whereDate('created_at','<=',$to);
        }   

        $user_activity_reopened_list = $user_activity_reopened_list->get();

       return view('admin.ticket_report.reopened_report',compact('user_activity_reopened_list'));
    }
 
     
}
