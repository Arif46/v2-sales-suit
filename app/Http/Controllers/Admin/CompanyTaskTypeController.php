<?php

namespace App\Http\Controllers\Admin;

use App\Models\CompanyTaskType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CrudOperation;
use Auth;
use Session;

class CompanyTaskTypeController extends Controller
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
        $taskType = CompanyTaskType::orderBy('id','desc')->get();
        return view('admin.taskType.list',compact('taskType'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.taskType.add');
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

        $taskType = new CompanyTaskType;
        $taskType->name = $request->name;
        $taskType->added_by = $admin->id;
        $taskType->save();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminTaskType';
        $operation->action_type = 'insert';
        $operation->module_id = $taskType->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CompanyTaskTypeController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $taskType = CompanyTaskType::with(['added_by_data','status_by_data','updated_by_data'])->find($id);
        return view('admin.taskType.view',compact('taskType'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $taskType = CompanyTaskType::find($id);
        return view('admin.taskType.edit',compact('taskType'));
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

        $taskType = CompanyTaskType::find($id);
        $taskType->name = $request->name;
        $taskType->updated_by = $admin->id;
        $taskType->update();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminTaskType';
        $operation->action_type = 'update';
        $operation->module_id = $taskType->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CompanyTaskTypeController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $taskType = CompanyTaskType::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminTaskType';
        $operation->action_type = 'delete';
        $operation->module_id = $taskType->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        CompanyTaskType::whereId($id)->delete();
        
        return redirect()->action('Admin\CompanyTaskTypeController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $taskType = CompanyTaskType::find($id);
        $taskType->status_by = $admin->id;

        if($taskType->status == 0){
            $taskType->status = 1;
            $status = 'published';
        }else{
            $taskType->status = 0;
            $status = 'unpublished';
        }
        $taskType->update();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminTaskType';
        $operation->action_type = $status;
        $operation->module_id = $taskType->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
