<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Country;
use App\Models\University;
use App\Models\UniversityApplyMode;
use App\Models\CourseGroup;
use App\Models\Admin;
use App\Models\Level;
use App\Models\LanguageTest;
use App\Models\CrudOperation;
use App\Models\AccademicRequirement;
use App\Models\ExperienceRequirement;
use App\Models\LanguageRequirement;
use Auth;
use Session;

class CourseController extends Controller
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
        $approved = Course::with(['country','university'])->where('status', 1)->orderBy('id','desc')->get();
        $pending = Course::with(['country','university'])->where('status', 0)->orderBy('id','desc')->get();
        return view('admin.courses.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $language_tests = LanguageTest::where('status', 1)->where('parent', 0)->get();
        $levels = Level::where('status', 1)->get();
        $countries = Country::where('status', 1)->get();
        $course_groups = CourseGroup::where('status', 1)->get();
        return view('admin.courses.add',compact('countries','course_groups','levels','language_tests'));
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
            'course_group_id' => 'required',
            'country_id' => 'required',
            'university_id' => 'required'
        ]);

        $course = new Course;
        $course->name = $request->name;
        $course->short_name = $request->short_name;
        $course->country_id = $request->country_id;
        $course->level_id = $request->level_id;
        $course->university_id = $request->university_id;
        $course->course_group_id = $request->course_group_id;
        $course->added_by_type = 'App\Models\Admin';
        $course->added_by_id = $admin->id;
        if($request->entry_requirement == 'on'){
            $course->entry_requirement = 1;
        }
        $course->save();

        if($request->entry_requirement == 'on'){
            if($request->levels != null){
                foreach($request->levels as $row){
                    $level = Level::find($row);
                    $lavel_name = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name));
                    $lavel_unit = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name)).'_unit';
                    $academic_req = new AccademicRequirement;
                    $academic_req->module_type = 'courses';
                    $academic_req->module_id = $course->id;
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
                    $language_req->module_type = 'courses';
                    $language_req->module_id = $course->id;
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
                $experience_req->module_type = 'courses';
                $experience_req->module_id = $course->id;
                $experience_req->month = ($request->year * 12) + $request->month;
                $experience_req->save();
            }
        }

        $operation = new CrudOperation;
        $operation->module_type = 'courses';
        $operation->action_type = 'insert';
        $operation->module_id = $course->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CourseController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $course = Course::with(['added_by','status_by','updated_by','country','university','course_group','level_data'])->find($id);
        $apply_mode =new UniversityApplyMode();
        if($course->entry_requirement == 1){
            $acc_req = AccademicRequirement::with(['level_data'])->where('module_type','courses')->where('module_id',$id)->get();
            $lang_req = LanguageRequirement::with(['level_data'])->where('module_type','courses')->where('module_id',$id)->get();
            $exp_req = ExperienceRequirement::where('module_type','courses')->where('module_id',$id)->first();
            return view('admin.courses.view',compact('course','acc_req','lang_req','exp_req','apply_mode'));
        }else{
            return view('admin.courses.view',compact('course','apply_mode'));
        };
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course = Course::find($id);
        $language_tests = LanguageTest::where('status', 1)->where('parent', 0)->get();
        $levels = Level::where('status', 1)->get();
        $countries = Country::where('status', 1)->get();
        $course_groups = CourseGroup::where('status', 1)->get();
        $universities = University::where('status', 1)->where('country_id', $course->country_id)->get();

        $level_data = AccademicRequirement::with(['level_data'])->where('module_type','courses')->where('module_id',$id);
        $language_data = LanguageRequirement::with(['level_data'])->where('module_type','courses')->where('module_id',$id);
        $experience_data = ExperienceRequirement::where('module_type','courses')->where('module_id',$id);

        $level_ckecked = $level_data->pluck('level_id')->toArray();
        $language_ckecked = $language_data->pluck('level_id')->toArray();
        $experience_ckecked = $experience_data->count();

        $level_detail = $level_data->get();
        $language_detail = $language_data->get();
        $experience_detail = $experience_data->first();
        $apply_mode =new UniversityApplyMode();
        $university_id= $course->university_id;
        return view('admin.courses.edit',compact('course','countries','course_groups','universities','language_tests','levels','level_ckecked','language_ckecked','experience_ckecked','level_detail','language_detail','experience_detail','apply_mode','university_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();

        $this->validate($request,[
            'name' => 'required',
            'course_group_id' => 'required',
            'country_id' => 'required',
            'university_id' => 'required'
        ]);

        $course = Course::find($id);
        $course->name = $request->name;
        $course->short_name = $request->short_name;
        $course->country_id = $request->country_id;
        $course->level_id = $request->level_id;
        $course->university_id = $request->university_id;
        $course->course_group_id = $request->course_group_id;
        $course->updated_by_type = 'App\Models\Admin';
        $course->updated_by_id = $admin->id;

        if($request->entry_requirement == 'on'){
            AccademicRequirement::where('module_type','courses')->where('module_id',$id)->delete();
            LanguageRequirement::where('module_type','courses')->where('module_id',$id)->delete();
            ExperienceRequirement::where('module_type','courses')->where('module_id',$id)->delete();
            $course->entry_requirement = 1;
            if($request->levels != null){
                foreach($request->levels as $row){
                    $level = Level::find($row);
                    $lavel_name = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name));
                    $lavel_unit = \Illuminate\Support\Str::replace(' ','_',strtolower($level->name)).'_unit';
                    $academic_req = new AccademicRequirement;
                    $academic_req->module_type = 'courses';
                    $academic_req->module_id = $course->id;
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
                    $language_req->module_type = 'courses';
                    $language_req->module_id = $course->id;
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
                $experience_req->module_type = 'courses';
                $experience_req->module_id = $course->id;
                $experience_req->month = ($request->year * 12) + $request->month;
                $experience_req->save();
            }
        }else{
            $course->entry_requirement = 0;
            AccademicRequirement::where('module_type','courses')->where('module_id',$id)->delete();
            LanguageRequirement::where('module_type','courses')->where('module_id',$id)->delete();
            ExperienceRequirement::where('module_type','courses')->where('module_id',$id)->delete();
        }

        $course->update();

        $operation = new CrudOperation;
        $operation->module_type = 'courses';
        $operation->action_type = 'update';
        $operation->module_id = $course->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CourseController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course = Course::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'courses';
        $operation->action_type = 'delete';
        $operation->module_id = $course->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        AccademicRequirement::where('module_type','courses')->where('module_id',$id)->delete();
        LanguageRequirement::where('module_type','courses')->where('module_id',$id)->delete();
        ExperienceRequirement::where('module_type','courses')->where('module_id',$id)->delete();

        Course::whereId($id)->delete();
        return redirect()->action('Admin\CourseController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $course = Course::find($id);
        $course->status_by_type = 'App\Models\Admin';
        $course->status_by_id = $admin->id;

        if($course->status == 0){
            $course->status = 1;
            $status = 'published';
        }else{
            $course->status = 0;
            $status = 'unpublished';
        }
        $course->update();

        $operation = new CrudOperation;
        $operation->module_type = 'courses';
        $operation->action_type = $status;
        $operation->module_id = $course->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }

    public function university_list($id)
    {
        $universities = University::where('status', 1)->where('country_id', $id)->get();
        return view('admin.courses.select',compact('universities'));
    }

    public function entry_requirements($ids)
    {
        $test_ids = json_decode($ids,true);
        $tests = LanguageTest::whereIn('id', $test_ids)->get();
        $sections = LanguageTest::whereIn('parent', $test_ids)->get();
        return view('admin.courses.entry_requirements',compact('tests','sections'));
    }

    public function levels($ids)
    {
        $level_ids = json_decode($ids,true);
        $levels = Level::whereIn('id', $level_ids)->get();
        return view('admin.courses.levels',compact('levels'));
    }

    public function course_level($id)
    {
        $course_levels = Level::where('status', 1)->get();
        $university_id = $id;
        $apply_mode =new UniversityApplyMode();
        return view('agent.courses.course_levels',compact('course_levels','apply_mode','university_id'));
    }
}
