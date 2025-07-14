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

        $today = \Carbon\Carbon::today();
        $in15Days = \Carbon\Carbon::today()->addDays(15);

        $companyPackageCheck = model('CompanyPackage')::whereIn('package_id', [2, 3, 6])
            ->distinct()
            ->pluck('company_id')
            ->toArray();

        $query = model('Company')::where([
            'status'=>1,
            'notified_expiration_at'=>NULL,
        ])->whereIn('id', $companyPackageCheck)->whereIn('apply_preference_status', [1, 3]);

        $expired_companies=(clone $query)->where('expired_date', '<=', now()->toDateString())->get();
        $expiringCompanies=(clone $query)->whereBetween('expired_date', [$today, $in15Days])->get();
        
        if($expired_companies){
            foreach($expired_companies as $company){
    
                $mail=new \App\Mail\AccountExpiryNotificationEmail($company);
                $mail2=new \App\Mail\AccountExpireNotificationForSales($company);
    
                if($mail->to_email){
    
                    \Mail::to(
                        $mail->to_email
                    )->cc(
                        config('mail.from.billing_address')
                    )->queue($mail);


                    \Mail::to(
                        $mail2->to_email
                    )->queue($mail2);
    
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

        if($expiringCompanies){
            foreach ($expiringCompanies as $company) {
                $mail=new \App\Mail\AccountNearExpire($company);
                $mail2=new \App\Mail\AccountExpireNotificationForSales($company);
    
                if($mail->to_email){
    
                    \Mail::to(
                        $mail->to_email
                    )->cc(
                        config('mail.from.billing_address')
                    )->queue($mail);

                    \Mail::to(
                        $mail2->to_email
                    )->queue($mail2);
    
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
}
