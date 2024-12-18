<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Permission;
use App\Models\PackagePermission;
use App\Models\Admin;
use App\Models\CrudOperation;
use Auth;
use Session;

class PackageController extends Controller{

    public function __construct(){

        $this->middleware('admin');

    }

    public function index(){

        $packages = Package::orderBy('id','desc')->get();
        return view('admin.packages.list',compact('packages'));

    }


    public function create(){
        $permissions = Permission::where('parent_id', 0)->where('status', 1)->where('guard_name','agent')->get();
        return view('admin.packages.add', compact('permissions'));
    }


    public function store(Request $request){

        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required',
            'price' => 'required|numeric',
            'semi_annually_discount'=>'nullable|numeric',
            'annually_discount'=>'nullable|numeric',
            'per_user_price' => 'required|numeric',
            'num_of_office' => 'nullable|numeric',
            'num_of_user' => 'required|numeric',
            'num_of_leads' => 'nullable|numeric',
            'num_of_email' => 'required|numeric',
            'num_of_storage' => 'required|numeric',
            'features' => 'required'
        ]);

        $package = new Package;
        $package->name = $request->name;
        $package->price = $request->price??0;
        $package->semi_annually_discount = $request->semi_annually_discount??0;
        $package->annually_discount = $request->annually_discount??0;
        $package->per_user_price = $request->per_user_price??0;
        $package->num_of_office = $request->num_of_office??0;
        $package->num_of_user = $request->num_of_user??0;
        $package->num_of_leads = $request->num_of_leads??0;
        $package->num_of_email = $request->num_of_email??0;
        $package->num_of_storage = $request->num_of_storage??0;
        $package->added_by = $admin->id;
        $package->save();

        foreach ($request->features as $key => $value) {
            $pp = new PackagePermission;
            $pp->package_id = $package->id;
            $pp->permission_id = $value;
            $pp->save();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'packages';
        $operation->action_type = 'insert';
        $operation->module_id = $package->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\PackageController@index')->with('success','Successfully Created!');
    }

    public function show($id){

        $package = Package::with(['added_by_data','status_by_data','updated_by_data'])->find($id);
        return view('admin.packages.view',compact('package'));

    }

    public function edit($id){

        $package = Package::find($id);
        $permissions = Permission::where('parent_id', 0)->where('status', 1)->where('guard_name','agent')->get();
        $selected = $package->package_permissions->pluck('permission_id')->toArray();
        return view('admin.packages.edit',compact('package','permissions','selected'));

    }

    public function update(Request $request, $id){

        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required',
            'price' => 'required|numeric',
            'semi_annually_discount'=>'nullable|numeric',
            'annually_discount'=>'nullable|numeric',
            'per_user_price' => 'required|numeric',
            'num_of_office' => 'nullable|numeric',
            'num_of_user' => 'required|numeric',
            'num_of_leads' => 'nullable|numeric',
            'num_of_email' => 'required|numeric',
            'num_of_storage' => 'required|numeric',
            'features' => 'required'
        ]);

        $package = Package::find($id);
        $package->name = $request->name;
        $package->price = $request->price??0;
        $package->semi_annually_discount = $request->semi_annually_discount??0;
        $package->annually_discount = $request->annually_discount??0;
        $package->per_user_price = $request->per_user_price??0;
        $package->num_of_office = $request->num_of_office??0;
        $package->num_of_user = $request->num_of_user??0;
        $package->num_of_leads = $request->num_of_leads??0;
        $package->num_of_email = $request->num_of_email??0;
        $package->num_of_storage = $request->num_of_storage??0;
        $package->updated_by = $admin->id;
        $package->update();

        $packagePermission = PackagePermission::where('package_id', $id)->delete();

        foreach ($request->features as $key => $value) {
            $pp = new PackagePermission;
            $pp->package_id = $package->id;
            $pp->permission_id = $value;
            $pp->save();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'packages';
        $operation->action_type = 'update';
        $operation->module_id = $package->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\PackageController@index')->with('success','Successfully Updated!');

    }

    public function destroy($id){

        $packagePermission = PackagePermission::where('package_id', $id)->delete();
        $package = Package::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'packages';
        $operation->action_type = 'delete';
        $operation->module_id = $package->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Package::whereId($id)->delete();
        return redirect()->action('Admin\PackageController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id){

        $admin = Auth::guard('admin')->user();
        $package = Package::find($id);
        $package->status_by = $admin->id;

        if($package->status == 0){
            $package->status = 1;
            $status = 'published';
        }else{
            $package->status = 0;
            $status = 'unpublished';
        }
        $package->update();

        $operation = new CrudOperation;
        $operation->module_type = 'packages';
        $operation->action_type = $status;
        $operation->module_id = $package->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
        
    }

    public function package_addons(){

        $data=[
            'package_addons'=>model('PackageAddon')::get()
        ];

        return view('admin.packages.package_addons', $data);

    }

    public function package_addon_delete(\App\Models\PackageAddon $package_addon){

        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'package_addon';
        $operation->action_type = 'delete';
        $operation->module_id = $package_addon->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        $package_addon->delete();

        return back()->with('success','Successfully Deleted!');

    }

}


