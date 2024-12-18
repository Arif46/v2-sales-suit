<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\CrudOperation;
use Auth;
use Session;

class CountryController extends Controller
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
        $enlisted = Country::where('status', 1)->get();
        $others = Country::where('status', 0)->get();
        return view('admin.countries.list',compact('enlisted','others'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $country = Country::with(['status_by_data'])->find($id);
        return view('admin.countries.view',compact('country'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $country = Country::find($id);
        $country->status_by = $admin->id;

        if($country->status == 0){
            $country->status = 1;
            $status = 'published';
        }else{
            $country->status = 0;
            $status = 'unpublished';
        }
        $country->update();

        $operation = new CrudOperation;
        $operation->module_type = 'countries';
        $operation->action_type = $status;
        $operation->module_id = $country->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
    }
}
