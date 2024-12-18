<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TkTag;
use Auth;

class TicketTagsController extends Controller
{
    
    public function index()
    {
         $tagsList = TkTag::orderBy('title','ASC')->paginate(10); 
         return view('admin.ticket_tags.list',compact('tagsList'));
    }

     
    public function create()
    {
       return view('admin.ticket_tags.add');
    }

    
    public function store(Request $request)
    {

        //dd($request->all());
         
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'title' => 'required'
        ]);

        $data =new TkTag;
        $data->title =$request->title;  
        $data->created_by =$admin->id; 
        $data->save(); 

        return redirect()->action('Admin\TicketTagsController@index')->with('success','Successfully Added!');  
    }

    
    public function show($id)
    {
        //
    }

    
    public function edit($id)
    {
        $editTags = TkTag::FindOrFail($id);
        return view ('admin.ticket_tags.edit', compact('editTags'));
    }

     
    public function update(Request $request, $id)
    {
         $agent = Auth::guard('admin')->user();
         $dataUpdate = TkTag::FindOrFail($id);

        try {

            $dataUpdate->title =$request->title;  
            $dataUpdate->updated_by =$admin->id; 
            $dataUpdate->update(); 
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/ticket-tags')->with('success', 'Tag Update Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/ticket-tags')->with('error', 'Tag is Found Duplicate');
        }
        else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

    
    public function destroy($id)
    {
         $agent = Auth::guard('admin')->user();
         $deleteData = TkTag::FindOrFail($id);  
         $deleteData->delete();

         return redirect()->action('Admin\TicketTagsController@index')->with('success','Successfully Deleted!');
    }
     
}
