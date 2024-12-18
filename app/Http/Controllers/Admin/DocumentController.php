<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Country;
use App\Models\Level;
use App\Models\Admin;
use App\Models\CrudOperation;
use Auth;
use Session;

class DocumentController extends Controller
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
        $approved = Document::with(['country','level'])->where('status', 1)->orderBy('id','desc')->get();
        $pending = Document::with(['country','level'])->where('status', 0)->orderBy('id','desc')->get();
        return view('admin.documents.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        $levels = Level::where('status', 1)->get();
        return view('admin.documents.add',compact('countries','levels'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'country_id' => 'required',
            'level_id' => 'required',
            'document_list' => 'required',
            'short_code' => 'required'
        ]);

        
        $document = new Document;
        if($request->check == 0){
            $document = new Document;
        }else{
            $document = Document::find($request->id);
        }
        $document->country_id = $request->country_id;
        $document->level_id = $request->level_id;
        foreach($request->document_list as $key=>$value){
            $list_array[] = array(
                'title' => $value,
                'code'  => $request->short_code[$key]
            );
        }
        $document->document_list = json_encode($list_array,true);
        if($request->check == 0){
            $document->added_by_type = 'App\Models\Admin';
            $document->added_by_id = $admin->id;
            $document->save();
        }else{
            $document->updated_by_type = 'App\Models\Admin';
            $document->updated_by_id = $admin->id;
            $document->update();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'documents';
        if($request->check == 0){
            $operation->action_type = 'insert';
        }else{
            $operation->action_type = 'update';
        }
        $operation->module_id = $document->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\DocumentController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $document = Document::with(['added_by','status_by','updated_by','country','level'])->find($id);
        return view('admin.documents.view',compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $document = Document::with(['level'])->find($id);
        $countries = Country::where('status', 1)->get();
        $levels = Level::where('status', 1)->get();
        return view('admin.documents.edit',compact('document','countries','levels'));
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
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'country_id' => 'required',
            'level_id' => 'required',
            'document_list' => 'required',
            'short_code' => 'required'
        ]);

        $document = Document::find($id);
        $document->country_id = $request->country_id;
        $document->level_id = $request->level_id;
        foreach($request->document_list as $key=>$value){
            $list_array[] = array(
                'title' => $value,
                'code'  => $request->short_code[$key]
            );
        }
        $document->document_list = json_encode($list_array,true);
        $document->updated_by_type = 'App\Models\Admin';
        $document->updated_by_id = $admin->id;
        $document->update();

        $operation = new CrudOperation;
        $operation->module_type = 'documents';
        $operation->action_type = 'update';
        $operation->module_id = $document->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\DocumentController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $document = Document::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'documents';
        $operation->action_type = 'delete';
        $operation->module_id = $document->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Document::whereId($id)->delete();
        return redirect()->action('Admin\DocumentController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $document = Document::find($id);
        $document->status_by_type = 'App\Models\Admin';
        $document->status_by_id = $admin->id;

        if($document->status == 0){
            $document->status = 1;
            $status = 'published';
        }else{
            $document->status = 0;
            $status = 'unpublished';
        }
        $document->update();

        $operation = new CrudOperation;
        $operation->module_type = 'documents';
        $operation->action_type = $status;
        $operation->module_id = $document->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }

    public function list_input($country_id, $level_id)
    {
        $document = Document::where('country_id',$country_id)->where('level_id',$level_id)->get();
        if(count($document) > 0){
            $check = 1;
            $id = $document[0]->id;
            $list = $document[0]->document_list;
            return view('admin.documents.input',compact('check','list','id'));
        }else{
            $check = 0;
            return view('admin.documents.input',compact('check')); 
        }
    }
}
