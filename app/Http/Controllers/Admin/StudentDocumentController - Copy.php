<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentDocumentController extends Controller{

    public function __construct(){

        $this->middleware('admin');

    }

    public function index(){

        $data['document_list']=model('StudentRequirement')::orderBy('name','ASC')->get();

        return view('admin.student_documents.index', $data);
        
    }


    public function create(){

        return view('admin.student_documents.create');
        
    }

    public function store(Request $request){

        $admin=auth()->guard('admin')->user();

        $request->validate([
            'name'=>'Required'
        ]);

        $student_documents=model('StudentRequirement')::create([
            'name'=>$request->name,
            'status'=>1,
            'short_name'=>$request->short_name,
            'creator_id'=>$admin->id,
        ]);

        return redirect()->route(
            'admin.student_documents.index'
        )->with(
            'success', 'Remarks created successfully!.'
        );
        
    }

    public function show($id){
        
    }


    public function edit(\App\Models\StudentRequirement $student_documents){

        $data=[
            'student_documents'=>$student_documents
        ];

        return view('admin.student_documents.edit', $data);
        
    }

    public function update(Request $request, \App\Models\StudentRequirement $student_documents){

        $request->validate([
            'name'=>'Required',
            'short_name'=>'Required'
        ]);

        $student_documents->fill(['name'=>$request->name]);
        $student_documents->fill(['short_name'=>$request->short_name]);

        $student_documents->save();

        return redirect()->route(
            'admin.student_documents.index'
        )->with(
            'success', 'Document updated successfully!.'
        );
        
    }

    public function destroy(\App\Models\StudentRequirement $student_documents){

        $student_documents->delete();

        return back()->with(
            'success', 'Remarks deleted successfully!.'
        );
        
    }

    public function update_status(\App\Models\StudentRequirement $student_documents){

        $admin=auth()->guard('admin')->user();
       // dd($student_documents->id);


        if($student_documents->status==0){

            $student_documents->status=1;

        }else{

            $student_documents->status=0;

        }

        $student_documents->update();

        return ['msg'=> 'Status updated'];

    }

}
