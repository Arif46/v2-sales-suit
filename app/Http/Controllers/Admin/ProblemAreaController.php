<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProblemArea;
use App\Models\AdminCrudOperation;
use Auth;

class ProblemAreaController extends Controller
{
    public function __construct(){

        $this->middleware('admin');

    }
     
    public function index()
    {
        $problem_area = ProblemArea::orderBy('serial','ASC')->paginate(25);
        return view('admin.problem_area.list',compact('problem_area'));
    }

     
    public function create(Request $request)
    { 
        $parents = ProblemArea::where(
                        'parent_id',0
                    )->where(
                        'module','crm'
                    )->orderBy('serial','ASC')->select('id','area')->get();
                    
        return view('admin.problem_area.add',compact('parents'));
    }

    
    public function store(Request $request)
    {

        $admin = Auth::guard('admin')->user();
        $this->validate(request(), [
            'module'=> 'required', 
            'area' => 'required' 
        ]);
        
        $problem_area = new ProblemArea();
        $problem_area->module       = $request->module;
        $problem_area->area         = $request->area;

        if($request->parent_id){ 
            $problem_area->parent_id = $request->parent_id; 
        }else{
           $problem_area->parent_id = 0; 
        }
        $problem_area->serial      = $request->serial;
        $problem_area->created_by  = $admin->id; 
        $problem_area->save();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Problem Area'; 
        $operation->action_type ='create';
        $operation->module_id   = $problem_area->id; 
        $operation->user_id     = $admin->id;
        $operation->save();
        
       return redirect()->action('Admin\ProblemAreaController@index')->with('success','Successfully Added!');
    }

    
    public function show($id)
    {
        //
    }

     
    public function edit($id)
    {
        $editProblemArea = ProblemArea::find($id);
        $parents = ProblemArea::where(
                    'parent_id',0
                    )->where(
                        'module',$editProblemArea->module
                    )->orderBy('serial','ASC')->get();

        return view('admin.problem_area.edit',compact('editProblemArea','parents'));
    }

   
    public function update(Request $request, $id)
    {

        $admin = Auth::guard('admin')->user();
        $this->validate(request(), [
            'module'=> 'required',
            'area' => 'required' 
        ]);

        $data = ProblemArea::find($id); 
        $data->module     = $request->module;
        $data->area       = $request->area;

        if($request->parent_id){ 
            $data->parent_id = $request->parent_id; 
        }else{
           $data->parent_id = 0; 
        }
        $data->serial     = $request->serial;
        $data->updated_by = $admin->id; 
        $data->update();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Problem Area'; 
        $operation->action_type ='update';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\ProblemAreaController@index')->with('success','Successfully Updated!');

    }

     
    public function destroy($id)
    {
        
        $data = ProblemArea::whereId($id)->delete();

        $operation=new \App\Models\AdminCrudOperation;
        $operation->module_type ='Problem Area'; 
        $operation->action_type ='delete';
        $operation->module_id   = $data->id; 
        $operation->user_id     = $admin->id;
        $operation->save();

        return redirect()->action('Admin\ProblemAreaController@index')->with('success','Successfully Deleted!');
    }


    public function module_wise_parent_problem_area(Request $request){

        $problem_area = ProblemArea::where(
                'module',$request->module_id
            )->where(
                'parent_id',0
            )->orderBy('area')->select('id','area')->get();

        return [
            'msg'=>'Parent Area ',
            'data'=>[
                'problem_area'=>$problem_area
            ]
        ];
    }
}
