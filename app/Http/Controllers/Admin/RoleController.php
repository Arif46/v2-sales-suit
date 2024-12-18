<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role; 
use DB;
use Auth;

class RoleController extends Controller
{
     
    public function __construct()
    {
        $this->middleware('admin');
    }
     
    public function index()
    { 
        $roles = Role::where('guard_name','admin')->orderBy('name','ASC')->get();
        return view('admin.roles.list',compact('roles'));
    }

     
    public function create_role(Request $request)
    {  
         
        $data = array();
        $parent_permissions = Permission::where('guard_name', 'admin')->where('parent_id', 0)->get();
        foreach ($parent_permissions as $key => $parent) {
            $childs = Permission::where('guard_name', 'admin')->where('parent_id', $parent->id)->get();
            $data[] = array(
                'parent' => $parent,
                'childs' => $childs,
            );
        }
        return view('admin.roles.add',compact('data'));
    }

     
    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required'
        ]);

        $role = new Role;
        $role->name = $request->name;
        $role->guard_name = $request->guard;
        $role->save(); 

        foreach ($request->input('permissions') as $key => $value) {
            $role->givePermissionTo($value);
        }
        
        return redirect()->action('Admin\RoleController@index')->with('success','Successfully Created!');
    }

     
    public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id')->toArray();
        $data = array();
        $parent_permissions = Permission::where('guard_name', 'admin')->where('parent_id', 0)->whereIn('id',$rolePermissions)->get();
        foreach ($parent_permissions as $key => $parent) {
            $childs = Permission::where('guard_name', 'admin')->where('parent_id', $parent->id)->whereIn('id',$rolePermissions)->get();
            $data[] = array(
                'parent' => $parent,
                'childs' => $childs,
            );
        }

        return view('admin.roles.view',compact('role','data'));
    }

     
    public function edit($id)
    {
        $role = Role::find($id);
        $data = array();
        $parent_permissions = Permission::where('guard_name', $role->guard_name)->where('parent_id', 0)->get();
        foreach ($parent_permissions as $key => $parent) {
            $childs = Permission::where('guard_name', $role->guard_name)->where('parent_id', $parent->id)->get();
            $data[] = array(
                'parent' => $parent,
                'childs' => $childs,
            );
        } 

        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')->toArray();

        return view('admin.roles.edit',compact('role','data','rolePermissions'));
    }

    
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name' => 'required'
        ]);
        $role = Role::find($id);
        $role->name = $request->name;
        $role->update(); 

        DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)->delete();

        foreach ($request->input('permissions') as $key => $value) {
            $role->givePermissionTo($value);
        } 

        return redirect()->action('Admin\RoleController@index')->with('success','Successfully Updated!');
    }

    
    public function destroy($id)
    {
        $role = Role::find($id);
        Role::whereId($id)->delete(); 
        DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)->delete();
        return redirect()->action('Admin\RoleController@index')->with('success','Successfully Deleted!');
    }

    private function syncUserRoles($role_id){
        $applyuser = Auth::guard('applyuser')->user();
        $users = Applyuser::where(['company_id'=>$applyuser->company_id])->get();

        foreach ($users as $key => $user) {
            if($user->roles->first()->id == $role_id){
                $user->syncRoles($role_id);
                if($user->extra_permission != null){
                    foreach (json_decode($user->extra_permission, true) as $key => $value) {
                        $user->givePermissionTo($value);
                    }
                }
            }
        }

        return true;
    } 
 
}
