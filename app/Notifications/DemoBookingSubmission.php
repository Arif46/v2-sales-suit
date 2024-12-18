<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class DemoBookingSubmission extends Notification{

    use Queueable;

    protected $demo_booking;

    public function __construct(\App\Models\DemoBooking $demo_booking){

        $this->demo_booking=$demo_booking;

    }


    public function via($notifiable){

        return ['database'];

    }

    public function toDatabase($notifiable){

        return [
            'demo_booking'=>$this->demo_booking,
            'user'=>$notifiable
        ];

    }

    public function toArray($notifiable){

        return [];

    }
}
