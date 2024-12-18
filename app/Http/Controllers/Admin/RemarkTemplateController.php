<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RemarkTemplateController extends Controller{

    public function __construct(){

        $this->middleware('admin');

    }

    public function index(){

        $data['remark_templates']=model('RemarkTemplate')::orderBy('id','desc')->get();

        return view('admin.remark_template.index', $data);
        
    }


    public function create(){

        return view('admin.remark_template.create');
        
    }

    public function store(Request $request){

        $admin=auth()->guard('admin')->user();

        $request->validate([
            'remarks'=>'Required'
        ]);

        $remark_template=model('RemarkTemplate')::create([
            'remarks'=>$request->remarks,
            'status'=>1,
            'created_by'=>$admin->id,
        ]);

        return redirect()->route(
            'admin.remark_template.index'
        )->with(
            'success', 'Remarks created successfully!.'
        );
        
    }

    public function show($id){
        
    }


    public function edit(\App\Models\RemarkTemplate $remark_template){

        $data=[
            'remark_template'=>$remark_template
        ];

        return view('admin.remark_template.edit', $data);
        
    }

    public function update(Request $request, \App\Models\RemarkTemplate $remark_template){

        $request->validate([
            'remarks'=>'Required'
        ]);

        $remark_template->fill(['remarks'=>$request->remarks]);
        $remark_template->save();

        return redirect()->route(
            'admin.remark_template.index'
        )->with(
            'success', 'Remarks updated successfully!.'
        );
        
    }

    public function destroy(\App\Models\RemarkTemplate $remark_template){

        $remark_template->delete();

        return back()->with(
            'success', 'Remarks deleted successfully!.'
        );
        
    }

    public function update_status(\App\Models\RemarkTemplate $remark_template){

        $admin=auth()->guard('admin')->user();

        if($remark_template->status==0){

            $remark_template->status=1;

        }else{

            $remark_template->status=0;

        }

        $remark_template->update();

    }

}
