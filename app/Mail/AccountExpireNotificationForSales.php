<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AccountExpireNotificationForSales extends Mailable{

    use Queueable, SerializesModels;

    public  $subject,
            $company,
            $package_name,
            $primary_agent=NULL,
            $to_email=NULL,
            $info=[];

    public function __construct(\App\Models\Company $company, $info=[]){

        $this->company=$company;
        $this->info=array_merge($this->info, $info);

        $this->subject="Client Account Expiring in ".$this->company->name;

        $this->to_email="sales@samscrm.co.uk";
        $this->package_name = $this->company->company_package->name;
    }

    public function build(){

        return $this->view(
            'email.sams_email.account_expire_for_sales'
        )->subject($this->subject);

    }
}
