<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Admin;
use App\Models\CrudOperation;
use Auth;
use Session;

class LevelController extends Controller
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
        $approved = Level::where('status', 1)->orderBy('id','desc')->get();
        $pending = Level::where('status', 0)->orderBy('id','desc')->get();
        return view('admin.levels.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.levels.add');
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

        $level = new Level;
        $level->name = $request->name;
        $level->short_name = $request->short_name;
        $level->added_by_type = 'App\Models\Admin';
        $level->added_by_id = $admin->id;
        $level->save();

        $operation = new CrudOperation;
        $operation->module_type = 'levels';
        $operation->action_type = 'insert';
        $operation->module_id = $level->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\LevelController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $level = Level::with(['added_by','status_by','updated_by'])->find($id);
        return view('admin.levels.view',compact('level'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $level = Level::find($id);
        return view('admin.levels.edit',compact('level'));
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

        $level = Level::find($id);
        $level->name = $request->name;
        $level->short_name = $request->short_name;
        $level->updated_by_type = 'App\Models\Admin';
        $level->updated_by_id = $admin->id;
        $level->update();

        $operation = new CrudOperation;
        $operation->module_type = 'levels';
        $operation->action_type = 'update';
        $operation->module_id = $level->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\LevelController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $level = Level::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'levels';
        $operation->action_type = 'delete';
        $operation->module_id = $level->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Level::whereId($id)->delete();
        return redirect()->action('Admin\LevelController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $level = Level::find($id);
        $level->status_by_type = 'App\Models\Admin';
        $level->status_by_id = $admin->id;

        if($level->status == 0){
            $level->status = 1;
            $status = 'published';
        }else{
            $level->status = 0;
            $status = 'unpublished';
        }
        $level->update();

        $operation = new CrudOperation;
        $operation->module_type = 'levels';
        $operation->action_type = $status;
        $operation->module_id = $level->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
