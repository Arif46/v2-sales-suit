<?php

namespace App\Http\Controllers\Admin;

use App\Models\TaskCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\Agent;
use App\Models\CrudOperation;
use Auth;
use Session;

class TaskCategoryController extends Controller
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
        $agent = Auth::guard('admin')->user();
        $taskcategory = TaskCategory::orderBy('id','desc')->get();
        return view('admin.taskcategory.list',compact('taskcategory'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.taskcategory.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $agent = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required'
        ]);

        $taskcategory = new TaskCategory;
        $taskcategory->name = $request->name;
        $taskcategory->tasktime = $request->tasktime;
        //$taskcategory->company_id = $agent->company_id;
        $taskcategory->added_by = $agent->id;

        $taskcategory->save();

        if($request->logo !=''){
        $destinationPath =   public_path('/uploads/taskcategory/logo');
        $file = $request->logo;
        $ext = $request->logo->getClientOriginalExtension();
        $fileName = $taskcategory->id.'.'.$ext;
        if(file_exists($destinationPath.'/'.$fileName)){
            @unlink($destinationPath.'/'.$fileName);
        }
        $file->move($destinationPath, $fileName);
        $taskcategory->logo = $fileName;
        $taskcategory->update();

    }






        $operation = new CrudOperation;
        $operation->module_type = 'taskcategory';
        $operation->action_type = 'insert';
        $operation->module_id = $taskcategory->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\TaskCategoryController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $taskcategory = TaskCategory::with(['added_by_data','status_by_data','updated_by_data'])->find($id);
        return view('admin.taskcategory.view',compact('taskcategory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $taskcategory = TaskCategory::find($id);
        return view('admin.taskcategory.edit',compact('taskcategory'));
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
        $agent = Auth::guard('admin')->user();

        $this->validate($request,[
            'name' => 'required'
        ]);

        $taskcategory = TaskCategory::find($id);
        $taskcategory->name = $request->name;
        $taskcategory->tasktime = $request->tasktime;
        $taskcategory->updated_by = $agent->id;


        if($request->logo !=''){
            $destinationPath =   public_path('/uploads/taskcategory/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = $taskcategory->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $taskcategory->logo = $fileName;
        }


        $taskcategory->update();

        $operation = new CrudOperation;
        $operation->module_type = 'taskcategory';
        $operation->action_type = 'update';
        $operation->module_id = $taskcategory->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\TaskCategoryController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $taskcategory = TaskCategory::find($id);
        $agent = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'taskcategory';
        $operation->action_type = 'delete';
        $operation->module_id = $taskcategory->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        TaskCategory::whereId($id)->delete();
        
        return redirect()->action('Admin\TaskCategoryController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $agent = Auth::guard('admin')->user();
        $taskcategory = TaskCategory::find($id);
        $taskcategory->status_by = $agent->id;

        if($taskcategory->status == 0){
            $taskcategory->status = 1;
            $status = 'published';
        }else{
            $taskcategory->status = 0;
            $status = 'unpublished';
        }
        $taskcategory->update();

        $operation = new CrudOperation;
        $operation->module_type = 'taskcategory';
        $operation->action_type = $status;
        $operation->module_id = $taskcategory->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
