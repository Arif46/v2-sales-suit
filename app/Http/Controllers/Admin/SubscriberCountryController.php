<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MarketCountry;
use App\Models\Country;

class SubscriberCountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    
    {

    // $applyuser = Auth::guard('applyuser')->user();

      // $enlisted = Country::where('status', 1)->get();
      //   $others = Country::where('status', 0)->get();
      //   return view('admin.countries.list',compact('enlisted','others'));

    $company_market_country_ids=MarketCountry::groupBy('country_id')->pluck('country_id');

    $countries=Country::whereIn('id',$company_market_country_ids)->orderBy(
                'name', 'ASC'
            )->get();
        
// dd($data);

    return view('admin.subscriber_country.countries',compact('countries'));
    }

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
}
