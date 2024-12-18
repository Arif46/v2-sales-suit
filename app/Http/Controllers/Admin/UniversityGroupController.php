<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\UniversityGroup;
use App\Models\University;
use App\Models\UniversityApplyMode;
use App\Models\Country;
use App\Models\Level;
use App\Models\Admin;
use App\Models\CrudOperation;
use App\Models\LanguageTest;
use App\Models\AccademicRequirement;
use App\Models\ExperienceRequirement;
use App\Models\LanguageRequirement;
use App\Models\GroupUniversity;
use Auth;
use Session;

class UniversityGroupController extends Controller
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
        $approved = UniversityGroup::with(['country'])->where('status', 1)->orderBy('id','desc')->get();
        $pending = UniversityGroup::with(['country'])->where('status', 0)->orderBy('id','desc')->get();
        return view('admin.university_groups.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        return view('admin.university_groups.add',compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required',
            'country_id' => 'required',
            'universities' => 'required'
        ]);

        $university_group = new UniversityGroup;
        $university_group->name = $request->name;
        $university_group->country_id = $request->country_id;
        $university_group->company_id = 1;
        $university_group->added_by_type = 'App\Models\Admin';
        $university_group->added_by_id = $admin->id;
        $university_group->save();
        $input = $request->all();
        foreach($input['universities'] as $key =>$row){
            $gu = new GroupUniversity;
            $gu->group_id = $university_group->id;
            $gu->university_id = $input['universities'][$key];
            $gu->approval_status=1;
            $gu->save();
            
        }

        if($request->logo !=''){
            $destinationPath =   public_path('/uploads/uni_groups_image/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = time().'logo_'.$university_group->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university_group->logo = $fileName;
            $university_group->update();
        }

        if($request->cover !=''){
            $destinationPath =   public_path('/uploads/uni_groups_image/cover');
            $file = $request->cover;
            $ext = $request->cover->getClientOriginalExtension();
            $fileName = time().'cover_'.$university_group->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                 @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $university_group->cover = $fileName;
            $university_group->update();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'university_groups';
        $operation->action_type = 'insert';
        $operation->module_id = $university_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\UniversityGroupController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $admin = Auth::guard('admin')->user();
        $university_group = UniversityGroup::with(['added_by','status_by','updated_by','country'])->find($id);
        $universities = University::whereIn('id',json_decode($university_group->universities,true))->get();
        $levels = Level::where('status',1)->get();
        $apply_mode =new UniversityApplyMode();
        $requirements = University::with(['acc_req_module','lang_req_module','exp_req_module'])->whereIn('id',json_decode($university_group->universities,true))->get();
        return view('admin.university_groups.view',compact('university_group','universities','levels','apply_mode','requirements'));
    }


    public function edit($id){
        $university_group = UniversityGroup::find($id);
        $countries = Country::where('status',1)->get();
        $university_ids = model('GroupUniversity')::where('group_id', $id)->pluck('university_id')->toArray();
        $university_lists = model('University')::whereIn('id', $university_ids)->orderBy('name', 'ASC')->get();
        
        return view('admin.university_groups.edit',compact('university_group','countries','university_lists'));
    }


    public function update(Request $request, $id){

        $admin = Auth::guard('admin')->user();

        $this->validate($request,[
            'name' => 'required',
            'country_id' => 'required'
        ]);

        $university_group = UniversityGroup::find($id);
        $university_group->name = $request->name;
        if($university_group->country_id != $request->country_id){
            GroupUniversity::where('group_id', $id)->delete();
            $university_group->country_id = $request->country_id;
        }
        $university_group->updated_by_type = 'App\Models\Admin';
        $university_group->updated_by_id = $admin->id;
        $university_group->update();

        if($request->logo !=''){
            $destinationPath =   public_path('/uploads/uni_groups_image/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = time().'logo_'.$university_group->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$university_group->logo)){
                 @unlink($destinationPath.'/'.$university_group->logo);
            }
            $file->move($destinationPath, $fileName);
            $university_group->logo = $fileName;
            $university_group->update();
        }

        if($request->cover !=''){
            $destinationPath =   public_path('/uploads/uni_groups_image/cover');
            $file = $request->cover;
            $ext = $request->cover->getClientOriginalExtension();
            $fileName = time().'cover_'.$university_group->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$university_group->cover)){
                 @unlink($destinationPath.'/'.$university_group->cover);
            }
            $file->move($destinationPath, $fileName);
            $university_group->cover = $fileName;
            $university_group->update();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'university_groups';
        $operation->action_type = 'update';
        $operation->module_id = $university_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->back()->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $university_group = UniversityGroup::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'university_groups';
        $operation->action_type = 'delete';
        $operation->module_id = $university_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        UniversityGroup::whereId($id)->delete();
        return redirect()->action('Admin\UniversityGroupController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $university_group = UniversityGroup::find($id);
        $university_group->status_by_type = 'App\Models\Admin';
        $university_group->status_by_id = $admin->id;

        if($university_group->status == 0){
            $university_group->status = 1;
            $status = 'published';
        }else{
            $university_group->status = 0;
            $status = 'unpublished';
        }
        $university_group->update();

        $operation = new CrudOperation;
        $operation->module_type = 'university_groups';
        $operation->action_type = $status;
        $operation->module_id = $university_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }

    public function university_list($id)
    {
        $universities = University::where('status', 1)->where('country_id', $id)->get();
        return view('admin.university_groups.select',compact('universities'));
    }

    public function university_req($ids)
    {
        $ids = explode(',',$ids);
        $universities = University::with(['acc_req_module','lang_req_module','exp_req_module'])->whereIn('id', $ids)->get();
        return view('admin.university_groups.requirements',compact('universities'));
    }

    public function university_level($ids)
    {
        $ids = explode(',',$ids);
        $universities = University::whereIn('id', $ids)->get();
        $levels = Level::where('status',1)->get();
        return view('admin.university_groups.levels',compact('universities','levels'));
    }

    public function addUniversity($id)
    {
        $university_group = UniversityGroup::find($id);
        $added_uni = $university_group->universities->pluck('university_id')->toArray();
        $universities = University::where('country_id', $university_group->country_id)->whereNotIn('id', $added_uni)->where('status', 1)->orderBy('name', 'asc')->get();
        return view('admin.university_groups.add_university',compact('universities','added_uni','id'));
    }

    public function storeUniversity(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'group_id' => 'required',
            'universities' => 'required'
        ]);

        $group = UniversityGroup::find($request->group_id);

        foreach($request->universities as $key => $row){
            $gu = new GroupUniversity;
            $gu->group_id = $group->id;
            $gu->university_id = $row;
            $gu->approval_status=1;
            $gu->save();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'university_groups';
        $operation->action_type = 'insert universities';
        $operation->module_id = $group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\UniversityGroupController@edit', ['id' => $group->id])->with('success','Successfully Added!');
    }

    public function approveUniversity($id)
    {
        $admin = Auth::guard('admin')->user();
        $university = GroupUniversity::find($id);

        if($university->approval_status == 0){
            $university->approval_status = 1;
            $status = 'university approved';
        }else{
            $university->approval_status = 0;
            $status = 'university disapproved';
        }
        $university->update();

        $operation = new CrudOperation;
        $operation->module_type = 'UniversityGroups_UniversityList';
        $operation->action_type = $status;
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }

    public function removeUniversity($id)
    {
        $university = GroupUniversity::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'UniversityGroups_University';
        $operation->action_type = 'university removed';
        $operation->module_id = $university->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        GroupUniversity::whereId($id)->delete();
        return redirect()->back()->with('success','Successfully Removed!');
    }
}
