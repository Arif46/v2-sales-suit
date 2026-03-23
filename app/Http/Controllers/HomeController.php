<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Company;
use App\Models\Office;
use App\Models\Agent;
use App\Models\AgentInformation;
use App\Models\AgentRole;
use App\Models\Permission;
use App\Models\MarketCountry;
use App\Models\DefaultPermission;
use Illuminate\Support\Facades\Crypt;

use App\Mail\AgentEmail;
use Illuminate\Support\Facades\Mail;
use Storage;
use File;
use Validator;
use Input;
use Auth;

use Hashids\Hashids;

use function Laravel\Prompts\info;

class HomeController extends Controller
{
    public function sign_up()
    {

    	$data=[
            'countries'=>model('Country')::select('id', 'name', 'calling_code')->where('status',1)->orderBy('name')->get(),
            'company_sizes'=>[
                '1-10', '11-20', '21-40', '40+'
            ]
        ];
        return view('sign_up',$data);
    }

    public function sign_up_store(Request $request)
    {


    	
    	$this->validate($request, [
            'agency_name'=>'required',
            //'agency_address'=>'required|string',
            'agency_city'=>'required',
            'agency_country'=>'required',
            //'agency_buisness_email'=>'required',
            //'agency_country_code'=>'required',
            //'agency_phone'=>'required',
            'company_size'=>'required',

            'first_name'=>'required',
            'last_name'=>'required',
            'designation'=>'required',
            'email'=>'required|email|unique:agents,email',
            //'contact_code'=>'required',
            'contact'=>'required',
            'market_country'=>'required',
            'contact_country_id'=>'required'
        ]);

        $company = Company::create([
        	'name' => $request->agency_name,
        	'address' => $request->agency_address,
            'country_id'=> $request->agency_country,
            'business_email'=>$request->agency_buisness_email,
            'company_size' => $request->company_size,
            'city'=> $request->agency_city,
            'zipcode' => $request->agency_postcode,
            'business_contact_country_id'=> $request->agency_country_code,
             'business_contact'=> $request->agency_phone,
             'website' => $request->agency_website,
             'expired_date' => now()->addMonths(3),
        	'create_by' => 0
        ]);
        $account_number = now()->format('y').''.now()->format('m').''.$company->id;
        $company->account_number = $account_number;
        $company->is_trial = 1;
        $company->membership = 1;
        $company->is_invoice = 0;
        $auto_invoice_date = new \Carbon\Carbon($company->expired_date);
        $company->auto_invoice_date= $auto_invoice_date->subDays(7)->format('Y-m-d');
        $company->update();

        /*$office = Office::create([
            'officetype'=>'Head Office',
            'name'=>$request->agency_name,
            'country_id'=>$request->agency_country,
            'company_id'=>$company->id,
            'email'=>$request->agency_buisness_email,
            'address'=>$request->agency_address,
            'contact_person'=>0,
            'timezone'=>'+0.0',
            'working_hour'=>json_encode([
                'start'=>"09:00AM",
                'end'=>"05:00PM"
            ]),
            'holiday'=>json_encode([]),
            'contact_details'=>json_encode([
                "mob_code"=>$request->agency_country_code,
                "mobile"=>$request->agency_phone,
                "phone_code"=>NULL,
                "phone"=>NULL,
                "whatsapp"=>NULL,
                "viber"=>NULL,
                "website"=>$request->agency_website,
                "facebook"=>NULL,
                "twitter"=>NULL,
                "linkedin"=>NULL,
                "youtube"=>NULL,
                "instagram"=>NULL,
                "skype"=>NULL
            ]),
            'status'=>1,
            'added_by'=>0
        ]);*/

        $agent=Agent::create([
            'name'=>$request->first_name.' '.$request->last_name,
            'email'=>$request->email,
            'password'=>bcrypt('smed#(7@'),
            'verified'=>0,
            'token'=>\Illuminate\Support\Str::random(50),
            'status'=>1,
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
        $agent_information= AgentInformation::create([
            'agent_id'=>$agent->id,
            /*'office_id'=>$office->id,*/
            'given_name'=>$request->first_name,
            'family_name'=>$request->last_name,
            'dob'=>NULL,
            'gender'=>NULL,
            'contact_country_id'=>$request->contact_country_id,
            'contact'=>$request->contact,
            'designation'=>$request->designation,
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



        $agent_role= AgentRole::create([
            'role_id'=>1,
            'company_id'=>$company->id,
            'agent_id'=>$agent->id,
            /*'office_id'=>$office->id*/
        ]);


        /*
        Mail::send('email.agent', ['agent' => $agent], function ($m) use ($agent){

            $m->to(
                $agent->email, $agent->name
            )->subject(
                'Account Verification'
            )->cc("info@samsglobal.co.uk");

        });
        */

        \Mail::to(
            $agent->email
        )->bcc(
            "info@samsglobal.co.uk"
        )->send(new \App\Mail\MemberSignupConfirmation($agent)); 

        $input = $request->all();

        foreach ($input['market_country'] as $key => $value) {
        	$mk = new MarketCountry;
        	$mk->company_id = $company->id;
        	$mk->country_id = $input['market_country'][$key];
        	$mk->status = 1;
        	$mk->status_by = $agent->id;
        	$mk->added_by = $agent->id;
        	$mk->save();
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

        $str = "company-".$company->id;
        $folderPath =   public_path('uploads/'.$str);
        if (!File::exists($folderPath)){
            File::makeDirectory($folderPath, 0777, true, true);
        }
        // $packges = model('Package')::find($company->membership);
        // if (!empty($packges)) {
        //     $now = now();
        //     for ($i=0; $i < 3; $i++) {
        //         $cp = new \App\Models\CompanyPackage;
        //         $cp->name = $package->name;
        //         $cp->package_id = $package->id;
        //         $cp->price = $package->price;
        //         $cp->billing_month = $now->format('m');
        //         $cp->billing_year = $now->format('Y');
        //         $cp->num_of_office = $package->num_of_office;
        //         $cp->num_of_user = $package->num_of_user;
        //         $cp->num_of_leads = $package->num_of_leads;
        //         $cp->num_of_email = $package->num_of_email;
        //         $cp->num_of_storage = $package->num_of_storage;
        //         $cp->company_id = $company->id;
        //         $cp->added_by = $agent->id;
        //         $cp->save();
        //         $now = $now->addMonths(1);
        //     }
        // }
		return redirect('/welcome')->with('signup-msg','Welcome to SAMS Global. Your account create success. Please Check email to verify your account.')->with('email',$agent->email);

    }
    public function verify_token($token){
    	$agent = Agent::where('token',$token)->first();
    	if ($agent) {

    		if($agent->verified){

    			return redirect('/')->with('warning', "Your e-mail is already verified.");

    		}

    		$id = Crypt::encrypt($agent->id);

			$status = "Your e-mail is verified.";
            return redirect()->action('HomeController@set_password', ['id' =>$id])->with('verified',$agent->verified);

    		
    	}else{
    		return redirect('/')->with('warning', "Sorry your email cannot be identified.");
    	}

    	return redirect('/');

    }
    public function set_password($id){
    	return view('set_password',compact('id'));
    }
    public function password_validation_check(Request $request){


        $data = Input::all();
        $arr =[];
        $arr['has_validation_error']=FALSE;

        $v_min = Validator::make($data, ['password' => 'min:8']);
        if ($v_min->fails()) {
            $arr['character']= 0;
        }else{
            $arr['character']= 1;
        }
        $vl = Validator::make($data, ['password' => 'regex:/[a-z]/']);
        if ($vl->fails()) {
            $arr['lowercase']= 0;
        }else{
            $arr['lowercase']= 1;
        }
        $vu = Validator::make($data, ['password' => 'regex:/[A-Z]/']);
        if ($vu->fails()) {
            $arr['uppercase']= 0;
        }else{
            $arr['uppercase']= 1;
        }
        $vn = Validator::make($data, ['password' => 'regex:/[0-9]/']);
        if ($vn->fails()) {
            $arr['number']= 0;
        }else{
            $arr['number']= 1;
        }
        $vs = Validator::make($data, ['password' => 'regex:/[@$!%*#?&]/']);
        if ($vs->fails()) {
            $arr['symbol']= 0;
        }else{
            $arr['symbol']= 1;
        }

        if($request->password==$request->password_confirmation){
            $arr['password_confirmation']=1;
        }else{
            $arr['password_confirmation']=0;
        }

        foreach ($arr as $key=>$value){

            if($value===0){
                $arr['has_validation_error']=TRUE;
                break;
            }

        }

        return $arr;
    }
    public function value_check($attribute, $value)
    {
        return preg_match($attribute, $value);
    }

    public function set_password_store(Request $request){
    	$id = Crypt::decrypt($request->agent);
    	$agent = Agent::find($id);
    	if ($agent) {
	        $rules = [
		        'password' => [
		            'required',
		            'confirmed',
		            'min:8',
		            'regex:/[a-z]/',      
		            'regex:/[A-Z]/',      
		            'regex:/[0-9]/',      
		            'regex:/[@$!%*#?&]/',
		        ],
		    ];
		    $customMessages = [
		        'required' => 'The :attribute field is required.',
		        'min' => 'The :attribute must be at least 8 characters in length',
		        'regex' => 'The :attribute must contain at lowercase, uppercase, digit and special character.',
		    ];

    		if($agent->verified){

    			return redirect('/')->with('warning', "Your e-mail is already verified.");

    		}

		    $this->validate($request, $rules,$customMessages);
        	$agent->password = bcrypt($request->password);
    		$agent->verified=1;
        	$agent->update();


            Mail::send('email.agent_pass_update', ['agent' => $agent], function ($m) use ($agent) {
                $m->to($agent->email, $agent->name)->subject('Password Update Status');
            });


        	return redirect('/agent')->with('success','You can now login');

    	}else{
    		return redirect()->back();
    	}

        
    }

    public function contact_us(){

        $first_number=rand(1, 9);
        $second_number=rand(1, 9);

        session([
            'contact_us_first_num'=>$first_number,
            'contact_us_second_num'=>$second_number,
        ]);

        $data=[
            'countries'=>model('Country')::select(
                'name'
            )->orderBy(
                'name'
            )->pluck('name')
        ];

        return view('frontend.contact_us', $data);
    }

    public function post_contact_us(Request $request){

        $validator=\Validator::make($request->all(), [
            'first_name'=>'required',
            'last_name'=>'required',
            'email_address'=>'required',
            'phone'=>'required',
            'country'=>'required',
            'purpose'=>'required',
            'message'=>'required',
            'security_addition'=>'required'
        ]);

        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);

        }

        $first_number=session()->get('contact_us_first_num');
        $second_number=session()->get('contact_us_second_num');
        $result=$first_number+$second_number;

        if($result!=$request->security_addition){

            return response(['msg'=>'Invalid security check addition result.'], 403);

        }

        //\Log::info($request->except('_token'));

        $info=(Object) $request->except('_token');

        $mail=new \App\Mail\ContactUs($info);

        \Mail::to("contact@samsglobal.co.uk")->send($mail);

        return ['msg'=>'We received your contact us message, we will response as soon as possible.'];

    }

    public function welcome(){
        return view('welcome');
    }

    public function pricing(){
        return view('frontend.pricing');
    }

    public function agent_crm(){
        return view('frontend.agent_crm');
    }

    public function about_us(){
        return view('frontend.about_us');
    }

    public function book_a_demo(){

        $countries=model('Country')::select(
            'id', 'name', 'iso_3166_2', 'calling_code'
        )->orderBy(
            'name'
        )->get();



        $data=[
            'countires'=>$countries
        ];

        return view('frontend.book_a_demo.index', $data);

    }

    public function demo_booking_success($slug){

        $hashids=new \Hashids\Hashids('demo_booking_success_msg', 47);
        $numbers=$hashids->decode($slug);

        if(empty($numbers[0])) abort(404);

        $demo_booking=model('DemoBooking')::find($numbers[0]);

        if(empty($demo_booking)) abort(404);

        //$country_timezone=countries_timezone($demo_booking->country->iso_3166_2);

        $data=[
            'demo_booking'=>$demo_booking,
            'booking_datetime_as_tz'=>\Carbon\Carbon::parse($demo_booking->booking_date_time_local),
            'carbon'=>new \Carbon\Carbon
        ];

        return view('frontend.book_a_demo.demo_booking_success', $data);

    }

    public function demo_booking_status($email_token, $status){

        $demo_booking=model('DemoBooking')::where([
            'email_token'=>$email_token,
            'status'=>'pending'
        ])->first();

        if(empty($demo_booking)) abort(404);

        $data=[
            'demo_booking'=>$demo_booking,
            'booking_datetime_as_tz'=>\Carbon\Carbon::parse($demo_booking->booking_date_time_local),
            'carbon'=>new \Carbon\Carbon,
            'status'=>$status
        ];

        return view('frontend.book_a_demo.demo_booking_status', $data);

    }

    public function demo_booking_status_update(Request $req, $email_token, $status){

        $demo_booking=model('DemoBooking')::where([
            'email_token'=>$email_token,
            'status'=>'pending'
        ])->first();

        if(empty($demo_booking)){

            return response(['msg'=>'Found no demo booking information against this request.'], 403);

        }

        if($status=='confirm'){

            $demo_booking->meeting_media_url=$req->meeting_media_url;
            $demo_booking->status='confirmed';
            $demo_booking->update();

            $time_slot=$demo_booking->time_slot;
            $time_slot->status='confirmed';
            $time_slot->update();

            $msg=['msg'=>'Demo booking status updated to confirmed!.'];

        }elseif($status=='cancel'){

            $demo_booking->status='declined';
            $demo_booking->update();

            $time_slot=$demo_booking->time_slot;
            $time_slot->status='available';
            $time_slot->demo_booking_id=NULL;
            $time_slot->update();

            $msg=['msg'=>'This demo booking request is canceled now!.'];

        }

        try{

            $mail=new \App\Mail\DemoBooking\DemoBookingConfirmationEmail($demo_booking);
            \Mail::to($mail->to_email)->queue($mail);
            
        }catch(\Exception $ex){

            info($ex->getMessage());

        }

        return $msg;

    }

    public function admin_client_appointment(Request $req, $email_token, $status){

        $hashids = new Hashids('appointment_client_email_token', 47);
        $ids=$hashids->decode($email_token);


        if(empty($ids[0])) abort(404);

        $client=model('AppointmentClient')::find($ids[0]);

        if(empty($client)) abort(404);

        if($client->client_status!='Pending') abort(404);

        if($status=='confirm'){

            $client->client_status='Confirmed';
            $client->update();

            model('AppointmentActivityLog')::create([
              'appointment_id'=>$client->appointment_id,
              'type'=>'status_changed',
              'description'=>"Appointment confirmed by {$client->name}."
            ]);

        }elseif($status=='cancel'){
            
            $client->client_status='Canceled';
            $client->update();

            model('AppointmentActivityLog')::create([
              'appointment_id'=>$client->appointment_id,
              'type'=>'status_changed',
              'description'=>"Appointment canceled by {$client->name}."
            ]);

        }

        $data=[
            'status'=>$status,
            'client'=>$client,
            'appointment'=>$client->appointment,
            'admin'=>$client->appointment->assigned
        ];

        return view('frontend.admin_client_appointment', $data);

    }

    public function student_signup($hash){

        //abort(404);

        $hashids=new Hashids('student_signup', 25);

        $hash_office_ids=$hashids->decode($hash);

        if(empty($hash_office_ids[0])) abort(404);

        $office=model('Office')::with(
            'company'
        )->find($hash_office_ids[0]);
        //dd($office->id);

        if(empty($office)) abort(404);

        if(isset($hash_office_ids[1])){
            $agent=model('Agent')::find($hash_office_ids[1]);
        }

        $company = $office->related_company;
        $head_offc = $company->offices()->where('officetype', 'Head Office')->first();
        $branch_offc = $company->offices()->where('officetype', 'Branch Office')->get();

        $contact_details = json_decode($office->contact_details);
        //dd($contact_details);

        $data=[
            'company'=>$company,
            'office'=>$office,
            'agent'=>$agent,
            'countries'=>model('Country')::orderBy('name')->get(),
            'course_levels'=>model('CourseLevel')::where(
                'status', 1
            )->orderBy(
                'serial_count', 'asc'
            )->get(),
            'funding_statuses'=>[
                1=>'Sponsored',
                2=>'Self-Funded',
                3=>'Other funding'
            ],
            'months'=>months(),
            'years'=>range(date('Y'), date('Y')+5),

            'head_offc'=>$head_offc,
            'branch_offc'=>$branch_offc,
            'contact_details'=>$contact_details
        ];

        return view('student_signup', $data);

    }

    public function post_student_signup(Request $request, $hash){

        $validator=\Validator::make($request->all(), [
            'office_id'=>'required',
            'given_name'=>'required',
            'family_name'=>'required',
            'email'=>'required',
            'nationality'=>'required',
            'mobile_code'=>'required',
            'mobile'=>'required',
            'birthday'=>'required',
            'gender'=>'required',
            'level'=>'required',
            'funding_status'=>'required',
            'intake_month'=>'required',
            'intake_year'=>'required',
            'study_destinations'=>'required|array',
            //'password'=>'required|min:6|confirmed',
            //'password_confirmation'=>'required|min:6'
        ]);

        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);

        }

        //Email checking code

        $email_exists=model('LeadContact')::where(
            'email', $request->email
        )->whereNull(
            'deleted_at'
        )->exists();

        if($email_exists){

            return response(['msg'=>'Submitted email address already registered, Please! enter different email address.'], 403);
            
        }

        $email_exists_in_students=model('Student')::where(
            'email', $request->email
        )->whereNull(
            'deleted_at'
        )->exists();

        if($email_exists_in_students){

            return response(['msg'=>'Submitted email address already registered, Please! enter different email address.'], 403);
            
        }

        //End of email checking code

        $office=model('Office')::find($request->office_id);

        $step_completed=[];

        $lead_status=model('LeadStatus')::where(
            'status', 1
        )->orderBy(
            'serial_count'
        )->first();

        $birthday=now()->parse($request->birthday)->toDateString();

        $lead=model('Lead')::create([
            'given_name'=>$request->given_name,
            'family_name'=>$request->family_name,
            'lead_type'=>'study',
            'dob'=>$birthday,
            'birthday'=>$birthday,
            'gender'=>$request->gender,
            'query_date'=>now(),
            'marital_status'=>'Single',
            'nationalities_id'=>$request->nationality,
            'preferred_intake'=>$request->intake_year.'-'.$request->intake_month.'-01',
            'funding_status'=>$request->funding_status,
            'notes'=>$request->notes,
            'step_completed'=>'[]',
            'status'=>1,
            'potential_status'=>2,
            'company_id'=>$office->company_id,
            'office_id'=>$office->id,
            'supervisor_id'=>$request->agent_id,
            'added_by'=>0,
            'query_number'=>new_query_number($office->id)
        ]);

        $lead_contact=model('LeadContact')::create([
            'lead_id'=>$lead->id,
            'email'=>$request->email,
            'mobile'=>$request->mobile,
            'mobile_country_id'=>$request->mobile_code,
            'social_contacts'=>'[]',
            'contact_tym'=>'[]',
            'contact_preference'=>'[]'
        ]);

        foreach($request->study_destinations as $value){

            $lead_admission=model('LeadAdmission')::create([
                'lead_id'=>$lead->id,
                'level_id'=>$request->level,
                'course_id'=>NULL,
                'start_date'=>$lead->preferred_intake,
                'country_id'=>$value,
                'primary_status'=>1,
                'university_id'=>NULL
            ]);

        }

        $lead_payment_info=model('LeadPaymentInformation')::create([
            'lead_id'=>$lead->id,
            'payment_status'=>1
        ]);

        $lead_visa_details=model('LeadVisaInformation')::create([
            'lead_id'=>$lead->id,
            'need_visa'=>0,
            'visa_type'=>0,
            'country'=>0
        ]);

        $lead_source=model('LeadSource')::create([
            'lead_id'=>$lead->id,
            'source_id'=>0,
            'channel'=>19
        ]);

        /* Code to create default crm channel */

        $crm=model('Crm')::create([
            'lead_id'=>$lead->id,
            'lead_convert_status'=>0,
            'channel_id'=>0,
            'crm_purpose_id'=>1,
            'type'=>'Incoming',
            'remarks'=>'New Query Received',
            'status'=>1
        ]);

        $lead->last_crm_id=$crm->id;
        $lead->update();

        $lead_others_info=model('LeadOtherInformation')::create([
            'lead_id'=>$lead->id,
            'interest'=>1,
            'budget'=>0,
            'occupation'=>'',
            'events'=>0,
            'uni_visits'=>0,
            'connections'=>0
        ]);

        $lead->fill([
            'contact_info'=>$lead_contact->id,
            'admission_preference'=>$lead_admission->id,
            'payment_info'=>$lead_payment_info->id,
            'visa_details'=>$lead_visa_details->id,
            'source'=>$lead_source->id,
            'others'=>$lead_others_info->id
        ]);

        $lead->update();

        $lead_summary=model('LeadSummary')::create([
            'lead_id'=>$lead->id,
            'company_id'=>$lead->company_id,
            'office_id'=>$lead->office_id,
            'agent_id'=>0,
            'date'=>now(),
            'created'=>1
        ]);

        model('CrudOperation')::create([
            'module_type'=>'Lead',
            'summary'=>'a new query',
            'action_type'=>'created',
            'module_id'=>$lead->id
        ]);


        model('Student')::create([
            'name'=>$lead->given_name.' '.$lead->family_name,
            'email'=>$request->email,
            'password'=>bcrypt('sams_global'),
            'status'=>0,
            'lead_id'=>$lead->id
        ]);

        if(check_notification_settings($office->company_id, 1)){

            $mail=new \App\Mail\LeadRegistration(
                $lead, ['send_password_reset_link'=>TRUE]
            );
            
            \Mail::to(
                $request->email
            )->send($mail);

            mail_counter($office);

        }

        model('Crm')::create([
            'lead_id'=>$lead->id,
            'channel_id'=>1, //for Email
            'crm_purpose_id'=>14,
            'type'=>'Outgoing',
            'remarks'=>email_subject('welcome_email'),
            'created_by'=>0,
            'office_id'=>$lead->office_id,
            'status'=>1,
            'lead_convert_status'=>empty($lead->file_number)?0:1
        ]);

        session(['signup_lead_id' => $lead->id]);

        return ['msg'=>'Sign-Up information submitted successfully!, thanks to you for your co-operation.'];

    }

    public function agent_signup($hash){

        $hashids=new Hashids('agent_signup', 25);

        $hash_agent_ids=$hashids->decode($hash);

        if(empty($hash_agent_ids[0])) abort(404);

        $agent=model('Agent')::with(
            'agent_info'
        )->find($hash_agent_ids[0]);

        if(empty($agent)) abort(404);

        

        $office=model('Office')::with(
            'company'
        )->find($agent->agent_info->office->id);
        //dd($office->id);

        if(empty($office)) abort(404);

        $company = $office->related_company;
        $head_offc = $company->offices()->where('officetype', 'Head Office')->first();
        $branch_offc = $company->offices()->where('officetype', 'Branch Office')->get();

        $contact_details = json_decode($office->contact_details);
        //dd($contact_details);

        $data=[
            'agent'=>$agent,
            'company'=>$company,
            'office'=>$office,
            'countries'=>model('Country')::orderBy('name')->get(),
            'head_offc'=>$head_offc,
            'branch_offc'=>$branch_offc,
            'contact_details'=>$contact_details
        ];

        if($agent->verified==1){
            return redirect('/agent');
        }

        return view('agent_signup', $data);

    }

    public function post_agent_signup(Request $request, $hash){

        $rules = [
                'password' => [
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',      
                    'regex:/[A-Z]/',      
                    'regex:/[0-9]/',      
                    'regex:/[@$!%*#?&]/',
                ],
                "birthday"=>'required',
                "gender"=>'required',
                "nationality"=>'required',
                "mobile_code"=>'required',
                "mobile"=>'required',
                'emergency_name' => 'required',
                'emergency_contact' => 'required',
                'emergency_relation' => 'required',
                'present_address' => 'required',
                'marital_status' => 'required',
            ];
            $customMessages = [
                'required' => 'The :attribute field is required.',
                'min' => 'The :attribute must be at least 8 characters in length',
                'regex' => 'The :attribute must contain at lowercase, uppercase, digit and special character.',
            ];

            $this->validate($request, $rules,$customMessages);

        $hashids=new Hashids('agent_signup', 25);

        $hash_agent_ids=$hashids->decode($hash);

        if(empty($hash_agent_ids[0])) abort(404);

        $agent=model('Agent')::with('agent_info')->find($hash_agent_ids[0]);
        //dd($office->id);

        if(empty($agent)) abort(404);
        
        \DB::beginTransaction();
      
        try 
        {

            $agent->password = bcrypt($request->password);
            

            $role= AgentRole::where('agent_id',$agent->id)->select('role_id')->first();

            if (in_array($role->role_id, [1,2,3,4])) {
                $default_permission_ids=model('DefaultPermission')::where([
                'user_role_id'=>$role->role_id,
                'status'=>1
                ])->pluck('permission_id');
            }else{
                $default_permission_ids=\DB::table('role_has_permissions')->where([
                'role_id'=>$role->role_id
                ])->pluck('permission_id');
            }
            



            $permissions = Permission::whereIn(
                'id', $default_permission_ids
            )->where(
                'status', 1
            )->get()->pluck('id')->toarray();

            //$agent->syncPermissions($permissions);

            $child_permission_ids=model('Permission')::whereIn(
                'parent_id', $default_permission_ids
            )->get()->pluck('id')->toarray();

            $overall_permissions = array_merge($permissions, $child_permission_ids);

            $agent->syncPermissions($overall_permissions);

            $agent_info = AgentInformation::find($agent->agent_info->id);

            $agent_info->dob = $request->birthday;
            $agent_info->gender = $request->gender;
            $agent_info->religion = $request->religion;
            $agent_info->contact_country_id=$required->mobile_code;
            $agent_info->contact = $request->mobile;
            $agent_info->present_address = $request->present_address;
            $agent_info->marital_status = $request->marital_status;
            $emergency = array(
                'name' => $request->emergency_name,
                'contact' => $request->emergency_contact,
                'address' => $request->emergency_address,
                'relation' => $request->emergency_relation
            );
            $agent_info->emergency_contact = json_encode($emergency,true);
            $agent_info->update();


            $agent->verified=1;
            if(!$agent->company->is_trial){
            if(empty($agent->company->company_package_current) || $agent->company->company_package_current->num_of_user <= count($agent->company->active_user)){
                $agent->status=0;
            }else{
                $agent->status=1;
            }
            }else{
                $agent->status=1;
            }
            $agent->update();

            \DB::commit();
            return redirect('/agent')->with('success','User information submitted successfully!, You can now login');

        } catch (\Exception $e) {
            
            \DB::rollback();

            return redirect()->back()->with('error','Information submitted failed!, Please try again');
        }


    }

    public function welcome_student(){

        $lead_id=session('signup_lead_id');

        $lead=model('Lead')::find($lead_id);

        if(empty($lead)) abort(404);

        $office=$lead->office;
        //dd($office->id);
        
        $company = $office->related_company;
        $head_offc = $company->offices()->where('officetype', 'Head Office')->first();
        $branch_offc = $company->offices()->where('officetype', 'Branch Office')->get();
        $contact_details = json_decode($office->contact_details);

        $data=[
            'lead'=>$lead,

            'company'=>$company,
            'head_offc'=>$head_offc,
            'branch_offc'=>$branch_offc,
            'office'=>$office,
            'contact_details'=>$contact_details
        ];

        return view('welcome_student', $data);

    }

    public function privacy_policy(){
        return view('frontend.privacy_policy');
    }

    public function data_processing_agreement(){
        return view('frontend.data_processing_agreement');
    }

    public function security(){
        return view('frontend.security');
    }

    public function coming_soon(){

        $agent = Auth::guard('agent','agent_info','agent_office')->user();
         
        if($agent->company->membership_type==1 || $agent->company->expired_date < now() ){
            if($agent->company->expired_date < now() && $agent->company->is_expired != 1){
                return view('agent.update_membership.index'); 
            }else{
                return view('agent.update_membership.index'); 
            }
        }

        if(agent_not_permitted('event')){
              return view('agent.visibility.index'); 
        }

        return view('coming_soon');
    }

    public function setup_subagent_user_password($token){

        $hashids=new Hashids('subagent_user_password_setup', 28);

        $decoded_hashids=$hashids->decode($token);

        if(empty($decoded_hashids[0]) || empty($decoded_hashids[1]) || empty($decoded_hashids[2])){

            abort(404);

        }else{

            $valid_period=$decoded_hashids[2];
            $timestamp=now()->timestamp;

            if($timestamp > $valid_period) abort(404);

        }

        $agent=model('Agent')::find($decoded_hashids[0]);
        $subagent=model('SubagentInformation')::find($decoded_hashids[1]);
        $office=model('Office')::find($subagent->office_id);
        $company=model('Company')::find($office->company_id);

        $data=[
            'subagent'=>$subagent,
            'agent'=>$agent,
            'office'=>$office,
            'company'=>$company,
            'contact_details'=>json_decode($office->contact_details),
            'token'=>$token
        ];
        
        return view('home.setup_subagent_user_password', $data);

    }

    public function store_subagent_user_password(Request $request){

        $rules = [
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[a-z]/',      
                'regex:/[A-Z]/',      
                'regex:/[0-9]/',      
                'regex:/[@$!%*#?&]/',
            ],
            'token'=>'required'
        ];

        $customMessages=[
            'regex' => 'The :attribute must contain a lowercase, uppercase, digit and special character.'
        ];

        $validator=\Validator::make($request->all(), $rules, $customMessages);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
        }

        $hashids=new Hashids('subagent_user_password_setup', 28);

        $decoded_hashids=$hashids->decode($request->token);

        if(empty($decoded_hashids[0]) || empty($decoded_hashids[1]) || empty($decoded_hashids[2])){

            return response(['msg'=>'Invalid token request.'], 403);

        }else{

            $valid_period=$decoded_hashids[2];
            $timestamp=now()->timestamp;

            if($timestamp > $valid_period){
                return response(['msg'=>'Invalid token request.'], 403);
            }

        }

        $agent=model('Agent')::find($decoded_hashids[0]);

        if($agent->verified){
            return response(['msg'=>'This account already been verified, this request can not be submitted.'], 403);
        }

        $agent->verified=1;
        $agent->status=1;
        $agent->password=bcrypt($request->password);

        if($agent->update()){

            return ['msg'=>'Sub-Agent user account activated successfully, Please! use your new password to login'];

        }else{

            return response(['msg'=>'Form submission failed. Please! try again later.'], 403);

        }

    }

    public function send_mail($name=NULL){

        //abort(404);

        if($name=="due_sams_invoice"){

            $mail=new \App\Mail\DueInvoiceNotification(model('SamsInvoice')::find(1));

        }elseif($name=="paid_sams_invoice"){

            $mail=new \App\Mail\InvoicePaymentNotification(model('SamsInvoice')::find(1));

        }elseif($name=="support_issue_creation"){

            $ticket=model('ManageTicket')::first();
            $mail=new \App\Mail\AgentSupportIssueCreation($ticket);

        }elseif($name=="support_issue_fixed"){

            $ticket=model('ManageTicket')::first();
            $mail=new \App\Mail\AgentSupportIssueFixed($ticket);

        }elseif($name=="support_issue_closed"){

            $ticket=model('ManageTicket')::first();
            $mail=new \App\Mail\AgentSupportIssueClosed($ticket);

        }elseif($name=="demo_booking_submission_email"){

            $demo_booking=model('DemoBooking')::find(1);
            $mail=new \App\Mail\DemoBooking\DemoBookingSubmissionEmail($demo_booking);

            \Mail::to($mail->to_email)->queue($mail);

        }elseif($name=="demo_booking_submission_admin_email"){

            $demo_booking=model('DemoBooking')::find(1);
            $mail=new \App\Mail\DemoBooking\DemoBookingSubmissionAdminEmail($demo_booking);

            //\Mail::to($mail->to_email)->queue($mail);

        }elseif($name=="demo_booking_confirmation_email"){

            $demo_booking=model('DemoBooking')::find(1);
            $mail=new \App\Mail\DemoBooking\DemoBookingConfirmationEmail($demo_booking);

        }elseif($name=="appointment_notification_to_admin"){

            $appointment=model('Appointment')::find(67);
            dd($appointment);
            
            $mail=new \App\Mail\Appointment\AppointmentNotificationToAdmin($appointment);

        }elseif($name=="appointment_notification_to_client"){

            $client=model('AppointmentClient')::find(1);
            $mail=new \App\Mail\Appointment\AppointmentNotificationToClient($client);

        }elseif($name=="support_token_assignment"){

            $ticket=model('ManageTicket')::first();
            $mail=new \App\Mail\SupportToken\AssignmentNotification($ticket);

        }elseif($name=="admin_batch_email"){

            $batch_email=model('BatchEmail')::find(20);
            $mail=new \App\Mail\Admin\AdminBatchEmail($batch_email);

        }else dd('No email sepcified.');

        //\Mail::to('asraful3161@gmail.com')->send($mail);
        \Mail::to('jakir2278@gmail.com')->send($mail);

        return $mail;
       

    }

    public function populate_company_role(){

        $company_ids=model('Company')::pluck('id');

        $roles=[1, 2, 3, 4];

        foreach($company_ids as $id){

            foreach($roles as $role_id){

                $role_does_not_exists=\DB::table('company_roles')->where([
                    'company_id'=>$id, 'role_id'=>$role_id
                ])->doesntExist();

                if($role_does_not_exists){
                    \DB::table('company_roles')->insert([
                        'company_id'=>$id, 'role_id'=>$role_id
                    ]);
                }
                
            }

        }

        die("Query executed successfully!.");

    }

    public function event_sign_up()
    {        

        $data=[
            'countries'=>model('Country')::select('id', 'name')->where('status',1)->orderBy('name')->get()
        ];
        return view('event_sign_up',$data);
    }

    public function auth_check($guard_name){

        return [
            'msg'=>'User authentication check',
            'data'=>[
                'logged_in'=>\Auth::guard($guard_name)->check()
            ]
        ];

    }

    public function choose_one(){
        return view('choose_one');
    }

    public function newsletter(){       
        return view('admin.newsletter.index');
    }
    public function request(){       
        return view('admin.request.index');
    }
    public function demo_request(){       
        return view('admin.request.demo_request');
    }
    public function training_request(){       
        return view('admin.request.training_request');
    }
    public function support(){       
        return view('admin.support.index');
    }

    public function test(){    
        $invoice = model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find(121);

        $data = [
            'invoice'=> $invoice,
            'bank_info'=> model('SamsBankAccount')::first()
        ];   
        return view('exports.invoice_pdf', $data);
    }


    public function update_comapny_login_records(){

        $originalStartDate = \Carbon\Carbon::create(2026, 3, 2); // গত ২ মার্চ
        $yesterday = \Carbon\Carbon::yesterday(); // গতকাল

        $ids = model("Company")::where('id','!=',1)->whereNull('deleted_at')
            ->where('company_type',0)->pluck('id');

            foreach ($ids as $key => $id) {
                $startDate = $originalStartDate->copy(); 

                while ($startDate <= $yesterday) {
                    $currentDate = $startDate->toDateString(); // YYYY-MM-DD ফরম্যাট

                    $exists = \DB::table("lead_create_and_agent_login_records")->where('company_id',$id)->whereDate('created_at',$currentDate)->exists();

                    if(!$exists){

                        $total_leads = \DB::table('leads')->where('company_id', $id)->whereDate("created_at", $currentDate)->count();

                        $company_users = \DB::table('agents')->where('company_id', $id)->pluck('id');

                        $total_agent_login = \DB::table('login_records')
                                            ->where('auth_type', 'agents')
                                            ->whereDate("created_at",'=', $currentDate)
                                            ->whereIn('auth_id', $company_users)
                                            ->distinct('auth_id')->count('auth_id');

                        if($total_leads > 0 || $total_agent_login > 0){
                            \DB::table("lead_create_and_agent_login_records")->insert([
                                'company_id'=>$id,
                                'total_leads'=>$total_leads,
                                'total_agent_login'=>$total_agent_login,
                                'created_at'=>$currentDate
                            ]);
                        }
                    }
            
                    $startDate->addDay();
                }
            }


        echo "Process done";
        return true;
    }

}