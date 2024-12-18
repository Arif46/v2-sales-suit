<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AccountExpiryNotificationEmail extends Command{

    protected $signature='billing:expiry-notification';

    protected $description='To Send Account Billing Expiry Notification Emails';

    public function __construct(){

        parent::__construct();

    }


    public function handle(){

        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>now()
        ]);

        $companies=model('Company')::where([
            'status'=>1,
            'notified_expiration_at'=>NULL,
            ['expired_date', '<=', now()->toDateString()]
        ])->whereIn('apply_preference_status', [1, 3])->get();

        foreach($companies as $company){

            $mail=new \App\Mail\AccountExpiryNotificationEmail($company);

            if($mail->to_email){

                \Mail::to(
                    $mail->to_email
                )->cc(
                    config('mail.from.billing_address')
                )->queue($mail);

                $company->update([
                    'notified_expiration_at'=>now()
                ]);

                $offices = cn($company, "offices", NULL);

                if($offices){ 
                    $office = $offices->where('officetype','Head Office')->first();

                    if($office){
                        mail_counter($office); 
                    }
                }
                 

            }

        }

    }
}
