<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LoginSource;

class LoginSourceController extends Controller
{
    public function __construct(){

        $this->middleware('admin');

    }

    public function index(){

        $data['loginSources'] = LoginSource::orderBy('id','desc')->get();

        return view('admin.loginSource.index', $data);
        
    }


    public function create(){

        return view('admin.loginSource.create');
        
    }

    public function store(Request $request){

        $admin=auth()->guard('admin')->user();

        $request->validate([
            'source'=>'Required',
            'host_name'=>'Required'
        ]);

        //dd($request);

        $loginSource = new LoginSource();
        $loginSource->source = $request->source;
        $loginSource->host_name = $request->host_name;
        $loginSource->save();

        return redirect()->route('admin.loginSources.index')->with('success', 'Source created successfully!.');
        
    }


    public function edit($id){

        $data=[
            'loginSource'=>LoginSource::find($id)
        ];

        return view('admin.loginSource.edit', $data);
        
    }

    public function update(Request $request, $id){

        $request->validate([
            'source'=>'Required',
            'host_name'=>'Required'
        ]);

        $loginSource = LoginSource::find($id);
        $loginSource->source = $request->source;
        $loginSource->host_name = $request->host_name;
        $loginSource->update();

        return redirect()->route('admin.loginSources.index')->with('success', 'Source updated successfully!.');
        
    }

    public function destroy($id){

        LoginSource::whereId($id)->delete();

        return back()->with('success', 'Source deleted successfully!.');
        
    }
}
