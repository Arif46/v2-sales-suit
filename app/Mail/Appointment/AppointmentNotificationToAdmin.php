<?php

namespace App\Mail\Appointment;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AppointmentNotificationToAdmin extends Mailable{

    use Queueable, SerializesModels;

    public $appointment, $admin, $info=[];

    public function __construct(\App\Models\Appointment $appointment, Array $info=[]){

        $this->info=$info;
        $this->info['subject']='SAMS Global - Appointment notification';
        $this->appointment=$appointment;
        $this->admin=$appointment->assigned;

        $this->info['assigned_by']=$appointment->added_by_data;
        
    }

    public function build(){

        $mail_from=config(
            'mail.from.appointment_address',
            'appointment@samsglobal.co.uk'
        );

        $view=$this->view(
            'email.appointment.notification_to_admin'
        )->subject(
            $this->info['subject']
        )->from(
            $mail_from,
            "Appointment - SAMS Global"
        );

        return $view;

    }
}
