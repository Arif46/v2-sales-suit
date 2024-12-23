<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Country;
use App\Models\University;
use App\Models\Level;
use App\Models\LanguageTest;
use App\Models\CrudOperation;
use App\Models\AccademicRequirement;
use App\Models\ExperienceRequirement;
use App\Models\LanguageRequirement;
use App\Models\CourseLevel;
use App\Models\UniIntake;
use App\Models\UniProgram;
use Yajra\DataTables\Facades\DataTables;

use Auth;
use Session;

class UniversityController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $approved = University::with(['country'])->where('status', 1)->orderBy('name','ASC')->paginate(30);
        $pending = University::with(['country'])->where('status', 0)->orderBy('name','ASC')->paginate(30);
        return view('admin.universities.list',compact('approved','pending'));
    }

    public function approved_index(Request $request){

        $approved=University::with(['country'])->where('status', 1);
        $uni_types=\DB::table('uni_types')->get();

        if($request->query('country_id')){

            $approved->where('country_id', $request->query('country_id'));

        }

        if($request->query('uni_type')){

            $approved->where('uni_type_id', $request->query('uni_type'));

        }

        if($request->query('name'))
        {
            $approved->where('name','LIKE', '%'.$request->query('name').'%');
        }

        $request->flash();

        $data=[
            'approved'=>$approved->orderBy('name','ASC')->paginate(50),
            'countries'=>model('Country')::select(
                'id', 'name'
            )->orderBy('name')->get(),
            'uni_types'=>$uni_types
        ];        

        return view('admin.universities.list_approved', $data);

    }

    public function pending_index(Request $request){

        $pending = University::with(['country'])->where('status', 0);
        $uni_types=\DB::table('uni_types')->get();

        if($request->query('country_id')){

            $pending->where('country_id', $request->query('country_id'));

        }

        if($request->query('uni_type')){

            $pending->where('uni_type_id', $request->query('uni_type'));

        }

         if($request->query('name'))
        {
            $pending->where('name','LIKE', '%'.$request->query('name').'%');
        }

        $request->flash();

        $data=[
            'countries'=>model('Country')::select(
                'id', 'name'
            )->orderBy('name')->get(),
            'pending'=>$pending->orderBy('name','ASC')->paginate(50),
            'uni_types'=>$uni_types
        ];

        return view('admin.universities.list_pending', $data);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){

        $market_country_ids=model('MarketCountry')::where('status', 1)->pluck('country_id');
        $uni_types=\DB::table('uni_types')->get();

        $data=[

            'countries'=>Country::whereIn('id', $market_country_ids)->get(),
            'language_tests'=> LanguageTest::where('status', 1)->where('parent', 0)->get(),
            'levels'=> CourseLevel::where('status', 1)->get(),
            'uni_types' => $uni_types,
            'months'=>[
                'January',
                'February',
                'March',
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December'
            ]
        ];

        return view('admin.universities.c_add', $data);
    }
    /*public function create()
    {
        $countries = Country::where('status', 1)->get();
        $language_tests = LanguageTest::where('status', 1)->where('parent', 0)->get();
        $levels = Level::where('status', 1)->get();
        return view('admin.universities.create',compact('countries','language_tests','levels'));
    }*/

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function store(Request $request){

        //dd($request->all());

        $admin = Auth::guard('admin')->user();

        $this->validate($request,[
            'country_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'address' => 'required',
            //'email' => 'required',
            //'logo' => 'required',
            //'cover' => 'required',
            'uni_type' => 'required',
        ]);

        $university = new University;
        $university->country_id = $request->country_id;
        $university->name = $request->name;
        $university->short_name = $request->short_name;
        $university->city = $request->city_name;
        $university->uni_type_id = $request->uni_type;
        $university->description = $request->description;
        $university->address = $request->address;
        $university->email = $request->email;
        $university->contact_details = $request->contact_details;
        
        $university->web_address = $request->web_address;
        // social contacts
        if ($request->facebook != null || $request->twitter != null || $request->instagram != null || $request->youtube != null) {
            $social_contacts = array(
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
            );
        }
        else {
            $social_contacts = array();
        }

        $university->contact_details = json_encode($social_contacts, true);


        $university->added_by_type = 'App\Models\Admin';
        $university->added_by_id = $admin->id;
        if($request->entry_requirement == 'on'){
            $university->entry_requirement = 1;
        }
        $university->save();

        // if($request->logo !=''){
        //     $destinationPath =   public_path('/uploads/universities_image/logo');
        //     $file = $request->logo;
        //     $ext = $request->logo->getClientOriginalExtension();
        //     $fileName = $university->id.'.'.$ext;
        //     if(file_exists($destinationPath.'/'.$fileName)){
        //          @unlink($destinationPath.'/'.$fileName);
        //     }
        //     $file->move($destinationPath, $fileName);
        //     $university->logo = $fileName;
        // }


        if($request->logo instanceof \Illuminate\Http\UploadedFile){
            $media=upload_aws_media($request->logo);
            $university->logo_id=$media->id;
        }

        if($request->cover !=''){
            $destinationPath =   public_path('/uploads/universities_image/cover');
            $file = $request->cover;
            $ext = $request->cover->getClientOriginalExtension();
            $fileName = $university->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->cover = $fileName;
        }

        $university->update();

        // uni_intakes

        foreach($request->level_months as $level=>$months){

            if(is_array($months)){

                foreach($months as $month){

                    $intake= new UniIntake;
                    $intake->uni_id=$university->id;
                    $intake->level_id=$level;
                    $intake->intake=$month;
                    $intake->created_by=$admin->id;
                    $intake->save();
                    
                }

            }

        }

        //levels
        foreach($request->levels as $level){
            $program= new UniProgram;
            $program->uni_id=$university->id;
            $program->level_id=$level;
            $program->created_by=$admin->id;
            $program->save();

        }

        $operation = new CrudOperation;
        $operation->module_type = 'universities';
        $operation->action_type = 'insert';
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        if($university->status === 1){
            return redirect()->to('admin/approved-universities')->with('success', 'Successfully Updated!');
        }
        else{
            return redirect()->to('admin/pending-universities')->with('success', 'Successfully Updated!');
        }
        //return back()->with('success', 'Successfully Created!');

    }
   /* public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'country_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'address' => 'required',
            'email' => 'required',
            'logo' => 'required',
            'cover' => 'required'
        ]);

        $university = new University;
        $university->country_id = $request->country_id;
        $university->name = $request->name;
        $university->description = $request->description;
        $university->address = $request->address;
        $university->email = $request->email;
        $university->contact_details = $request->contact_details;
        $university->web_address = $request->web_address;
        // social contacts
        if ($request->facebook != null
            || $request->twitter != null
        ) {
            $social_contacts = array(
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
            );
        } else {
            $social_contacts = array();
        }
        $university->contact_details = json_encode($social_contacts, true);




        $university->added_by_type = 'App\Models\Admin';
        $university->added_by_id = $admin->id;
        if($request->entry_requirement == 'on'){
            $university->entry_requirement = 1;
        }
        $university->save();

        if($request->entry_requirement == 'on'){
            if($request->levels != null){
                foreach($request->levels as $row){
                    $level = Level::find($row);
                    $lavel_name = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name));
                    $lavel_unit = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name)).'_unit';
                    $academic_req = new AccademicRequirement;
                    $academic_req->module = 'universities';
                    $academic_req->module_id = $university->id;
                    $academic_req->level_id = $row;
                    $academic_req->value = $request->$lavel_name;
                    $academic_req->unit = $request->$lavel_unit;
                    $academic_req->save();
                }
            }

            if($request->language_tests != null){
                foreach($request->language_tests as $key => $row){
                    $language_test = LanguageTest::find($row);
                    $language_req = new LanguageRequirement;
                    $language_req->module = 'universities';
                    $language_req->module_id = $university->id;
                    $language_req->level_id = $row;
                    $language_req->overall = $request->overall[$key];
                    $individual = array();
                    $sections = LanguageTest::where('parent',$row)->get();
                    foreach($sections as $sec){
                        $section_name = \Illuminate\Support\Str::replace(' ','_',strtolower($sec->name));
                        $array = array(
                            'name' => $section_name,
                            'value' => $request->$section_name[$key]
                        );
                        array_push($individual,$array);
                    }
                    $language_req->individual = json_encode($individual,true);
                    $language_req->save();
                }
            }

            if($request->work_experience == 'on'){
                $experience_req = new ExperienceRequirement;
                $experience_req->module = 'universities';
                $experience_req->module_id = $university->id;
                $experience_req->month = ($request->year * 12) + $request->month;
                $experience_req->save();
            }
        }

        if($request->logo !=''){
            $destinationPath =   public_path('/uploads/universities_image/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = $university->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->logo = $fileName;
        }

        if($request->cover !=''){
            $destinationPath =   public_path('/uploads/universities_image/cover');
            $file = $request->cover;
            $ext = $request->cover->getClientOriginalExtension();
            $fileName = $university->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->cover = $fileName;
        }

        $university->update();

        $operation = new CrudOperation;
        $operation->module_type = 'universities';
        $operation->action_type = 'insert';
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\UniversityController@index')->with('success','Successfully Created!');
    }*/

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $university = University::with(['country','uni_type','added_by','status_by','updated_by'])->find($id);
        if($university->entry_requirement == 1){
            $acc_req = AccademicRequirement::with(['level_data'])->where('module','universities')->where('module_id',$id)->get();
            $lang_req = LanguageRequirement::with(['level_data'])->where('module','universities')->where('module_id',$id)->get();
            $exp_req = ExperienceRequirement::where('module','universities')->where('module_id',$id)->first();
            return view('admin.universities.view',compact('university','acc_req','lang_req','exp_req'));
        }else{
            return view('admin.universities.view',compact('university'));
        }
    }

    public function edit($id){

        $university = University::with('uni_type')->find($id);
        $uni_types=\DB::table('uni_types')->get();

        $market_country_ids=model('MarketCountry')::where(
            'status', 1
        )->pluck('country_id');

        $data=[
            'university'=> $university,
            'countries'=>Country::whereIn('id', $market_country_ids)->get(),
            'levels'=> CourseLevel::where('status', 1)->get(),
            'months'=>[
                'January',
                'February',
                'March',
                'April',
                'May',
                'June',
                'July',
                'August',
                'September',
                'October',
                'November',
                'December'
            ],
            'university_programs_level_ids'=>$university->uni_programs()->pluck('level_id')->toArray(),
            'university_intakes'=>$university->uni_intakes,
            'uni_types'=>$uni_types
        ];

        //dd($data['university_intakes']->where('level_id', 1)->where('intake', 2)->count());
        
        return view('admin.universities.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, University $university){

        $admin = Auth::guard('admin')->user();

        $this->validate($request,[
            'country_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'address' => 'required'
        ]);

        $university->country_id = $request->country_id;
        $university->name = $request->name;
        $university->description = $request->description;
        $university->address = $request->address;
        $university->uni_type_id = $request->uni_type;
        $university->short_name = $request->short_name;
        $university->city = $request->city_name;
        //$university->email = $request->email;
        //$university->contact_details = $request->contact_details;
        $university->web_address = $request->web_address;
        //$university->facebook = $request->facebook;
        //$university->twitter = $request->twitter;
        $university->updated_by_type = 'App\Models\Admin';
        $university->updated_by_id = $admin->id;
        

        /*
        if($request->entry_requirement == 'on'){
            AccademicRequirement::where('module','universities')->where('module_id',$id)->delete();
            LanguageRequirement::where('module','universities')->where('module_id',$id)->delete();
            ExperienceRequirement::where('module','universities')->where('module_id',$id)->delete();
            $university->entry_requirement = 1;
            if($request->levels != null){
                foreach($request->levels as $row){
                    $level = Level::find($row);
                    $lavel_name = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name));
                    $lavel_unit = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name)).'_unit';
                    $academic_req = new AccademicRequirement;
                    $academic_req->module = 'universities';
                    $academic_req->module_id = $university->id;
                    $academic_req->level_id = $row;
                    $academic_req->value = $request->$lavel_name;
                    $academic_req->unit = $request->$lavel_unit;
                    $academic_req->save();
                }
            }

            if($request->language_tests != null){
                foreach($request->language_tests as $key => $row){
                    $language_test = LanguageTest::find($row);
                    $language_req = new LanguageRequirement;
                    $language_req->module = 'universities';
                    $language_req->module_id = $university->id;
                    $language_req->level_id = $row;
                    $language_req->overall = $request->overall[$key];
                    $individual = array();
                    $sections = LanguageTest::where('parent',$row)->get();
                    foreach($sections as $sec){
                        $section_name = \Illuminate\Support\Str::replace(' ','_',strtolower($sec->name));
                        $array = array(
                            'name' => $section_name,
                            'value' => $request->$section_name[$key]
                        );
                        array_push($individual,$array);
                    }
                    $language_req->individual = json_encode($individual,true);
                    $language_req->save();
                }
            }

            if($request->work_experience == 'on'){
                $experience_req = new ExperienceRequirement;
                $experience_req->module = 'universities';
                $experience_req->module_id = $university->id;
                $experience_req->month = ($request->year * 12) + $request->month;
                $experience_req->save();
            }
        }else{
            $university->entry_requirement = 0;
            AccademicRequirement::where('module','universities')->where('module_id',$id)->delete();
            LanguageRequirement::where('module','universities')->where('module_id',$id)->delete();
            ExperienceRequirement::where('module','universities')->where('module_id',$id)->delete();
        }
        */
        // social contacts
         if ($request->facebook != null || $request->twitter != null || $request->instagram != null || $request->youtube != null) {
            $social_contacts = array(
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
            );
        }

        else $social_contacts = array();
         $university->contact_details = json_encode($social_contacts, true);

        // if($request->logo !=''){
        //     $destinationPath =   public_path('/uploads/universities_image/logo');
        //     if(file_exists($destinationPath.'/'.$university->logo)){
        //         @unlink($destinationPath.'/'.$university->logo);
        //     }
        //     $file = $request->logo;
        //     $ext = $request->logo->getClientOriginalExtension();
        //     $fileName = $university->id.'.'.$ext;
        //     if(file_exists($destinationPath.'/'.$fileName)){
        //          @unlink($destinationPath.'/'.$fileName);
        //     }
        //     $file->move($destinationPath, $fileName);
        //     $university->logo = $fileName;
        // }

        if($request->logo){  
            if($university->logo_id){
                delete_aws_media($university->logo_id); 
            }
           $media = upload_aws_media($request->logo); 
           $university->logo_id =$media->id; 
         } 

        if($request->cover !=''){
            $destinationPath =   public_path('/uploads/universities_image/cover');
            if(file_exists($destinationPath.'/'.$university->cover)){
                @unlink($destinationPath.'/'.$university->cover);
            }
            $file = $request->cover;
            $ext = $request->cover->getClientOriginalExtension();
            $fileName = $university->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university->cover = $fileName;
        }

        $university->update();
        $university->uni_programs()->delete();
        $university->uni_intakes()->delete();

        if($request->level_months){
                foreach($request->level_months as $level=>$months){

            if(is_array($months)){

                foreach($months as $month){

                    $intake= new UniIntake;
                    $intake->uni_id=$university->id;
                    $intake->level_id=$level;
                    $intake->intake=$month;
                    $intake->created_by=$admin->id;
                    $intake->save();
                    
                }

            }

        }
        
        }

    

        //levels
        foreach($request->levels as $level){
            $program= new UniProgram;
            $program->uni_id=$university->id;
            $program->level_id=$level;
            $program->created_by=$admin->id;
            $program->save();

        }

        $operation = new CrudOperation;
        $operation->module_type = 'universities';
        $operation->action_type = 'update';
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        if($university->status === 1){
            return redirect()->to('admin/approved-universities')->with('success', 'Successfully Updated!');
        }
        else{
            return redirect()->to('admin/pending-universities')->with('success', 'Successfully Updated!');
        }

       //return back()->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $university = University::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'universities';
        $operation->action_type = 'delete';
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        AccademicRequirement::where('module','universities')->where('module_id',$id)->delete();
        
        //LanguageRequirement::where('module','universities')->where('module_id',$id)->delete();
        //ExperienceRequirement::where('module','universities')->where('module_id',$id)->delete();

        $destinationPath_logo =   public_path('/uploads/universities_image/logo');
        if(file_exists($destinationPath_logo.'/'.$university->logo)){
             @unlink($destinationPath_logo.'/'.$university->logo);
        }
        $destinationPath_cover =   public_path('/uploads/universities_image/cover');
        if(file_exists($destinationPath_cover.'/'.$university->cover)){
             @unlink($destinationPath_cover.'/'.$university->cover);
        }
        
        University::whereId($id)->delete();
        // return redirect()->action('Admin\UniversityController@index')->with('success','Successfully Deleted!');
        return back()->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $university = University::find($id);
        $university->status_by_type = 'App\Models\Admin';
        $university->status_by_id = $admin->id;

        if($university->status == 0){
            $university->status = 1;
            $status = 'published';

            if ($university->added_by_type=='Agent') {
                if (!empty($university->added_by_agent)) {
                    $agents = model('Agent')::where('company_id',$university->added_by_agent->company->id)->where('primary',1)->get();
                    $company = $university->added_by_agent->company;
                    if (count($agents)>0) {
                        foreach ($agents as $key => $user) {
                            \Notification::send($user, new \App\Notifications\AgentUniversityNotification($university, $company, $admin,'Approved'));
                        }
                    }
                }
                
            }
            
        }else{
            $university->status = 0;
            $status = 'unpublished';
        }
        $university->update();

        $operation = new CrudOperation;
        $operation->module_type = 'universities';
        $operation->action_type = $status;
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }

    public function entry_requirements($ids)
    {
        $test_ids = json_decode($ids,true);
        $tests = LanguageTest::whereIn('id', $test_ids)->get();
        $sections = LanguageTest::whereIn('parent', $test_ids)->get();
        return view('admin.universities.entry_requirements',compact('tests','sections'));
    }

    public function levels($ids)
    {
        $level_ids = json_decode($ids,true);
        $levels = Level::whereIn('id', $level_ids)->get();
        return view('admin.universities.levels',compact('levels'));
    }


    public function local_university_index(){ 
        $admin = Auth::guard('admin')->user(); 

        $approved = model('Universitylist')::with(['nationality'])->where('status', 1)->orderBy('id','desc')->get();
        $pending = model('Universitylist')::with(['nationality'])->where('status', 0)->orderBy('id','desc')->get();

        return view('admin.local_universities.list',compact('approved','pending'));
    }

   

     public function local_university_create()
    {
        $admin = Auth::guard('admin')->user(); 
       
        $nationalities = Country::where('status',1)->orderBy('name','ASC')->get();
        return view('admin.local_universities.add',compact('nationalities'));
    }

     
    public function local_university_store(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $this->validate($request,[
            'name' => 'required'
        ]);

        $universitylist = new \App\Models\Universitylist;
        $universitylist->name = $request->name;
        $universitylist->location = $request->location;
        $universitylist->nationality_id = $request->nationality_id;
        $universitylist->added_by_type = 'App\Models\Admin';
        $universitylist->added_by_id = $admin->id;
        $universitylist->company_id = 1;
        $universitylist->save();

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='local-universities';
        $operation->creator_type ='admin'; 
        $operation->action_type ='insert';
        $operation->module_id   = $universitylist->id; 
        $operation->user_id     = $admin->id;
        $operation->save(); 

        return redirect()->action('Admin\UniversityController@local_university_index')->with('success','Successfully Created!');
    }

    public function local_university_edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $universitylist = model('Universitylist')::find($id);
        // $selected = Nationality::where('status', 1)->pluck('country_id')->toArray();
        $nationalities = Country::where('status',1)->orderBy('name','ASC')->get();
        return view('admin.local_universities.edit',compact('universitylist','nationalities'));
    }


    public function local_university_update(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required'
        ]);

        $universitylist = model('Universitylist')::find($id);
        $universitylist->name = $request->name;
        $universitylist->location = $request->location;
        $universitylist->nationality_id = $request->nationality_id;
        $universitylist->updated_by_type = 'App\Models\Admin';
        $universitylist->updated_by_id = $admin->id;
        $universitylist->update();

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='local-universities';
        $operation->creator_type ='admin'; 
        $operation->action_type ='update';
        $operation->module_id   = $universitylist->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\UniversityController@local_university_index')->with('success','Successfully Updated!');
    }

    public function localUniStatusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $universitylist = model('Universitylist')::find($id);
        $universitylist->status_by_type = 'App\Models\Admin';
        $universitylist->status_by_id = $admin->id;

        if($universitylist->status == 0){
            $universitylist->status = 1;
            $status = 'published';
        }else{
            $universitylist->status = 0;
            $status = 'unpublished';
        }
        $universitylist->update(); 

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='local-universities';
        $operation->creator_type ='admin'; 
        $operation->action_type =$status;
        $operation->module_id   = $universitylist->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\UniversityController@local_university_index')->with('success','Successfully Updated!');
    } 


    public function local_university_show($id)
    {
        $universitylist = model('Universitylist')::with(['nationality','added_by','status_by','updated_by'])->find($id);
        return view('admin.local_universities.view',compact('universitylist'));
    }

    public function destroy_local_university($id)
    {
        $universitylist = model('Universitylist')::find($id);
        $admin = Auth::guard('admin')->user(); 
        
        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type ='local-universities';
        $operation->creator_type ='admin'; 
        $operation->action_type ='delete';
        $operation->module_id   = $universitylist->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

         
        model('Universitylist')::whereId($id)->delete();
         
        return redirect()->action('Admin\UniversityController@local_university_index')->with('success','Successfully Deleted!');
    }


    
}
