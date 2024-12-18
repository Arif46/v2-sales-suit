<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CourseLevel;
use App\Models\Admin; 
use Auth; 

class CourseLevelController extends Controller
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
        $admin = Auth::guard('admin')->user();
        $approved = CourseLevel::where('status', 1)->orderBy('id','desc')->get();
        $pending = CourseLevel::where('status', 0)->orderBy('id','desc')->get();
        return view('admin.course_levels.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.course_levels.add');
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
            'name' => 'required'
        ]);

        $course_level = new CourseLevel;
        $course_level->name = $request->name;
        $course_level->short_name = $request->short_name;
        $course_level->serial_count = 0;
        $course_level->added_by_type = 'Admin';
        $course_level->added_by_id = $admin->id;
        //$course_level->company_id = $admin->company_id;
        $course_level->save();

        
        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CourseLevels';
        $operation->summary     ='create course level';
        $operation->action_type ='insert';
        $operation->module_id   = $course_level->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\CourseLevelController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $course_level = CourseLevel::with(['added_by','status_by','updated_by'])->find($id);
        return view('admin.course_levels.view',compact('course_level'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course_level = CourseLevel::find($id);
        return view('admin.course_levels.edit',compact('course_level'));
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
            'name' => 'required'
        ]);

        $course_level = CourseLevel::find($id);
        $course_level->name = $request->name;
        $course_level->short_name = $request->short_name;
        $course_level->updated_by_type = 'Admin';
        $course_level->updated_by_id = $admin->id;
        $course_level->update(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CourseLevels';
        $operation->summary     ='updated course level';
        $operation->action_type ='update';
        $operation->module_id   = $course_level->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\CourseLevelController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course_level = CourseLevel::find($id);
        $admin = Auth::guard('admin')->user(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CourseLevels';
        $operation->summary     ='delete course level';
        $operation->action_type ='delete';
        $operation->module_id   = $course_level->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        CourseLevel::whereId($id)->delete();
        return redirect()->action('Admin\CourseLevelController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $course_level = CourseLevel::find($id);
        $course_level->status_by_type = 'Admin';
        $course_level->status_by_id = $admin->id;

        if($course_level->status == 0){
            $course_level->status = 1;
            $status = 'published';
        }else{
            $course_level->status = 0;
            $status = 'unpublished';
        }
        $course_level->update(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='CourseLevels';
        $operation->summary     ='course level status change';
        $operation->action_type = $status;
        $operation->module_id   = $course_level->id; 
        $operation->user_id     = $admin->id;
        $operation->save();
    }

    public function serial()
    {
        $admin = Auth::guard('admin')->user();
        $courses = CourseLevel::where('status', 1)->orderBy('serial_count','ASC')->get();
        return view('admin.course_levels.serial',compact('courses'));
    }

    public function course_levels_serial(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        foreach ($request->parent as $key => $value) {
            $key++;
            $status = CourseLevel::find($value);
            $status->serial_count = $key;
            $status->update();
        }
        return redirect()->action('Admin\CourseLevelController@serial')->with('success','Successfully Updated!');
    }
}
