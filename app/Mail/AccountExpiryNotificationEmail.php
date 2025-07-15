<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AccountExpiryNotificationEmail extends Mailable{

    use Queueable, SerializesModels;

    public  $subject,
            $company,
            $primary_agent=NULL,
            $to_email=NULL,
            $info=[];

    public function __construct(\App\Models\Company $company, $info=[]){

        $this->company=$company;
        $this->info=array_merge($this->info, $info);

        $this->subject="Your SAMS CRM Subscription Has Expired";

        $this->primary_agent=model('Agent')::where([
            'status'=>1,
            'primary'=>1,
            'company_id'=>$company->id
        ])->first();

        if($this->primary_agent){
            $this->to_email=$this->primary_agent->email;
        }
        
    }

    public function build(){

        return $this->view(
            'email.sams_email.account_expiry_notification_email'
        )->subject($this->subject);

    }
}
