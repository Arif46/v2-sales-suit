<?php

namespace App\Mail\Appointment;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Hashids\Hashids;


class AppointmentNotificationToClient extends Mailable{

    use Queueable, SerializesModels;

    public $appointment, $admin, $client, $info=[];

    public function __construct(\App\Models\AppointmentClient $client, Array $info=[]){

        $this->info=$info;
        $this->info['subject']='SAMS Global - Appointment notification';
        $this->client=$client;
        $this->appointment=$client->appointment;
        $this->admin=$client->appointment->assigned;
        $this->info['assigned_by']=$client->appointment->added_by_data;

        $hashids = new Hashids('appointment_client_email_token', 47);
        $this->info['email_token']=$hashids->encode($client->id);
        
    }

    public function build(){

        $mail_from=config(
            'mail.from.appointment_address',
            'appointment@samsglobal.co.uk'
        );

        $view=$this->view(
            'email.appointment.notification_to_client'
        )->subject(
            $this->info['subject']
        )->from(
            $mail_from,
            "Appointment - SAMS Global"
        );

        return $view;

    }

}
