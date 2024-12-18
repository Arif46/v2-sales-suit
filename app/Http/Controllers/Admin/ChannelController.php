<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\Agent;
use App\Models\CrudOperation;
use Auth;
use Session;

class ChannelController extends Controller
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
        $agent = Auth::guard('admin')->user();
        $channels = Channel::orderBy('id','desc')->get();
        return view('admin.channels.list',compact('channels'));
    }

    
    public function create()
    {
        return view('admin.channels.add');
    }

    
    public function store(Request $request)
    {
        $agent = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required'
        ]);

        $channel = new Channel;
        $channel->name = $request->name;
        //$channel->company_id = $agent->company_id;
        $channel->added_by = $agent->id;

        $channel->save();
        if($request->logo !=''){
            $destinationPath =   public_path('/uploads/chanel_images/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = $channel->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $channel->logo = $fileName;
            $channel->update();

        }
        $operation = new CrudOperation;
        $operation->module_type = 'channels';
        $operation->action_type = 'insert';
        $operation->module_id = $channel->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\ChannelController@index')->with('success','Successfully Created!');
    }

    
    public function show($id)
    {
        $channel = Channel::with(['added_by_data','status_by_data','updated_by_data'])->find($id);
        return view('admin.channels.view',compact('channel'));
    }

    
    public function edit($id)
    {
        $channel = Channel::find($id);
        return view('admin.channels.edit',compact('channel'));
    }

    
    public function update(Request $request, $id)
    {
        $agent = Auth::guard('admin')->user();

        $this->validate($request,[
            'name' => 'required'
        ]);

        $channel = Channel::find($id);
        $channel->name = $request->name;
        $channel->updated_by = $agent->id;
        if($request->logo !=''){
            $destinationPath =   public_path('/uploads/chanel_images/logo');
            $file = $request->logo;
            $ext = $request->logo->getClientOriginalExtension();
            $fileName = $channel->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $channel->logo = $fileName;
        }
        $channel->update();
        $operation = new CrudOperation;
        $operation->module_type = 'channels';
        $operation->action_type = 'update';
        $operation->module_id = $channel->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\ChannelController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $channel = Channel::find($id);
        $agent = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'channels';
        $operation->action_type = 'delete';
        $operation->module_id = $channel->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Channel::whereId($id)->delete();
        return redirect()->action('Admin\ChannelController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $agent = Auth::guard('admin')->user();
        $channel = Channel::find($id);
        $channel->status_by = $agent->id;

        if($channel->status == 0){
            $channel->status = 1;
            $status = 'published';
        }else{
            $channel->status = 0;
            $status = 'unpublished';
        }
        $channel->update();

        $operation = new CrudOperation;
        $operation->module_type = 'channels';
        $operation->action_type = $status;
        $operation->module_id = $channel->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
