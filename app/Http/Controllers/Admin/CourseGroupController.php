<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CourseGroup;
use App\Models\Admin;
use App\Models\CrudOperation;
use Auth;
use Session;

class CourseGroupController extends Controller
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
        $approved = CourseGroup::where('status', 1)->orderBy('id','desc')->get();
        $pending = CourseGroup::where('status', 0)->orderBy('id','desc')->get();
        return view('admin.course_groups.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.course_groups.add');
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

        $course_group = new CourseGroup;
        $course_group->name = $request->name;
        $course_group->short_name = $request->short_name;
        $course_group->added_by_type = 'App\Models\Admin';
        $course_group->added_by_id = $admin->id;
        $course_group->save();

        $operation = new CrudOperation;
        $operation->module_type = 'course_groups';
        $operation->action_type = 'insert';
        $operation->module_id = $course_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CourseGroupController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $course_group = CourseGroup::with(['added_by','status_by','updated_by'])->find($id);
        return view('admin.course_groups.view',compact('course_group'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course_group = CourseGroup::find($id);
        return view('admin.course_groups.edit',compact('course_group'));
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

        $course_group = CourseGroup::find($id);
        $course_group->name = $request->name;
        $course_group->short_name = $request->short_name;
        $course_group->updated_by_type = 'App\Models\Admin';
        $course_group->updated_by_id = $admin->id;
        $course_group->update();

        $operation = new CrudOperation;
        $operation->module_type = 'course_groups';
        $operation->action_type = 'update';
        $operation->module_id = $course_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CourseGroupController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $course_group = CourseGroup::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'course_groups';
        $operation->action_type = 'delete';
        $operation->module_id = $course_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        CourseGroup::whereId($id)->delete();
        return redirect()->action('Admin\CourseGroupController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $course_group = CourseGroup::find($id);
        $course_group->status_by_type = 'App\Models\Admin';
        $course_group->status_by_id = $admin->id;

        if($course_group->status == 0){
            $course_group->status = 1;
            $status = 'published';
        }else{
            $course_group->status = 0;
            $status = 'unpublished';
        }
        $course_group->update();

        $operation = new CrudOperation;
        $operation->module_type = 'course_groups';
        $operation->action_type = $status;
        $operation->module_id = $course_group->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
