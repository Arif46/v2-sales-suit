<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Models\Admin;
use App\Models\TicketComment;
use App\Services\InvoicePaymentService;

class AjaxController extends Controller{

    protected $invoicePaymentService;

    public function __construct(InvoicePaymentService $invoicePaymentService)
    {
        $this->invoicePaymentService = $invoicePaymentService;
    }

    public function get(Request $request, $name){

        $carbon=new \Carbon\Carbon;
        $admin=\Auth::guard('admin')->user();

        $data=[
            'name'=>$name,
            'carbon'=>$carbon,
            'admin'=>$admin
        ];

        /*if($name=='fetch_demo_booking_available_dates'){

            return [
                'msg'=>'Demo booking available date fetched successffully!.',
                'selected_dates'=>model('DemoBookingAvailableDate')::where([
                    'country_id'=>$request->country_id,
                    'added_by'=>$admin->id
                ])->selectRaw("DATE_FORMAT(available_date, '%Y-%m-%d') AS date")->pluck('date')
            ];

        }*/

        return response(['msg'=>'Invalid request found no name argument.'], 404);

    }


    public function post(Request $request, $name){

        $admin=\Auth::guard('admin')->user();
        $carbon=new \Carbon\Carbon;

        if($name=='member_subscriber_settings'){

            //die_log($request->all());

            $company=model('Company')::find($request->company_id);

            if(empty($company)) return response(['msg'=>'No company id specified.'], 403);

            if($request->field && $request->field=='has_demo'){                

                if($request->checked=='true') $company->has_demo=1;
                else $company->has_demo=0;
                
                $company->save();

                $operation=new \App\Models\AdminCrudOperation;
                $operation->module_type ='OwnerSetting';
                $operation->summary     ='member subscriber settings';
                $operation->action_type ='update';
                $operation->module_id   =$request->company_id; 
                $operation->user_id     = $admin->id; 
                $operation->save();

                return ['msg'=>'Subscriber book demo sign-up status updated successffully!.'];

            }elseif($request->field && $request->field=='rating'){

                $company->rating=$request->rating;                
                $company->save();

                $operation=new \App\Models\AdminCrudOperation;
                $operation->module_type ='OwnerSetting';
                $operation->summary     ='member subscriber rating';
                $operation->action_type ='update';
                $operation->module_id   =$request->company_id; 
                $operation->user_id     = $admin->id; 
                $operation->save();
                
                return ['msg'=>'Subscriber rating updated successffully!.'];

            }elseif($request->field && $request->field=="has_training"){

                if($request->checked=='true') $company->has_training=1;
                else $company->has_training=0;
                
                $company->save();

                return ['msg'=>'Subscriber training session attendance status updated successffully!.'];

            }

        }elseif ($name == 'change_preference') {
            // dd($request->all());
            $company=model('Company')::find($request->company_id);
            $company->apply_preference_status = $request->value;
            $company->update();

            $sav = model('InitialSetupStatus')::where('company_id', $request->company_id)->update(['apply_preference_setup_status' => $request->value]);

            return ['msg'=>'Updated successffully!.'];

        }elseif($name=="members_priority_options"){

            $company=model('Company')::find($request->company_id);

            if(empty($company)) return response(['msg'=>'No company id specified.'], 403);

            $company->priority=$request->priority;
            $company->save();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Members';
            $operation->summary     ='subscriber status updated';
            $operation->action_type ='update';
            $operation->module_id   =$request->company_id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Subscriber status updated successffully!.'];

        }elseif($name=="ticket_status_update"){ 

            $ticket =model('ManageTicket')::find($request->ticket_id); 
            $ticket->status = $request->status;   

            $ticket->update();

            return ['msg'=>'Ticket updated successfully!.'];

        }elseif($name=="ticket_start_update"){

            $ticket =model('ManageTicket')::find($request->id);  
            //$ticket->status = $request->status; // if request button value ='in_process'  
            $ticket->status = 'in_process';   

            $ticket->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->creator_type ='admin';
            $operation->summary     ='has started working on token #'.$ticket->ticket_number;
            $operation->action_type ='in_process'; // start or working
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();
            
            // Supervisor Notificatio
            $userAssign = model('AdminCrudOperation')::where('module_id',$ticket->id)->where('action_type','assigned')->first(); // Supervisor

            $userToNotify = model('Admin')::where('id',$userAssign->user_id)->first();  
            if(!empty($userToNotify)){
              \Notification::send($userToNotify,new \App\Notifications\TicketNotification($ticket,"Start",$admin));
            }
            // Agent Company Notification 
            $user_ticket_info = model('ManageTicket')::where('id',$ticket->id)->first();

            if($user_ticket_info->creator_agent_id !=NULL){

                $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Start",$admin));
                    }
                }

            }


            if($user_ticket_info->creator_applyuser_id !=NULL){ 
                $userToNotify= model('Applyuser')::whereIn('type', [1,2])->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Start",$admin));
                    }
                }

            } 
 


            if($user_ticket_info->creator_franchise_id !=NULL && $user_ticket_info->company_id !=NULL){ 
               $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Start",$admin));
                    }
                }

            }


            if($user_ticket_info->creator_franchise_id !=NULL){

                $userToNotify= model('Applyuser')::where('type',3)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Start",$admin));
                    }
                }

            }

            return ['msg'=>'#'.$ticket->ticket_number.' '.'token start changed successffully.'];

        }elseif($name=="ticket_finish_update"){

            $ticket =model('ManageTicket')::find($request->id);  

            //$ticket->status = $request->status; 
            $ticket->status = 'fixed';  

            $ticket->update();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->creator_type ='admin';
            $operation->summary     ='has finished working on token #'.$ticket->ticket_number;
            $operation->action_type ='fixed'; // finish
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            // Supervisor Notification 
            $userAssign = model('AdminCrudOperation')::where('module_id',$ticket->id)->where('action_type','assigned')->first(); 

            $userToNotify = model('Admin')::where('id',$userAssign->user_id)->first(); 
            if(!empty($userToNotify)){
              $notification = \Notification::send($userToNotify, new \App\Notifications\TicketNotification($ticket,"Finish",$admin));
            }
           // Agent Company Notification 
            $user_ticket_info = model('ManageTicket')::where('id',$ticket->id)->first();

            if($user_ticket_info->creator_agent_id !=NULL){

                $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

                 if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Finish",$admin));
                    }
                }

            }

            if($user_ticket_info->creator_applyuser_id !=NULL){ 
                $userToNotify= model('Applyuser')::whereIn('type', [1,2])->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Finish",$admin));
                    }
                }

            }

            if($user_ticket_info->creator_franchise_id !=NULL){

                $userToNotify= model('Applyuser')::where('type',3)->get();

                 if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Finish",$admin));
                    }
                }

            }

            if($user_ticket_info->creator_franchise_id !=NULL && $user_ticket_info->company_id !=NULL){ 
                
               $userToNotify= model('Agent')::where('primary',1)->where('company_id',$user_ticket_info->company_id)->get();

                if (count($userToNotify)>0) {
                    foreach ($userToNotify as $key => $user) {
                        \Notification::send($user, new \App\Notifications\TicketNotification($ticket,"Finish",$admin));
                    }
                }

            }

            //Try to send mail for issue creator

            try{

                $email_agent_support_issue_fixed=new \App\Mail\AgentSupportIssueFixed($ticket); 

                if($email_agent_support_issue_fixed->to_email){

                    \Mail::to(
                        $email_agent_support_issue_fixed->to_email
                    )->send($email_agent_support_issue_fixed);

                    $agent_information = model('AgentInformation')::where(['agent_id'=>$user_ticket_info->creator_agent_id])->first();

                    $office = $agent_information->office;

                    if($office){ 
                        mail_counter($office);
                    }

                }
                
                // Applyuser Creator
                $email_applyuser_support_issue_fixed=new \App\Mail\SupportToken\ApplyuserSupportIssueFixed($ticket);
                
                if($email_applyuser_support_issue_fixed->to_email){

                    \Mail::to(
                        $email_applyuser_support_issue_fixed->to_email
                    )->send($email_applyuser_support_issue_fixed); 

                }


                 // Franchise Creator
                $email_franchise_support_issue_fixed=new \App\Mail\SupportToken\FranchiseSupportIssueFixed($ticket);
                
                if($email_franchise_support_issue_fixed->to_email){

                    \Mail::to(
                        $email_franchise_support_issue_fixed->to_email
                    )->send($email_franchise_support_issue_fixed); 

                }

            }catch(\Exception $ex){

                info($ex->getMessage());
                
            }

            return ['msg'=>'#'.$ticket->ticket_number.' '.'token finish changed successffully.'];

        }elseif($name=="ticket_close_update"){

            $ticket =model('ManageTicket')::find($request->id);   
            $ticket->status = $request->status;   
            $ticket->update(); 

            $comment = new TicketComment;
            $token_number = "'#$ticket->id'";
            $msg = "This token is now closed, If you want to discuss further about this, please create another token quoting this reference number '{$token_number}'";
            $comment->comment    = $msg;
            $comment->created_by = $admin->id; 
            $comment->creator_type = 'admin';  
            $comment->ticket_id = $ticket->id; 
            $comment->save();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Ticket';
            $operation->summary     ='Ticket closed';
            $operation->action_type ='close'; // finish
            $operation->module_id   = $ticket->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();   

            return ['msg'=>'#'.'Token status changed to closed.'];

        }elseif($name=="save_demo_booking_available_timeslot"){

            //info($request->all());

            $validator=\Validator::make($request->all(), [
                'checked'=>'required',
                'selected_date'=>'required',
                'country_id'=>'required',
                'time_slot_id'=>'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $country=model('Country')::find($request->country_id);
            $timeslot_id=$request->time_slot_id;
            $timeslot=demo_booking_time_slots($timeslot_id);
            $admin_timezone=cn($admin, 'last_logged_timezone', 'UTC');

            $available_datetime=\Carbon\Carbon::parse($request->selected_date.' '.$timeslot, $admin_timezone)->setTimezone('UTC');

            if(now()->gt($available_datetime)){

                return response(['msg'=>'Sorry! previous selected date can not be allocate or edit.'], 403);

            }

            $timeslot_exists_for_other_admin=model('DemoBookingAvailableTime')::where([
                'time_slot_id'=>$timeslot_id,
                'country_id'=>$country->id,
                ['admin_id', '!=', $admin->id]
            ])->whereDate(
                'available_date', $available_datetime->toDateString()
            )->exists();

            if($timeslot_exists_for_other_admin){
                return response(['msg'=>'This time slot already registered by other admin.'], 403);
            }

            $selected_date_exists_for_other_admin=model('DemoBookingAvailableDate')::where([
                'country_id'=>$country->id,
                ['added_by', '!=', $admin->id]
            ])->whereDate(
                'available_date', $available_datetime->toDateString()
            )->exists();

            if($selected_date_exists_for_other_admin){
                return response(['msg'=>'This selected date already registered by other admin.'], 403);
            }

            $available_date=model('DemoBookingAvailableDate')::where([
                'country_id'=>$country->id,
                'added_by'=>$admin->id
            ])->whereDate(
                'available_date', $available_datetime->toDateString()
            )->first();

            if(empty($available_date)){

                $available_date=model('DemoBookingAvailableDate')::create([
                    'country_id'=>$country->id,
                    'added_by'=>$admin->id,
                    'available_date'=>$available_datetime->toDateString()
                ]);

            }

            if($request->checked=='true'){

                model('DemoBookingAvailableTime')::create([
                    'available_date_id'=>$available_date->id,
                    'admin_id'=>$admin->id,
                    'country_id'=>$country->id,
                    'time_slot_id'=>$timeslot_id,
                    'available_date'=>$available_datetime->toDateString(),
                    'available_time'=>$available_datetime->toTimeString(),
                    'available_date_time'=>$available_datetime->toDateTimeString()
                ]);

            }else{

                $selected_timeslot=model('DemoBookingAvailableTime')::where([
                    'available_date_id'=>$available_date->id,
                    'time_slot_id'=>$timeslot_id
                ])->first();

                if($selected_timeslot->status!='available'){

                    return response(['msg'=>'Demo booking available time slot can not be remove because its already been booked!.'], 403);

                }else $selected_timeslot->delete();

            }

            if($available_date->available_timeslots->isEmpty()){
                $available_date->delete();
            }

            return ['msg'=>'Demo booking available time slot saved successffully!.'];

        }elseif($name=="apply_time_slots_for_all_selected_dates"){

            //info($request->all());

            $validator=\Validator::make($request->all(), [
                'selected_dates'=>'required|array',
                'selected_time_slots'=>'required|array',
                'country_id'=>'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $admin_timezone=cn($admin, 'last_logged_timezone', 'UTC');

            $country=model('Country')::find($request->country_id);

            foreach($request->selected_dates as $date){

                if(now()->gt($carbon->parse($date))){

                    return response(['msg'=>'Sorry! previous selected date can not be allocate.'], 403);

                }

                $selected_date_exists_for_other_admin=model('DemoBookingAvailableDate')::where([
                    'country_id'=>$country->id,
                    ['added_by', '!=', $admin->id]
                ])->whereDate(
                    'available_date', $carbon->parse($date)->toDateString()
                )->exists();

                if($selected_date_exists_for_other_admin){
                    return response(['msg'=>'This selected date already registered by other admin.'], 403);
                }

                foreach($request->selected_time_slots as $timeslot_id){

                    $timeslot=demo_booking_time_slots($timeslot_id);

                    $available_datetime=$carbon->parse($date.' '.$timeslot, $admin_timezone)->setTimezone('UTC');

                    $timeslot_exists_for_other_admin=model('DemoBookingAvailableTime')::where([
                        'time_slot_id'=>$timeslot_id,
                        'country_id'=>$country->id,
                        ['admin_id', '!=', $admin->id]
                    ])->whereDate(
                        'available_date', $available_datetime->toDateString()
                    )->exists();

                    if($timeslot_exists_for_other_admin){
                        return response(['msg'=>'This time slot already registered by other admin.'], 403);
                    }

                }

            }

            foreach($request->selected_dates as $date){

                $available_date=model('DemoBookingAvailableDate')::where([
                    'country_id'=>$country->id,
                    'added_by'=>$admin->id
                ])->whereDate(
                    'available_date', $carbon->parse($date)->toDateString()
                )->first();

                if(empty($available_date)){

                    $available_date=model('DemoBookingAvailableDate')::create([
                        'country_id'=>$country->id,
                        'added_by'=>$admin->id,
                        'available_date'=>$carbon->parse($date)->toDateString()
                    ]);

                }

                foreach($request->selected_time_slots as $timeslot_id){

                    $timeslot=demo_booking_time_slots($timeslot_id);
                    $available_datetime=$carbon->parse($date.' '.$timeslot, $admin_timezone)->setTimezone('UTC');

                    $available_time_slot_exists=model(
                        'DemoBookingAvailableTime'
                    )::where([
                        'available_date_id'=>$available_date->id,
                        'admin_id'=>$admin->id,
                        'country_id'=>$country->id,
                        'time_slot_id'=>$timeslot_id
                    ])->exists();

                    if(empty($available_time_slot_exists)){

                        model('DemoBookingAvailableTime')::create([
                            'available_date_id'=>$available_date->id,
                            'admin_id'=>$admin->id,
                            'country_id'=>$country->id,
                            'time_slot_id'=>$timeslot_id,
                            'available_date'=>$available_datetime->toDateString(),
                            'available_time'=>$available_datetime->toTimeString(),
                            'available_date_time'=>$available_datetime->toDateTimeString()
                        ]);

                    }

                }

            }

            return response(['msg'=>'Selected time slots applied for current selected dates'], 201);

        }elseif($name=="apply_time_slots_for_all_assigned_countries"){

            //info($request->all());

            $validator=\Validator::make($request->all(), [
                'selected_dates'=>'required|array',
                'selected_time_slots'=>'required|array',
                'country_id'=>'required'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            //$country=model('Country')::find($request->country_id);
            $admin_timezone=cn($admin, 'last_logged_timezone', 'UTC');

            $is_included=model('DemoBookingAvailableCountry')::where([
                'admin_id'=>$admin->id,
                'is_included'=>1
            ])->exists();

            $available_countires=model('DemoBookingAvailableCountry')::where([
                'admin_id'=>$admin->id
            ])->get();

            $countries=[];

            if($available_countires->isNotEmpty()){

                $country_ids=$available_countires->pluck('country_id');

                if($is_included){

                    $countries=model('Country')::whereIn(
                        'id', $country_ids
                    )->orderBy('name')->get();

                }else{

                    $countries=model('Country')::whereNotIn(
                        'id', $country_ids
                    )->orderBy('name')->get();

                }

            }

            foreach($countries as $country){

                foreach($request->selected_dates as $date){

                    if(now()->gt($carbon->parse($date))){

                        return response(['msg'=>'Sorry! previous selected date can not be allocate.'], 403);

                    }

                    $selected_date_exists_for_other_admin=model('DemoBookingAvailableDate')::where([
                        'country_id'=>$country->id,
                        ['added_by', '!=', $admin->id]
                    ])->whereDate(
                        'available_date', $carbon->parse($date)->toDateString()
                    )->exists();

                    if($selected_date_exists_for_other_admin){
                        return response(['msg'=>'This selected date already registered by other admin.'], 403);
                    }

                    foreach($request->selected_time_slots as $timeslot_id){

                        $timeslot=demo_booking_time_slots($timeslot_id);

                        $available_datetime=$carbon->parse($date.' '.$timeslot, $admin_timezone)->setTimezone('UTC');

                        $timeslot_exists_for_other_admin=model('DemoBookingAvailableTime')::where([
                            'time_slot_id'=>$timeslot_id,
                            'country_id'=>$country->id,
                            ['admin_id', '!=', $admin->id]
                        ])->whereDate(
                            'available_date', $available_datetime->toDateString()
                        )->exists();

                        if($timeslot_exists_for_other_admin){
                            return response(['msg'=>'This time slot already registered by other admin.'], 403);
                        }

                    }

                }
                
            }

            foreach($countries as $country){

                foreach($request->selected_dates as $date){

                    $available_date=model('DemoBookingAvailableDate')::where([
                        'country_id'=>$country->id,
                        'added_by'=>$admin->id
                    ])->whereDate(
                        'available_date', $carbon->parse($date)->toDateString()
                    )->first();

                    if(empty($available_date)){

                        $available_date=model('DemoBookingAvailableDate')::create([
                            'country_id'=>$country->id,
                            'added_by'=>$admin->id,
                            'available_date'=>$carbon->parse($date)->toDateString()
                        ]);

                    }

                    foreach($request->selected_time_slots as $timeslot_id){

                        $timeslot=demo_booking_time_slots($timeslot_id);
                        $available_datetime=$carbon->parse($date.' '.$timeslot, $admin_timezone)->setTimezone('UTC');

                        $available_time_slot_exists=model(
                            'DemoBookingAvailableTime'
                        )::where([
                            'available_date_id'=>$available_date->id,
                            'admin_id'=>$admin->id,
                            'country_id'=>$country->id,
                            'time_slot_id'=>$timeslot_id
                        ])->exists();

                        if(empty($available_time_slot_exists)){

                            model('DemoBookingAvailableTime')::create([
                                'available_date_id'=>$available_date->id,
                                'admin_id'=>$admin->id,
                                'country_id'=>$country->id,
                                'time_slot_id'=>$timeslot_id,
                                'available_date'=>$available_datetime->toDateString(),
                                'available_time'=>$available_datetime->toTimeString(),
                                'available_date_time'=>$available_datetime->toDateTimeString()
                            ]);

                        }

                    }

                }

            }

            return response(['msg'=>'Selected time slots applied all assigned countries.'], 201);

        }elseif($name=="add_edit_demo_booking_appointment"){

            //info($request->all());            
            //return response(['msg'=>'Success.'], 403);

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

            $admin_tz=cn($admin, 'last_logged_timezone', 'UTC');

            $start_datetime=$carbon->parse(
                $request->date.''.$request->start_time,
                $admin_tz 
            )->setTimezone('UTC');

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

            if($request->id){

                $appointment=model('Appointment')::find($request->id);

                $msg=['msg'=>'Demo booking appointment updated successfully!.'];

            }else{

                $appointment=new \App\Models\Appointment;

                $msg=['msg'=>'Demo booking appointment created successfully!.'];

            }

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
                'start_time'=>$request->start_time,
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
            $demo_booking->status='confirmed';
            $demo_booking->save();

            $time_slot=$demo_booking->time_slot;

            if($time_slot){
                $time_slot->status='confirmed';
                $time_slot->update();
            }

            if(empty($request->id)){

                $demo_booking->appointment_id=$appointment->id;
                //$demo_booking->status='confirmed';
                $demo_booking->save();              

                model('CrudOperation')::create([
                    'module_type'=>'Appointment',
                    'summary'=>'Demo Booking',
                    'action_type'=>'created',
                    'module_id'=>$appointment->id,
                    'login_record'=>session()->get('login_record')
                ]);

                try{

                    $mail=new \App\Mail\DemoBooking\DemoBookingConfirmationEmail($demo_booking);
                    \Mail::to($mail->to_email)->cc(
                        config(
                            'mail.from.appointment_address',
                            'appointment@samsglobal.co.uk'
                        )
                    )->queue($mail);

                    
                    
                }catch(\Exception $ex){

                    info($ex->getMessage());

                }

            }

            return $msg;

        }elseif($name=="check_all_member_for_batch_email"){

            if($request->check_all_member=='true'){

                //$members=model('Company')::



            }else session()->forget('member_ids');

            return res_msg('Selected all subscriber');

        }elseif($name=="agency_priority_options"){

            $sales_agent=model('SalesNewAgent')::find($request->id);

            // if(empty($sales_agent)) return response(['msg'=>'No company id specified.'], 403);

            $sales_agent->agent_priority=$request->priority;
            $sales_agent->save();

            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Status updated '.$request->priority;
            $operation->action_type ='updated';
            $operation->module_id   = $sales_agent->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            return ['msg'=>'Agency status updated successffully!.'];

        }elseif($name =="only_primary_info_edit"){

            $validator=\Validator::make($request->all(), [
                'main_contact_person' => 'required'
                
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $sales_agent = model('SalesNewAgent')::find($request->id);
            
            $sales_agent->main_contact_person = $request->main_contact_person;
            $sales_agent->designation = $request->designation;
            $sales_agent->phone_country_id = $request->phone_country_id;
            $sales_agent->phone = $request->phone;
            $sales_agent->email = $request->email;
            
            $sales_agent->updated_by = $admin->id;
            $sales_agent->update();

            
            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Sales Suits';
            $operation->summary     ='Only Personal Information';
            $operation->action_type ='updated';
            $operation->module_id   = $sales_agent->id; 
            $operation->user_id     = $admin->id; 
            $operation->save();

            
            return res_msg('Successfully Updated!');

        }elseif($name=='apply_preference_status'){

            //die_log($request->all());

            $company=model('Company')::find($request->company_id);

            if(empty($company)) return response(['msg'=>'No company id specified.'], 403);

            if($request->field && $request->field=='apply_preference'){                

                if($request->checked=='true') $company->has_sams_apply=1;
                else $company->has_sams_apply=0;
                
                $company->save();

                $operation=new \App\Models\AdminCrudOperation;
                $operation->module_type ='Commission';
                $operation->summary     ='apply preference status';
                $operation->action_type ='update';
                $operation->module_id   =$request->company_id; 
                $operation->user_id     = $admin->id; 
                $operation->save();

                return ['msg'=>'Apply Preference status updated successffully!.'];

            }//End of all else if

        }elseif($name=='payment_method'){
            //return 'ok';
            
            try{
      
                // $invoice = model('SamsInvoice')::with('package')->find($request->id);
    
                // $com_package_last_entry = model('CompanyPackage')::where('company_id', $invoice->company_id)->whereNull('deleted_at')->orderBy('id', 'DESC')->first();
                // $company = model('Company')::where('id', $invoice->company_id)->whereNull('deleted_at')->first();
                // if($company && $company->expired_date >= now()){
    
                //     $new_start_date = \Carbon\Carbon::parse($company->expired_date)->addDays(1)->format('Y-m-d');

                // }else{
                //     $new_start_date = now();
                // }
                

                // $new_end_date = $new_start_date ? \Carbon\Carbon::parse($new_start_date)->addMonths($invoice->pricing_period)->format('Y-m-d') : \Carbon\Carbon::now()->addMonth($invoice->pricing_period);
    
                // $invoice->payment_date =now();
                // $invoice->payment_method = $request->payment_method;
                // $invoice->payment_status ='Paid';
                // $invoice->transaction_id = NULL;
                // $invoice->start_date = $new_start_date;  // old expire date + 1 day
                // $invoice->end_date = $new_end_date; // new start date + pricing period
                // $invoice->update(); 
                
                // $last_cp =model('SamsInvoiceDetail')::where('invoice_id',$invoice->id)->first();
                // $total_user =model('SamsInvoiceDetail')::where('invoice_id',$invoice->id)->sum('num_of_user');
                
                // $package_id = $invoice->package_id; 
    
                // if($invoice->invoice_type == 'Addon'){
                    
                //     $current_month = (int)date('m');
                //     $current_date = date("Y-m-d");
                //     $end_months = ($current_month+$invoice->pricing_period)-1;
    
                //     $com_package_info = model('CompanyPackage')::where('company_id', $invoice->company_id)
                //     ->where('expired_date', '>=', $current_date)
                //     ->where('billing_month', '>=', $current_month)
                //     ->where('billing_month', '<=', $end_months)
                //     ->pluck('id')->toArray();
    
                //     foreach($com_package_info as $key=>$val){
                //         $package_upd = model('CompanyPackage')::find($val);
                //         $package_upd->num_of_user = $package_upd->num_of_user + $total_user;
                //         $package_upd->num_of_email = $total_user != 0 ? $package_upd->num_of_email + ($total_user*1000) : $package_upd->num_of_email + $last_cp->num_of_email;
                //         $package_upd->num_of_storage = $total_user != 0 ? $package_upd->num_of_storage + ($total_user * 2) : $package_upd->num_of_storage;
                //         $package_upd->package_id= $package_id;
                //         $package_upd->update();
                //     }
                // }else{
                //     $single_price = $invoice->net_total / $invoice->pricing_period;
      
                //     $com =model('Company')::find($invoice->company_id);
                    
                //     $com->expired_date = $new_end_date;
                //     $auto_invoice_date = new \Carbon\Carbon($com->expired_date);
                //     $com->is_trial=0;
                //     $com->auto_invoice_date= $auto_invoice_date->subDays(15)->format('Y-m-d');
                //     $com->is_invoice=0;
                    
                //     $com->membership=$invoice->package_id;
                //     $com->package_id=$invoice->package_id;
                //     $com->update();
      
                //     $expired_date = \Carbon\Carbon::now()->addMonth($invoice->pricing_period)->toDateString();
                  
                  
                //     if($company->expired_date >= now()){
                        
                //         for($i=0; $i< $invoice->pricing_period+1; $i++){
                          
                //             $month = intval(\Carbon\Carbon::parse($new_start_date)->format('m'));
                //             $year = intval(\Carbon\Carbon::parse($new_start_date)->format('Y'));
                            
                //             $billing_month = $month + $i> 12?  ($month + $i) - 12 : $month + $i;
                //             $billing_year =$month + $i>12 ? $year +1: $year;

                //             $start_date = \Carbon\Carbon::parse($new_start_date)->addMonth($i)->toDateTimeString();
                        
                //             model('CompanyPackage')::create([
                //                 'company_id'=>$invoice->company_id,
                //                 'name'=>$invoice->package->name,
                //                 'price'=>$single_price,
                //                 'expired_date'=>$new_end_date, // old_expiryDate + pricing period 
                //                 'num_of_office'=>$last_cp->num_of_office,
                //                 'num_of_user'=>$total_user,
                //                 'num_of_leads'=>$last_cp->num_of_leads,
                //                 'billing_month'=> $billing_month,
                //                 'billing_year'=> $billing_year,
                //                 'billing_start_datetime'=>$start_date,
                //                 'billing_end_datetime'=>\Carbon\Carbon::parse($start_date)->addMonth(1)->toDateTimeString(),
                //                 'num_of_email'=>$total_user * 1000,
                //                 'num_of_storage'=>$total_user * 2,
                //                 'package_id'=>$package_id,
                //                 'status'=>1,
                //                 'added_by'=>0
                //             ]);
      
                //         }
                        
                //     }else{
                        
                //         $now = \Carbon\Carbon::now()->toDateString();
                //         for($i=0; $i< $invoice->pricing_period+1; $i++){
      
                //           $tmp_month = now()->month + $i;
                //           $billing_month =now()->month + $i> 12? $tmp_month - 12 : now()->month + $i;
                //           $billing_year =now()->month + $i>12?now()->year +1: now()->year;
      
                //           model('CompanyPackage')::create([
                //             'company_id'=>$invoice->company_id,
                //             'name'=>$invoice->package->name,
                //             'price'=>$single_price,
                //             'expired_date'=>$expired_date, // old_expiryDate + pricing period 
                //             'num_of_office'=>$last_cp->num_of_office,
                //             'num_of_user'=>$total_user,
                //             'num_of_leads'=>$last_cp->num_of_leads,
                //             'billing_month'=> $billing_month,
                //             'billing_year'=> $billing_year,
                //             'billing_start_datetime'=>$now,
                //             'billing_end_datetime'=>\Carbon\Carbon::parse($now)->addMonth(1)->toDateTimeString(),
                //             'num_of_email'=>$total_user * 1000,
                //             'num_of_storage'=>$total_user * 2,
                //             'package_id'=>$package_id,
                //             'status'=>1,
                //             'added_by'=>0
                //           ]);
      
                //           $now = \Carbon\Carbon::parse($now)->addMonth(1)->toDateTimeString();
      
                //         }
                          
                //     }
                // }
                      
                // $operation=new \App\Models\AdminCrudOperation;
                // $operation->module_type ='Invoice';
                // $operation->summary     ='Payment method status change';
                // $operation->action_type ='update';
                // $operation->module_id   = $invoice->id; 
                // $operation->user_id     = NULL;
                // $operation->save();

                $this->invoicePaymentService->process_payment($request);

                return ['msg'=>'Payment Method updated successffully!.'];
      
            }catch(\Exception $e){
                info($e->getMessage());
                return response(['msg'=>'Something went wrong!'],403);
            }


        }elseif($name=="edit_billing_invoice"){
        
            if($request->subscrip_type == 'subscription'){
                $validator = \Validator::make($request->all(), [
                    'invoice_id'=>'required|exists:sams_invoices,id',
                    'invoice_detail_id'=>'required',
                    'company'=>'required|exists:companies,id',
                    'package_id'=>'required|exists:packages,id',
                    'add_user'=>'nullable|digits_between:1,10',
                    'pricing_period'=>'required|digits_between:1,10'
                ]);
                
                if($validator->fails()) {
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }
                
                $company=model('Company')::find($request->company);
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


                    $invoice = model('SamsInvoice')::find($request->invoice_id);
                    
                    $invoice->company_id = $company->id;
                    $invoice->package_id = $package->id;
                    $invoice->pricing_period = $request->pricing_period;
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
                    $invoice->update();
                    $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$agent->company_id.''.$invoice->id;
                    
                    // if(!empty($company->company_package_current)) {
                    //    $invoice->is_adjustment = 1;
                    // }

                    $invoice->update();

                    $invoice_details = model('SamsInvoiceDetail')::find($request->invoice_detail_id);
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
                    $invoice_details->update();

                    if ($add_user && empty($request->additional_user)) {
                        $per_user_email = $package->num_of_email/$package->num_of_user;
                        $ide = model('SamsInvoiceDetail')::find($request->invoice_detail_id);
                        $ide->invoice_id = $invoice->id;
                        $ide->company_id = $company->id;
                        $ide->type = 'Extra';
                        $ide->unit_price = $package->per_user_price;
                        $ide->unit = $add_user;
                        $ide->amount = $package->per_user_price * $add_user * $request->pricing_period;
                        $ide->num_of_user = $add_user;
                        $ide->num_of_email = $add_user * $per_user_email;
                        $ide->created_by = $admin->id;
                        $ide->update();
                    }

                    if (!empty($request->additional_user)) {
                        $ide = model('SamsInvoiceDetail')::where(['invoice_id'=>$request->invoice_id, 'type'=>'Extra'])->update([
                            'invoice_id' => $invoice->id,
                            'company_id' => $company->id,
                            'type' => 'Extra',
                            'unit_price' => 50,
                            'unit' => $request->additional_user,
                            'amount' => $additonal_amount,
                            'num_of_user' => $request->additional_user,
                            'num_of_email' => 0,
                            'created_by' => $admin->id
                        ]);
                    }

                    
                    $company->is_invoice = 1;
                    $company->update();
                    
                    return response(['msg'=>'Invoice created successfully.']);
                }else{
                    return response(['msg'=>'Sorry package not found!.'], 403);
                }
            }else{
                $validator = \Validator::make($request->all(), [
                    'invoice_id'=>'required|exists:sams_invoices,id',
                    'invoice_detail_id'=>'required',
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

                $invoice = model('SamsInvoice')::find($request->invoice_id);
                $invoice->company_id = $request->company;
                $invoice->pricing_period = $request->months;
                $invoice->invoice_type = 'Addon';
                $invoice->net_total = $request->total_val;
                $invoice->discount = 0;
                $invoice->grand_total = $request->total_val;
                $invoice->invoice_date = now();
                $invoice->payment_status = 'Due';
                $invoice->created_by = 0;
                $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$agent->company_id.''.$invoice->id;
                $invoice->update();

                $invoice_details = model('SamsInvoiceDetail')::find($request->invoice_detail_id);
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
                $invoice_details->created_by = $agent->id;
                $invoice_details->update();

                // $company_info->is_invoice = 1;
                // $company_info->update();

                return response(['msg'=>'Invoice created successfully.']);
            }

        }elseif($name=="update_company_client_status"){
            model("Company")::where("id", $request->id)->update([
                'client_status'=>$request->status
            ]);
            
            return res_msg('Status updated successfully');

        }elseif($name == "expired_company_status_change"){
            
            model("Company")::where("id", $request->id)->update([
                'is_expired'=>$request->is_expired == 1 ? 0 : 1
            ]);
            
            return res_msg('Status updated successfully');
        }


        return response(['msg'=>'Invalid request. Found no name argument.'], 404);

    }

}
