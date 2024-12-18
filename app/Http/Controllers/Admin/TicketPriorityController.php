<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TicketPriority;
use Auth;

class TicketPriorityController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
     
    public function index()
    { 
        $priorityList = TicketPriority::paginate(10);  
         return view('admin.ticket_priority.list',compact('priorityList'));
    }

    
    public function create()
    {
         return view('admin.ticket_priority.add');
    }

    
    public function store(Request $request)
    {

        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required'
        ]);

        $input = $request->all(); 

         try {
            TicketPriority::create($input);
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/ticket-priority')->with('success', 'Ticket Priority Inserted Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/ticket-priority')->with('error', 'Ticket Priority is Found Duplicate');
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
        $editPriority = TicketPriority::FindOrFail($id);
        return view ('admin.ticket_priority.edit', compact('editPriority'));
    }

     
    public function update(Request $request, $id)
    {
         $agent = Auth::guard('admin')->user();
         $dataUpdate = TicketPriority::FindOrFail($id);

        try {
            $dataUpdate->update($request->all());
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/ticket-priority')->with('success', 'Ticket Priority Update Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/ticket-priority')->with('error', 'icket Priority is Found Duplicate');
        }
        else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

   
    public function destroy($id)
    {
         $agent = Auth::guard('admin')->user();
         $deleteData = TicketPriority::FindOrFail($id);  
         $deleteData->delete();

         return redirect()->action('Admin\TicketPriorityController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $priority = TicketPriority::find($id); 

        if($priority->status == 0){
            $priority->status = 1;
            $status = 'published';
        }else{
            $priority->status = 0;
            $status = 'unpublished';
        }
        $priority->update();

        
    }
}
