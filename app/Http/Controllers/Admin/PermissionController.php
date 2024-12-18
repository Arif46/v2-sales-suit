<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Admin;
use App\Models\CrudOperation;
use Auth;
use Session;

class PermissionController extends Controller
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
        $permissions = Permission::orderBy('name','ASC')->get();
        $roles=model('Role')::get();
        return view('admin.permissions.list',compact('permissions', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parent = Permission::where('guard_name', 'admin')->where('parent_id',0)->orderBy('name','ASC')->get();
        return view('admin.permissions.add',compact('parent'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request){

        $this->validate($request,[
            'name' => 'required|unique:permissions,name'
        ]);
        $permission = new Permission;
        $permission->name = $request->name;
        if ($request->parent !="") {
        $permission->parent_id = $request->parent;
        }
        $permission->guard_name = 'agent';
        $permission->save();

        /*
        $super_admins=model('Agent')::where('primary', 1)->get();

        foreach($super_admins as $super_admin){
            $super_admin->givePermissionTo($permission->id);
        }
        */

        //$role=model('Role')::where('name', 'Super Admin')->first();
        //$role->givePermissionTo($permission);

        $operation = new CrudOperation;
        $operation->module_type = 'Permission';
        $operation->action_type = 'insert';
        $operation->module_id = $permission->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->back()->with('success','Successfully Created!');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $permission = Permission::with(['parent'])->find($id);
        return view('admin.permissions.view',compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $permission = Permission::find($id);
        $parent = Permission::where('guard_name', 'admin')->where('parent_id',0)->orderBy('name','ASC')->get();
        return view('agent.permissions.edit',compact('permission','parent'));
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
        $this->validate($request,[
            'name' => 'required'
        ]);
        $permission = Permission::find($id);
        $permission->name = $request->name;
        if ($request->parent !="") {
        $permission->parent_id = $request->parent;
        }
        $permission->update();

        $role=model('Role')::where('name', 'Super Admin')->first();
        $role->givePermissionTo($permission);

        $operation = new CrudOperation;
        $operation->module_type = 'Permission';
        $operation->action_type = 'update';
        $operation->module_id = $permission->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Agent\PermissionController@index')->with('success','Successfully Updated!');
    }

    /** Permission Status update **/

        public function statusUpdate($id){

        $permission = Permission::find($id);

        if($permission->status == 0){
            $permission->status = 1;
            $status = 'published';
        }else{
            $permission->status = 0;
            $status = 'unpublished';
        }
        $permission->update();

        $operation = new CrudOperation;
        $operation->module_type = 'Permission';
        $operation->action_type = $status;
        $operation->module_id = $permission->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $permission = Permission::find($id); 
        
        $operation = new CrudOperation;
        $operation->module_type = 'Permission';
        $operation->action_type = 'delete';
        $operation->module_id = $permission->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Permission::whereId($id)->delete();
        return redirect()->action('Admin\PermissionController@index')->with('success','Successfully Deleted!');
    }

    public function default_permissions(){

        $data=[
            'roles'=>model('Role')::where([
                'guard_name'=>'agent'
            ])->where('company_id',0)->orderBy('name','ASC')->get()
        ];

        return view('admin.default_permissions.default_permissions', $data);

    }


    public function new_permission(){  
        $permissions = model('Permission')::orderBy('name','ASC')->get();
        return view('admin.new_permission.list',compact('permissions'));  
    }


    public function parent_permission(Request $request){

        $parent_permission = model('Permission')::where(
                'guard_name',$request->guard_name_id
            )->where(
                'parent_id',0
            )->orderBy('name')->select('id','name')->get();

        return [
            'msg'=>'Parent Permission ',
            'data'=>[
                'parent_permission'=>$parent_permission
            ]
        ];
    }


    public function destroyParentPermission($id)
    {
        $admin = Auth::guard('admin')->user();
        $permission = Permission::find($id);  

        $operation= new \App\Models\AdminCrudOperation;
        $operation->module_type  ='Permission';
        $operation->creator_type ='admin'; 
        $operation->action_type  ='delete';
        $operation->module_id    = $permission->id; 
        $operation->user_id      = $admin->id;
        $operation->save();

        Permission::whereId($id)->delete();

        return redirect()->action('Admin\PermissionController@new_permission')->with('success','Successfully Deleted!');
    }



 

}
