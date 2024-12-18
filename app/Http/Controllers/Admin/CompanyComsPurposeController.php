<?php

namespace App\Http\Controllers\Admin;

use App\Models\CompanyComsPurpose;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CrudOperation;
use Auth;
use Session;

class CompanyComsPurposeController extends Controller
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
        $comsPurpose = CompanyComsPurpose::orderBy('id','desc')->get();
        return view('admin.comsPurpose.list',compact('comsPurpose'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.comsPurpose.add');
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

        $comsPurpose = new CompanyComsPurpose;
        $comsPurpose->name = $request->name;
        $comsPurpose->added_by = $admin->id;
        $comsPurpose->save();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminComsPurpose';
        $operation->action_type = 'insert';
        $operation->module_id = $comsPurpose->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CompanyComsPurposeController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $comsPurpose = CompanyComsPurpose::with(['added_by_data','status_by_data','updated_by_data'])->find($id);
        return view('admin.comsPurpose.view',compact('comsPurpose'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $comsPurpose = CompanyComsPurpose::find($id);
        return view('admin.comsPurpose.edit',compact('comsPurpose'));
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

        $comsPurpose = CompanyComsPurpose::find($id);
        $comsPurpose->name = $request->name;
        $comsPurpose->updated_by = $admin->id;
        $comsPurpose->update();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminComsPurpose';
        $operation->action_type = 'update';
        $operation->module_id = $comsPurpose->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CompanyComsPurposeController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $comsPurpose = CompanyComsPurpose::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminComsPurpose';
        $operation->action_type = 'delete';
        $operation->module_id = $comsPurpose->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        CompanyComsPurpose::whereId($id)->delete();
        
        return redirect()->action('Admin\CompanyComsPurposeController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $comsPurpose = CompanyComsPurpose::find($id);
        $comsPurpose->status_by = $admin->id;

        if($comsPurpose->status == 0){
            $comsPurpose->status = 1;
            $status = 'published';
        }else{
            $comsPurpose->status = 0;
            $status = 'unpublished';
        }
        $comsPurpose->update();

        $operation = new CrudOperation;
        $operation->module_type = 'AdminComsPurpose';
        $operation->action_type = $status;
        $operation->module_id = $comsPurpose->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
