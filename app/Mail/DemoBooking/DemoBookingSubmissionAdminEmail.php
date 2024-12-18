<?php

namespace App\Mail\DemoBooking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class DemoBookingSubmissionAdminEmail extends Mailable{

    use Queueable, SerializesModels;

    public $demo_booking, $info=[], $to_email, $subject, $admin;

    public function __construct(
        \App\Models\DemoBooking $demo_booking, $info=[]
    ){

        $this->demo_booking=$demo_booking;

        $this->subject="Demo booking submission notification.";

        $this->info['header']=$this->subject;

        $this->admin=cn($demo_booking, 'time_slot.admin', NULL);

        $this->to_email=$this->admin->email;
        
    }

    public function build(){

        $mail_from=config(
            'mail.from.appointment_address',
            'appointment@samsglobal.co.uk'
        );

        $view=$this->view(
            'email.demo_booking.submission_admin_email'
        )->subject(
            $this->subject
        )->from(
            $mail_from,
            "Appointment - SAMS Global"
        );

        return $view;

    }

}
