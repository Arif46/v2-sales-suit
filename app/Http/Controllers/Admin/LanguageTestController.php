<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LanguageTest;
use App\Models\Admin;
use App\Models\CrudOperation;
use Auth;
use Session;

class LanguageTestController extends Controller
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
        $approved = LanguageTest::with(['parent_data'])->where('status', 1)->orderBy('id','desc')->get();
        $pending = LanguageTest::with(['parent_data'])->where('status', 0)->orderBy('id','desc')->get();
        return view('admin.language_tests.list',compact('approved','pending'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tests = LanguageTest::where('parent',0)->get();
        return view('admin.language_tests.add',compact('tests'));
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
            'name' => 'required',
            'type' => 'required',
            'parent' => 'required'
        ]);

        $language_test = new LanguageTest;
        $language_test->name = $request->name;
        $language_test->short_name = $request->short_name;
        $language_test->type = $request->type;
        $language_test->parent = $request->parent;
        $language_test->added_by_type = 'App\Models\Admin';
        $language_test->added_by_id = $admin->id;
        $language_test->save();

        $operation = new CrudOperation;
        $operation->module_type = 'language_tests';
        $operation->action_type = 'insert';
        $operation->module_id = $language_test->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\LanguageTestController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $language_test = LanguageTest::with(['added_by','status_by','updated_by','parent_data'])->find($id);
        if($language_test->parent_data){
            $parent = $language_test->parent_data->short_name;
        }else{
            $parent = LanguageTest::where('parent', $language_test->id)->get();
        }
        return view('admin.language_tests.view',compact('language_test','parent'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $language_test = LanguageTest::find($id);
        $tests = LanguageTest::where('parent',0)->get();
        return view('admin.language_tests.edit',compact('language_test','tests'));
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
            'name' => 'required',
            'type' => 'required',
            'parent' => 'required'
        ]);

        $language_test = LanguageTest::find($id);
        $language_test->name = $request->name;
        $language_test->short_name = $request->short_name;
        $language_test->type = $request->type;
        $language_test->parent = $request->parent;
        $language_test->updated_by_type = 'App\Models\Admin';
        $language_test->updated_by_id = $admin->id;
        $language_test->update();

        $operation = new CrudOperation;
        $operation->module_type = 'language_tests';
        $operation->action_type = 'update';
        $operation->module_id = $language_test->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\LanguageTestController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $language_test = LanguageTest::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'language_tests';
        $operation->action_type = 'delete';
        $operation->module_id = $language_test->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        LanguageTest::whereId($id)->delete();
        return redirect()->action('Admin\LanguageTestController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $language_test = LanguageTest::find($id);
        $language_test->status_by_type = 'App\Models\Admin';
        $language_test->status_by_id = $admin->id;

        if($language_test->status == 0){
            $language_test->status = 1;
            $status = 'published';
        }else{
            $language_test->status = 0;
            $status = 'unpublished';
        }
        $language_test->update();

        $operation = new CrudOperation;
        $operation->module_type = 'language_tests';
        $operation->action_type = $status;
        $operation->module_id = $language_test->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
