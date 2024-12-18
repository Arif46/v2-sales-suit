<?php

namespace App\Http\Controllers\Admin;   
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\VisaType; 
use Auth; 

class VisaTypeController extends Controller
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
        $visa_types = VisaType::with(['country'])->orderBy('id','desc')->get();
        return view('admin.visa_types.list',compact('visa_types'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user(); 
        $countries = Country::orderBy('name','ASC')->get();
        return view('admin.visa_types.add', compact('countries'));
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
            'country_id' => 'required',
            'name' => 'required'
        ]);

        $visa_type = new VisaType;
        $visa_type->name = $request->name;
        $visa_type->country_id = $request->country_id; 
        $visa_type->added_by = $admin->id;
        $visa_type->save();
 
        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='visa_types';
        $operation->summary     ='create visa types';
        $operation->action_type ='add';
        $operation->module_id   = $visa_type->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\VisaTypeController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $visa_type = VisaType::with(['added_by_data','status_by_data','updated_by_data','country'])->find($id);
        return view('admin.visa_types.view',compact('visa_type'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $visa_type = VisaType::find($id); 
        $countries = Country::orderBy('name','ASC')->get();
        return view('admin.visa_types.edit',compact('visa_type','countries'));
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
            'country_id' => 'required',
            'name' => 'required'
        ]);

        $visa_type = VisaType::find($id);
        $visa_type->name = $request->name;
        $visa_type->updated_by = $admin->id;
        $visa_type->country_id = $request->country_id;
        $visa_type->update(); 
         
        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='visa_types';
        $operation->summary     ='update visa types';
        $operation->action_type ='update';
        $operation->module_id   = $visa_type->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\VisaTypeController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $visa_type = VisaType::find($id);
        $admin = Auth::guard('admin')->user(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='visa_types';
        $operation->summary     ='delete visa types';
        $operation->action_type ='delete';
        $operation->module_id   = $visa_type->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        VisaType::whereId($id)->delete();
        return redirect()->action('Admin\VisaTypeController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $visa_type = VisaType::find($id);
        $visa_type->status_by = $admin->id;

        if($visa_type->status == 0){
            $visa_type->status = 1;
            $status = 'published';
        }else{
            $visa_type->status = 0;
            $status = 'unpublished';
        }
        $visa_type->update(); 

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='visa_types';
        $operation->summary     ='change status visa types';
        $operation->action_type = $status;
        $operation->module_id   = $visa_type->id; 
        $operation->user_id     = $admin->id;
        $operation->save();
    }
}
