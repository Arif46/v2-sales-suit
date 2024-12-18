<?php

namespace App\Http\Controllers\Api\V1\Home;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;

class AjaxController extends Controller{

	public function get(Request $req, $name){

		$carbon=new Carbon;

		if($name=="fetch_demo_booking_timeslot"){

			$country=model('Country')::find($req->country_id);
			$data_str=$req->date_str;
			$client_timezone=$req->timezone;
			//$country_timezone=countries_timezone($country->iso_3166_2);

			$available_timeslots=model('DemoBookingAvailableTime')::where([
				'status'=>'available',
				'country_id'=>$country->id
			])->whereDate(
				'available_date', $carbon->parse($data_str)->toDateString()
			)->select(
				'id', 'available_date_time'
			)->get();

			$available_timeslots_as_tz=[];

			foreach($available_timeslots as $row){

				$datetime_as_tz=Carbon::parse(
                    $row->available_date_time
				)->setTimezone($client_timezone);

				array_push($available_timeslots_as_tz, [
					'id'=>$row->id,
					'local_time'=>$datetime_as_tz->format('h:i A'),
					'local_date'=>$datetime_as_tz->format('d M, Y')
				]);
				
			}

			if(empty($available_timeslots_as_tz)){

				return response([
					'msg'=>'Sorry this date is not available for booking.'
				], 403);

			}

			return [
				'msg'=>'Available time slot list',
				'data'=>[
					'time_slots'=>$available_timeslots_as_tz
				]
			];

		}

		return response(['msg'=>'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		if($name=="validate_demo_booking_first_step"){

            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
                'company_name'=>'required',
                'email'=>'required|email',
                'phone_country_id'=>'required|exists:countries,id',
                'phone'=>'required',
                'country'=>'required|exists:countries,id',
                'terms_and_services'=>'required',
                'timezone'=>'required'
            ], [
            	'phone_country_id.required'=>'Please select phone country calling code.'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $mobile_country=model('Country')::find($req->phone_country_id);
            $country=model('Country')::find($req->country);

            $data=$req->all();
            $data['calling_code']="+{$mobile_country->calling_code}";
            $data['country_name']=$country->name;
            $data['subscriber_name']="{$req->first_name} {$req->last_name}";

            $demo_booking_available_dates=model(
                'DemoBookingAvailableDate'
            )::where([
            	'country_id'=>$req->country
            ])->whereDate(
                'available_date', '>=', now()->toDateString()
            )->pluck('available_date');

            if($demo_booking_available_dates->isEmpty()){
            	$demo_booking_available_dates=['2020-01-01'];
            }

            $data['demo_booking_available_dates']=$demo_booking_available_dates;

            return [
            	'msg'=>'Demo Booking form first step validated successfully!.',
            	'data'=>$data
            ];

		}elseif($name=="save_demo_booking"){

			//info($req->all());

            $validator=\Validator::make($req->all(), [
                'first_name'=>'required',
                'last_name'=>'required',
                'company_name'=>'required',
                'email'=>'required|email',
                'phone_country_id'=>'required|exists:countries,id',
                'phone'=>'required',
                'country'=>'required|exists:countries,id',
                'terms_and_services'=>'required',
                'timezone'=>'required',
                'timeslot'=>'required|exists:demo_booking_available_times,id'
            ], [
            	'phone_country_id.required'=>'Please select phone country calling code.'
            ]);

            if($validator->fails()){
                
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);

            }

            $available_time=model(
            	'DemoBookingAvailableTime'
            )::find($req->timeslot);

            if(empty($available_time) || $available_time->status!='available'){

            	return response([
					'msg'=>'This time slot is not available. Please! select another time slot.'
				], 403);

            }

            $country=model('Country')::find($req->country);
            //$country_timezone=countries_timezone($country->iso_3166_2);

            $local_date_time=\Carbon\Carbon::parse(
                $available_time->available_date_time, 'UTC'
            )->setTimezone($req->timezone);

            $demo_booking=model('DemoBooking')::create([
				'first_name'=>$req->first_name,
				'last_name'=>$req->last_name,
				'company_name'=>$req->company_name,
				'email'=>$req->email,
				'phone_country_id'=>$req->phone_country_id,
				'phone'=>$req->phone,
				'country_id'=>$req->country,
				'timezone'=>$req->timezone,
				'time_slot_id'=>$available_time->id,
				'booking_date'=>$available_time->available_date,
				'booking_time'=>$available_time->available_time,
				'booking_date_time'=>$available_time->available_date_time,
				'booking_date_time_local'=>$local_date_time->toDateTimeString(),
				'email_token'=>\Illuminate\Support\Str::random(60)
            ]);

            $available_time->status='booked';
            $available_time->demo_booking_id=$demo_booking->id;
            $available_time->update();

            $hashids=new \Hashids\Hashids('demo_booking_success_msg', 47);
            $url_slug=$hashids->encode($demo_booking->id);

            $admin=cn($demo_booking, 'time_slot.admin', NULL);

            if($admin){

            	\Notification::send(
            		$admin,
            		new \App\Notifications\DemoBookingSubmission(
            			$demo_booking
            		)
            	);

            }

	        try{

	            $mail=new \App\Mail\DemoBooking\DemoBookingSubmissionEmail($demo_booking);
	            \Mail::to($mail->to_email)->cc(
                    config(
                        'mail.from.appointment_address',
                        'appointment@samsglobal.co.uk'
                    )
                )->queue($mail);

	            /*
                $mail=new \App\Mail\DemoBooking\DemoBookingSubmissionAdminEmail($demo_booking);
	            \Mail::to($mail->to_email)->queue($mail);
                */
	            
	        }catch(\Exception $ex){

	            info($ex->getMessage());

	        }

			return response([
				'msg'=>'Your demo booking request submitted successfully!.',
				'data'=>[
					'url_slug'=>$url_slug
				]
			], 200);

		}

		return response(['msg'=>'Name argument not specified.'], 403);

	}

}
