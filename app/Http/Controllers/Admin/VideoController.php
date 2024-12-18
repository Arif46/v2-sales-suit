<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoCategory;
use App\Models\VideoType;
use App\Models\CrudOperation;
use Auth;
use Session;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $videos = Video::orderBy('id', 'DESC')->get();
        return view('admin.videos.list', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = VideoCategory::orderBy('sorting_order', 'ASC')->where('status', 1)->get();
        $types = VideoType::orderBy('sorting_order', 'ASC')->where('status', 1)->get();
        return view('admin.videos.add', compact('categories','types'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $agent = Auth::guard('admin')->user();
        $this->validate($request,[
            'title' => 'required',
            'category' => 'required',
            'type' => 'required',
            'file' => 'required | mimes:mp4,3gp,avi,wmv'
        ]);

        $video = new Video;
        $video->title = $request->title;
        $video->category_id = $request->category;
        $video->type_id = $request->type;
        $video->description = $request->description;
        //$video->file = $request->file;
        $video->added_by = $agent->id;

        if($request->file !=''){
            $destinationPath = public_path('/uploads/video_file');
            $file = $request->file;
            $ext = $request->file->getClientOriginalExtension();
            $fileName = $video->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $video->file = $fileName;
        }
        $video->save();

        $operation = new CrudOperation;
        $operation->module_type = 'videos';
        $operation->action_type = 'insert';
        $operation->module_id = $video->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\VideoController@index')->with('success','Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $video = Video::find($id);
        $categories = VideoCategory::orderBy('sorting_order', 'ASC')->where('status', 1)->get();
        $types = VideoType::orderBy('sorting_order', 'ASC')->where('status', 1)->get();
        return view('admin.videos.edit',compact('video','categories','types'));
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
        $agent = Auth::guard('admin')->user();

        $video = Video::find($id);
        $video->title = $request->title;
        $video->category_id = $request->category;
        $video->type_id = $request->type;
        $video->description = $request->description;
        if($request->file !=''){
            $destinationPath =   public_path('/uploads/video_file');
            $file = $request->file;
            $ext = $request->file->getClientOriginalExtension();
            $fileName = $video->id.'.'.$ext;
            if(file_exists($destinationPath.'/'.$fileName)){
                @unlink($destinationPath.'/'.$fileName);
            }
            $file->move($destinationPath, $fileName);
            $video->file = $fileName;
        }
        $video->update();

        $operation = new CrudOperation;
        $operation->module_type = 'videos';
        $operation->action_type = 'update';
        $operation->module_id = $video->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\VideoController@index')->with('success','Successfully Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $video = Video::find($id);
        $agent = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'videos';
        $operation->action_type = 'delete';
        $operation->module_id = $video->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Video::whereId($id)->delete();
        return redirect()->action('Admin\VideoController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $agent = Auth::guard('admin')->user();
        $video = Video::find($id);

        if($video->status == 0){
            $video->status = 1;
        }else{
            $video->status = 0;
        }
        $video->update();

        $operation = new CrudOperation;
        $operation->module_type = 'videos';
        $operation->action_type = "status update";
        $operation->module_id = $video->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
