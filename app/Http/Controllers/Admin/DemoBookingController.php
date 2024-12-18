<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\PageSL;

class DemoBookingController extends Controller{

	public function available_countries(){

		$data=[
			'admins'=>model('Admin')::where([
				'status'=>1
			])->orderBy(
				'name'
			)->pluck('name', 'id')
		];

		return view(
			'admin.demo_booking.available_countries',
			$data
		);

	}

	public function update_available_countries(Request $req){

        $validator=\Validator::make($req->all(), [
            'admin_id'=>'required',
            'is_included'=>'required',
            'countries'=>'required|array'
        ]);

        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);

        }

        $auth_admin=auth_user('admin');
        $carbon=new \Carbon\Carbon;

        $admin=model('Admin')::find($req->admin_id);
        $admin->demo_booking_available_countries()->delete();

        foreach($req->countries as $country_id){

        	model('DemoBookingAvailableCountry')::create([
        		'admin_id'=>$req->admin_id,
        		'country_id'=>$country_id,
        		'is_included'=>$req->is_included,
        		'creator_id'=>$auth_admin->id,
        		'created_at'=>$carbon->now()
        	]);

        }

		return response(['msg'=>'Admin demo booking available countries status updated.'], 200);

	}

	public function available_dates(){

		$auth_admin=auth_user('admin');

		$is_included=model('DemoBookingAvailableCountry')::where([
			'admin_id'=>$auth_admin->id,
			'is_included'=>1
		])->exists();

		$available_countires=model('DemoBookingAvailableCountry')::where([
			'admin_id'=>$auth_admin->id
		])->get();

		$countries=[];

		if($available_countires->isNotEmpty()){

			$country_ids=$available_countires->pluck('country_id');

			if($is_included){

				$countries=model('Country')::whereIn(
					'id', $country_ids
				)->orderBy('name')->pluck(
					'name', 'id'
				);

			}else{

				$countries=model('Country')::whereNotIn(
					'id', $country_ids
				)->orderBy('name')->pluck(
					'name', 'id'
				);

			}

		}

		$seven_days_time_slots=[];

		for($i=0; $i<7; $i++){

			array_push(
				$seven_days_time_slots,
				demo_booking_time_slots()
			);

		}

		$data=[
			'countries'=>$countries,
			'seven_days_time_slots'=>$seven_days_time_slots,
			'api_token'=>$auth_admin->api_token
		];

		return view(
			'admin.demo_booking.available_dates',
			$data
		);

	}

	public function list(){

		$auth_admin=auth_user('admin');

		$is_included=model('DemoBookingAvailableCountry')::where([
			'admin_id'=>$auth_admin->id,
			'is_included'=>1
		])->exists();

		$country_ids=model('DemoBookingAvailableCountry')::where([
			'admin_id'=>$auth_admin->id
		])->pluck('country_id');

		$countries=collect([]);

		if($country_ids->isNotEmpty()){

			if($is_included){

				$countries=model('Country')::whereIn(
					'id', $country_ids
				)->orderBy('name')->get();

			}else{

				$countries=model('Country')::whereNotIn(
					'id', $country_ids
				)->orderBy('name')->get();

			}

		}

		if($auth_admin->type==1 || $auth_admin->id==38){

			$countries=model('Country')::orderBy('name')->get();
			$super_admin=TRUE;

		}else $super_admin=FALSE;

		$list=model('DemoBooking')::whereIn(
			'country_id', $countries->pluck('id')
		)->latest()->paginate(25);

		$data=[
			'admin_timezone'=>cn(auth_user('admin'), 'last_logged_timezone', 'UTC'),
			'super_admin'=>$super_admin,
			'list'=>$list,
			'page_sl'=>new PageSL($list),
			'carbon'=>new \Carbon\Carbon
		];

		return view(
			'admin.demo_booking.list',
			$data
		);

	}

	public function list_details(
		\App\Models\DemoBooking $demo_booking
	){

		$auth_admin=auth_user('admin');

		$is_included=model('DemoBookingAvailableCountry')::where([
			'admin_id'=>$auth_admin->id,
			'is_included'=>1
		])->exists();

		$country_ids=model('DemoBookingAvailableCountry')::where([
			'admin_id'=>$auth_admin->id
		])->pluck('country_id');

		$countries=collect([]);

		if($country_ids->isNotEmpty()){

			if($is_included){

				$countries=model('Country')::whereIn(
					'id', $country_ids
				)->orderBy('name')->get();

			}else{

				$countries=model('Country')::whereNotIn(
					'id', $country_ids
				)->orderBy('name')->get();

			}

		}

		if($auth_admin->type==1 || $auth_admin->id==38){

			$countries=model('Country')::orderBy('name')->get();
			$super_admin=TRUE;

		}else{

			$super_admin=FALSE;

		}

		

		if($demo_booking->appointment && $demo_booking->appointment->assigned_user_type=="App\Models\Admin" && $demo_booking->appointment->assigned_to==$auth_admin->id){

		}elseif($countries->where('id', $demo_booking->country_id)->isEmpty()){

			abort(404);

		}

		$data=[
			'admin_timezone'=>cn(auth_user('admin'), 'last_logged_timezone', 'UTC'),
			'demo_booking'=>$demo_booking,
			'carbon'=>new \Carbon\Carbon,
			'booking_from_country'=>model('Country')::where([
				'iso_3166_2'=>get_country_from_timezone(
					$demo_booking->timezone, 'country_code'
				)
			])->first(),
			'super_admin'=>$super_admin,
			'auth_admin'=>$auth_admin
		];

		return view(
			'admin.demo_booking.list_details',
			$data
		);

	}

}
