<?php

namespace App\Mail\DemoBooking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Carbon\Carbon;

class DemoBookingRescheduled extends Mailable{

    use Queueable, SerializesModels;

    public $demo_booking, $appointment, $info=[], $to_email, $subject, $admin;

    public function __construct(\App\Models\DemoBooking $demo_booking, $info=[]){

        $this->demo_booking=$demo_booking;
        $this->appointment=$demo_booking->appointment;

        $this->subject="SAMS Global - Demo booking rescheduled!.";

        $this->info['header']=$this->subject;

        $this->admin=cn($demo_booking, 'assigned_admin', NULL);

        if(empty($this->admin)){

            $this->admin=cn($demo_booking, 'time_slot.admin', NULL);

        }

        $this->to_email=$demo_booking->email;

        $country_timezone=countries_timezone($demo_booking->country->iso_3166_2);

        $appointment_datetime_local=Carbon::parse(
            $this->appointment->start_datetime,
            cn($this, 'appointment.timezone', 'UTC')
        )->setTimezone(
            $country_timezone
        );

        info($appointment_datetime_local);

        $this->info['appointment_datetime_local']=$appointment_datetime_local;

    }

    public function build(){

        $mail_from=config(
            'mail.from.appointment_address',
            'appointment@samsglobal.co.uk'
        );

        $view=$this->view(
            'email.demo_booking.demo_booking_rescheduled'
        )->subject(
            $this->subject
        )->from(
            $mail_from,
            "Appointment - SAMS Global"
        );

        return $view;

    }

}
