<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LeadInitialPaymentPurpose;

class LeadInitialPaymentController extends Controller
{

    public function __construct(){

        $this->middleware('admin');

    }
    
    public function index()
    {
       $data['payment_purpose']=model('LeadInitialPaymentPurpose')::orderBy('name','ASC')->get();

        return view('admin.payment_purpose.index', $data);
    }

     
    public function create()
    {
        return view('admin.payment_purpose.create');
    }

    
    public function store(Request $request)
    {
        $admin=auth()->guard('admin')->user();

        $request->validate([
            'name'=>'required',
            'logo'=>'nullable|file'
        ]);

        $payment_purpose= new LeadInitialPaymentPurpose;
        $payment_purpose->name       = $request->name;
        $payment_purpose->status     = 1;
        $payment_purpose->short_name = $request->short_name;
        $payment_purpose->creator_id = $admin->id;
             
         if($request->logo){  
           $media = upload_media($request->logo); 
           $payment_purpose->logo_media_id =$media->id; 
         }
         
            
      

        $payment_purpose->save();

        return redirect()->route(
            'admin.payment-purpose.index'
        )->with(
            'success', 'Payment created successfully!.'
        );
    }

     
    public function show($id)
    {
        //
    }

    
    public function edit(\App\Models\LeadInitialPaymentPurpose $payment_purpose)
    {
        $data=[
            'payment_purpose'=>$payment_purpose
        ];

        return view('admin.payment_purpose.edit', $data);
    }

    
    public function update(Request $request, \App\Models\LeadInitialPaymentPurpose $payment_purpose)
    {
         $request->validate([
            'name'=>'Required',
            'short_name'=>'Required'
        ]);

        $payment_purpose->fill(['name'=>$request->name]);
        $payment_purpose->fill(['short_name'=>$request->short_name]);

        if($request->logo){  
            if($payment_purpose->logo_media_id){
                delete_media($payment_purpose->logo_media_id); 
            }
           $media = upload_media($request->logo); 
           $payment_purpose->logo_media_id =$media->id; 
         } 

        $payment_purpose->save();

        

        return redirect()->route(
            'admin.payment-purpose.index'
        )->with(
            'success', 'Payment updated successfully!.'
        );
    }

    
    public function destroy(\App\Models\LeadInitialPaymentPurpose $payment_purpose)
    {
        $payment_purpose->delete();

        return back()->with(
            'success', 'Payment deleted successfully!.'
        );
    }


    public function update_status(\App\Models\LeadInitialPaymentPurpose $payment_purpose){

        $admin=auth()->guard('admin')->user(); 

        if($payment_purpose->status==0){

            $payment_purpose->status=1;

        }else{

            $payment_purpose->status=0;

        }

        $payment_purpose->update();

        return ['msg'=> 'Status updated successfully!'];

    }
}
