<?php

namespace App\Mail\DemoBooking;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class DemoBookingSubmissionEmail extends Mailable{

    use Queueable, SerializesModels;

    public $demo_booking, $info=[], $to_email, $subject;

    public function __construct(\App\Models\DemoBooking $demo_booking, $info=[]){

        $this->demo_booking=$demo_booking;

        $this->subject="SAMS Global - We have received your demo request.";

        $this->info['header']=$this->subject;

        $this->to_email=$demo_booking->email;
        
    }

    public function build(){

        $mail_from=config(
            'mail.from.address',
            'appointment@samsglobal.co.uk'
        );

        $mail_from_name=config(
            'mail.from.name',
            'Appointment - SAMS Global'
        );

        $view=$this->view(
            'email.demo_booking.submission_email'
        )->subject(
            $this->subject
        )->from(
            $mail_from,
            $mail_from_name
        );

        return $view;

    }
}
