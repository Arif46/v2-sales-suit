<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;
use App\Models\Agent;
use App\Models\CurrentInvoice;
use App\Models\LoginRecords;
use DB;
use Carbon\Carbon;

class CheckBilling extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'billing:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'To check Billing Dues for all Agents';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $cronjob_log = new \App\Models\CronjobLog;
        $cronjob_log->name = $this->description;
        $cronjob_log->time = now();
        $cronjob_log->save();

        $companies = Company::where('auto_invoice_date','<=',now()->format('Y-m-d'))->where('is_invoice',0)->where('status',1)->where('is_trial',0)->get();
        if(count($companies)>0){
            foreach ($companies as $key => $value) {
                $company_package = model('CompanyPackage')::where('company_id',$value->id)->orderBy('id','DESC')->first();
                if (!empty($company_package)) {
                    $package = model('Package')::find($company_package->package_id);
                    if (!empty($package)) {
                        $add_user = $company_package->num_of_user - $package->num_of_user;

                        $net_total = $package->per_user_price * $company_package->num_of_user;
                        $invoice = new \App\Models\SamsInvoice;
                        $invoice->company_id = $value->id;
                        $invoice->package_id = $package->id;
                        $invoice->pricing_period = 1;
                        $invoice->net_total = $net_total;
                        $invoice->grand_total = $net_total;
                        $invoice->invoice_date = now();
                        $invoice->payment_status = 'Due';
                        $invoice->created_by = 0;
                        $invoice->save();
                        $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$invoice->company_id.''.$invoice->id;
                        $invoice->update();

                        $invoice_details = new \App\Models\SamsInvoiceDetail;
                        $invoice_details->invoice_id = $invoice->id;
                        $invoice_details->company_id = $invoice->company_id;
                        $invoice_details->type = 'Package';
                        $invoice_details->amount = $package->num_of_user*$package->per_user_price;
                        $invoice_details->unit_price = $package->per_user_price;
                        $invoice_details->unit = $package->num_of_user;
                        $invoice_details->num_of_office = $package->num_of_office;
                        $invoice_details->num_of_user = $package->num_of_user;
                        $invoice_details->num_of_leads = $package->num_of_leads;
                        $invoice_details->num_of_email = $package->num_of_email;
                        $invoice_details->num_of_storage = $company_package->num_of_storage;
                        $invoice_details->created_by = 0;
                        $invoice_details->save();

                        if ($add_user>0) {
                            $ide = new \App\Models\SamsInvoiceDetail;
                            $ide->invoice_id = $invoice->id;
                            $ide->company_id = $invoice->company_id;
                            $ide->type = 'Extra';
                            $ide->unit_price = $package->per_user_price;
                            $ide->unit = $add_user;
                            $ide->amount = $package->per_user_price * $add_user;
                            $ide->num_of_user = $add_user;
                            $ide->created_by = 0;
                            $ide->save();
                        } 
                        $company_data = Company::find($value->id); 
                        $company_data->is_invoice = 1;
                        $company_data->update();

                        try{

                            $notification_mail=new \App\Mail\DueInvoiceNotification($invoice);

                            if($notification_mail->to_email){

                                \Mail::to(
                                    $notification_mail->to_email,
                                    config('mail.from.billing_address')
                                )->queue($notification_mail);  

                                
                                $office = $company_data->offices()->where('officetype','Head Office')->first();

                                if($office){ 
                                    mail_counter($office); 
                                } 


                                // $offices = cn($company_data, "offices", NULL);

                                // if($offices){ 
                                //     $office = $offices->where('officetype','Head Office')->first();

                                //     if($office){
                                //         mail_counter($office); 
                                //     }
                                // }

                            }
                            
                        }catch(\Exception $e){

                            info($e->getMessage());
                            
                        }

                    }
                }else{
                    $package = model('Package')::find(3);
                    if (!empty($package)) {
                        $net_total = $package->num_of_user*$package->per_user_price;
                        $invoice = new \App\Models\SamsInvoice;
                        $invoice->company_id = $value->id;
                        $invoice->package_id = $package->id;
                        $invoice->pricing_period = 1;
                        $invoice->net_total = $net_total;
                        $invoice->grand_total = $net_total;
                        $invoice->invoice_date = now();
                        $invoice->payment_status = 'Due';
                        $invoice->created_by = 0;
                        $invoice->save();
                        $invoice->invoice_no = now()->format('y').''.now()->format('m').''.$invoice->company_id.''.$invoice->id;
                        $invoice->update();

                        $invoice_details = new \App\Models\SamsInvoiceDetail;
                        $invoice_details->invoice_id = $invoice->id;
                        $invoice_details->company_id = $invoice->company_id;
                        $invoice_details->type = 'Package';
                        $invoice_details->amount = $package->num_of_user*$package->per_user_price;;
                        $invoice_details->unit_price = $package->per_user_price;
                        $invoice_details->unit = $package->num_of_user;
                        $invoice_details->num_of_office = $package->num_of_office;
                        $invoice_details->num_of_user = $package->num_of_user;
                        $invoice_details->num_of_leads = $package->num_of_leads;
                        $invoice_details->num_of_email = $package->num_of_email;
                        $invoice_details->num_of_storage = $package->num_of_storage;
                        $invoice_details->created_by = 0;
                        $invoice_details->save(); 

                        $company_data = Company::find($value->id);
                        $company_data->is_invoice = 1;
                        $company_data->update();

                        try{

                            $notification_mail=new \App\Mail\DueInvoiceNotification($invoice);

                            if($notification_mail->to_email){

                                \Mail::to(
                                    $notification_mail->to_email
                                )->queue($notification_mail);

                                $office = $company_data->offices()->where('officetype','Head Office')->first();

                                if($office){ 
                                    mail_counter($office); 
                                } 

                            }
                            
                        }catch(\Exception $e){

                            info($e->getMessage());
                            
                        }

                    }
                }
            }
        }
        
    }
}
