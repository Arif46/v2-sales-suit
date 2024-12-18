<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentRequirementController extends Controller{

    public function __construct(){

        $this->middleware('admin');

    }

    public function index(){

        $data['student_requirements']=model('StudentRequirement')::orderBy('name','ASC')->get();

        return view('admin.student_requirements.index', $data);
        
    }


    public function create(){

        return view('admin.student_requirements.create');
        
    }

    public function store(Request $request){

        $admin=auth()->guard('admin')->user();

        $request->validate([
            'name'=>'Required'
        ]);

        $student_requirements=model('StudentRequirement')::create([
            'name'=>$request->name,
            'status'=>1,
            'short_name'=>$request->short_name,
            'creator_id'=>$admin->id,
        ]);

        return redirect()->route(
            'admin.student_requirements.index'
        )->with(
            'success', 'Remarks created successfully!.'
        );
        
    }

    public function show($id){
        
    }


    public function edit(\App\Models\StudentRequirement $student_requirements){

        $data=[
            'student_requirements'=>$student_requirements
        ];

        return view('admin.student_requirements.edit', $data);
        
    }

    public function update(Request $request, \App\Models\StudentRequirement $student_requirements){

        $request->validate([
            'name'=>'Required',
            'short_name'=>'Required'
        ]);

        $student_requirements->fill(['name'=>$request->name]);
        $student_requirements->fill(['short_name'=>$request->short_name]);

        $student_requirements->save();

        return redirect()->route(
            'admin.student_requirements.index'
        )->with(
            'success', 'Document updated successfully!.'
        );
        
    }

    public function destroy(\App\Models\StudentRequirement $student_requirements){

        $student_requirements->delete();

        return back()->with(
            'success', 'Remarks deleted successfully!.'
        );
        
    }

    public function update_status(\App\Models\StudentRequirement $student_requirements){

        $admin=auth()->guard('admin')->user();
       // dd($student_requirements->id);


        if($student_requirements->status==0){

            $student_requirements->status=1;

        }else{

            $student_requirements->status=0;

        }

        $student_requirements->update();

        return ['msg'=> 'Status updated successfully!'];

    }

}
