<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubContentController extends Controller{

    public function get(Request $req, $name){

        $carbon=new \Carbon\Carbon;

        $admin=auth_user('admin');

        $data=[
            'name'=>$name,
            'carbon'=>$carbon,
            'admin'=>$admin
        ];

        if($name=="invoice_billing_section"){
            
            $data['package']=model('Package')::find($req->package_id);
            $data['pricing_periods']=model('PricingPeriod')::where('status',1)->orderBy('value','asc')->get();

            if ($req->invoice_id) {
                $data['invoice']=model('SamsInvoice')::where('id',$req->invoice_id)->first();
            }

        }elseif($name=="invoice_billing_section_add_on"){

            $data['unit_info'] = \DB::table('invoice_unit_infos')->where('type', $req->add_on_val)->first();
            $data['add_on_val'] = $req->add_on_val; 
            $data['company_id'] = $req->company_id; 

        }elseif($name=="demo_booking_included_and_excluded_countries"){

            $data['admin']=model('Admin')::find($req->admin_id);

            $data['countries']=model('Country')::orderBy('name')->pluck('name', 'id');

            $demo_booking_available_countries=model(
                'DemoBookingAvailableCountry'
            )::where([
                'admin_id'=>$req->admin_id
            ])->pluck('country_id');
            
            $data['demo_booking_available_countries']=$demo_booking_available_countries;

            $is_included=model(
                'DemoBookingAvailableCountry'
            )::where([
                'admin_id'=>$req->admin_id,
                'is_included'=>1
            ])->exists();

            if($demo_booking_available_countries->isNotEmpty() && empty($is_included)){
                $data['is_included']=0;
            }elseif($demo_booking_available_countries->isNotEmpty() && $is_included){
                $data['is_included']=1;
            }else{
                $data['is_included']=NULL;
            }            

        }elseif($name=="demo_booking_available_timeslots"){

            $country=model('Country')::find($req->country_id);

            $available_date=model('DemoBookingAvailableDate')::where([
                'country_id'=>$country->id,
                'added_by'=>$admin->id
            ])->whereDate(
                'available_date',
                \Carbon\Carbon::parse($req->selected_date)->toDateString()
            )->first();

            $data['country']=$country;

            $data['time_slots']=demo_booking_time_slots();

            $data['selected_date']=$req->selected_date;

            $data['available_time_slots']=model('DemoBookingAvailableTime')::where([
                'available_date_id'=>$available_date->id
            ])->get();

            $data['admin']=$admin;

        }elseif($name=='demo_booking_appointment_form'){

            $demo_booking=model('DemoBooking')::find($req->booking_id);

            if($demo_booking->appointment){
                $appointment=$demo_booking->appointment;
            }else{
                $appointment=new \App\Models\Appointment;
            }

            $data['demo_booking']=$demo_booking;
            $data['appointment']=$appointment;

            $data['admins']=model('Admin')::where([
                'status'=>1
            ])->orderBy('name')->get();

            //$data['length']=range(10, 120, 10);
            $data['length']=[
                30, 45, 60
            ];

            $data['admin']=cn($demo_booking, 'time_slot.admin', NULL);
            $data['admin_timezone']=cn($admin, 'last_logged_timezone', 'UTC');

        }elseif($name=="demo_booking_appointment_details"){

            $demo_booking=model('DemoBooking')::find($req->booking_id);
            $data['appointment']=$demo_booking->appointment;

            $data['admin_timezone']=cn($admin, 'last_logged_timezone', 'UTC');

        }elseif($name=='full_profile_primary_information'){  

            $data['sales_details']=model('SalesNewAgent')::find($req->id);

        }elseif($name =='primary_info_edit'){
           $data['sales_details']=model('SalesNewAgent')::find($req->id);
           $data['nationalities'] = model('Country')::orderBy('name', 'ASC')->whereNotIn('capital', ['Antartica'])->get();

        }elseif($name == 'edit_billing_invoice'){
            $data['packages']=model('Package')::where([
                'status'=>1
            ])->where('id','!=',1)->orderBy('id')->pluck('name', 'id');

            $data['companies']=model('Company')::orderBy(
                'name'
            )->pluck('name', 'id');

            $data['invoice']=model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data','sams_bank_account')->find($req->invoice_id);
        }
        else $name='default';

        return view("admin.sub_contents.{$name}", $data);

    }

}
