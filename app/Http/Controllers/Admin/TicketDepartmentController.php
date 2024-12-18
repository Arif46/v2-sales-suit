<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TicketDepartment;
use Auth;

class TicketDepartmentController extends Controller
{

    public function __construct()
    {
        $this->middleware('admin');
    }
     
    public function index()
    { 
         $departmentList = TicketDepartment::paginate(10); 
         return view('admin.department.list',compact('departmentList'));
    }

   
    public function create()
    {
        return view('admin.department.add');
    }

    
    public function store(Request $request)
    {

        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'department' => 'required'
        ]);

        $input = $request->all(); 

         try {
            TicketDepartment::create($input);
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/department')->with('success', 'Department Inserted Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/department')->with('error', 'Department is Found Duplicate');
        }
        else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

    
    public function show($id)
    {
        //
    }

     
    public function edit($id)
    {
        $editDepartment = TicketDepartment::FindOrFail($id);
        return view ('admin.department.edit', compact('editDepartment'));
    }

   
    public function update(Request $request, $id)
    {
         $agent = Auth::guard('admin')->user();
         $dataUpdate = TicketDepartment::FindOrFail($id);

        try {
            $dataUpdate->update($request->all());
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/department')->with('success', 'Department Update Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/department')->with('error', 'Department is Found Duplicate');
        }
        else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

    
    public function destroy($id)
    {
         $agent = Auth::guard('admin')->user();
         $deleteData = TicketDepartment::FindOrFail($id);  
         $deleteData->delete();

         return redirect()->action('Admin\TicketDepartmentController@index')->with('success','Successfully Deleted!');
    }

     public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $products = TicketDepartment::find($id); 

        if($products->status == 0){
            $products->status = 1;
            $status = 'published';
        }else{
            $products->status = 0;
            $status = 'unpublished';
        }
        $products->update();

        
    }
}
