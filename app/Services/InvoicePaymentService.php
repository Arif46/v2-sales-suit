<?php

namespace App\Services;

use Carbon\Carbon;

class InvoicePaymentService
{
    public function process_payment($req){
        \DB::beginTransaction();
        try{
            $invoice = model('SamsInvoice')::with('package')->find($req->id);
        
            $com_package_last_entry = model('CompanyPackage')::where('company_id', $invoice->company_id)->whereNull('deleted_at')->orderBy('id', 'DESC')->first();
            $company = model('Company')::where('id', $invoice->company_id)->whereNull('deleted_at')->first();
            if($company && $company->expired_date >= now()){

                $new_start_date = \Carbon\Carbon::parse($company->expired_date)->addDays(1)->format('Y-m-d');

            }else{
                $new_start_date = now();
            }
            
            $new_end_date = $new_start_date ? \Carbon\Carbon::parse($new_start_date)->addMonths($invoice->pricing_period)->format('Y-m-d') : \Carbon\Carbon::now()->addMonth($invoice->pricing_period);

            $invoice->payment_date = empty($req->payment_date) ? now() : now()->parse($req->payment_date);
            $invoice->payment_method = $req->payment_method;
            $invoice->payment_status ='Paid';
            $invoice->transaction_id = NULL;
            $invoice->start_date = $new_start_date;  // old expire date + 1 day
            $invoice->end_date = $new_end_date; // new start date + pricing period
            $invoice->update(); 
            
            $last_cp =model('SamsInvoiceDetail')::where('invoice_id',$invoice->id)->first();
            $total_user =model('SamsInvoiceDetail')::where('invoice_id',$invoice->id)->sum('num_of_user');
            
            $package_id = $invoice->package_id; 

            if($invoice->invoice_type == 'Addon'){
                
                $current_month = (int)date('m');
                $current_date = date("Y-m-d");
                $end_months = ($current_month+$invoice->pricing_period)-1;

                $com_package_info = model('CompanyPackage')::where('company_id', $invoice->company_id)
                ->where('expired_date', '>=', $current_date)
                ->where('billing_month', '>=', $current_month)
                ->where('billing_month', '<=', $end_months)
                ->pluck('id')->toArray();

                foreach($com_package_info as $key=>$val){
                    $package_upd = model('CompanyPackage')::find($val);
                    $package_upd->num_of_user = $package_upd->num_of_user + $total_user;
                    $package_upd->num_of_email = $total_user != 0 ? $package_upd->num_of_email + ($total_user*1000) : $package_upd->num_of_email + $last_cp->num_of_email;
                    $package_upd->num_of_storage = $total_user != 0 ? $package_upd->num_of_storage + ($total_user * 2) : $package_upd->num_of_storage;
                    $package_upd->package_id= $package_id;
                    $package_upd->update();
                }
            }else{
                $single_price = $invoice->net_total / $invoice->pricing_period;

                $com =model('Company')::find($invoice->company_id);
                
                $com->expired_date = $new_end_date;
                $auto_invoice_date = new \Carbon\Carbon($com->expired_date);
                $com->is_trial=0;
                $com->auto_invoice_date= $auto_invoice_date->subDays(15)->format('Y-m-d');
                $com->is_invoice=0;
                
                $com->membership=$invoice->package_id;
                $com->package_id=$invoice->package_id;
                $com->update();

                $expired_date = \Carbon\Carbon::now()->addMonth($invoice->pricing_period)->toDateString();
                
                
                if($company->expired_date >= now()){
                    
                    for($i=0; $i< $invoice->pricing_period+1; $i++){
                        
                        $month = intval(\Carbon\Carbon::parse($new_start_date)->format('m'));
                        $year = intval(\Carbon\Carbon::parse($new_start_date)->format('Y'));
                        
                        $billing_month = $month + $i> 12?  ($month + $i) - 12 : $month + $i;
                        $billing_year =$month + $i>12 ? $year +1: $year;

                        $start_date = \Carbon\Carbon::parse($new_start_date)->addMonth($i)->toDateTimeString();
                    
                        model('CompanyPackage')::create([
                            'company_id'=>$invoice->company_id,
                            'name'=>$invoice->package->name,
                            'price'=>$single_price,
                            'expired_date'=>$new_end_date, // old_expiryDate + pricing period 
                            'num_of_office'=>$last_cp->num_of_office,
                            'num_of_user'=>$total_user,
                            'num_of_leads'=>$last_cp->num_of_leads,
                            'billing_month'=> $billing_month,
                            'billing_year'=> $billing_year,
                            'billing_start_datetime'=>$start_date,
                            'billing_end_datetime'=>\Carbon\Carbon::parse($start_date)->addMonth(1)->toDateTimeString(),
                            'num_of_email'=>$total_user * 1000,
                            'num_of_storage'=>$total_user * 2,
                            'package_id'=>$package_id,
                            'status'=>1,
                            'added_by'=>0
                        ]);

                    }
                    
                }else{
                    
                    $now = \Carbon\Carbon::now()->toDateString();
                    for($i=0; $i< $invoice->pricing_period+1; $i++){

                        $tmp_month = now()->month + $i;
                        $billing_month =now()->month + $i> 12? $tmp_month - 12 : now()->month + $i;
                        $billing_year =now()->month + $i>12?now()->year +1: now()->year;

                        model('CompanyPackage')::create([
                        'company_id'=>$invoice->company_id,
                        'name'=>$invoice->package->name,
                        'price'=>$single_price,
                        'expired_date'=>$expired_date, // old_expiryDate + pricing period 
                        'num_of_office'=>$last_cp->num_of_office,
                        'num_of_user'=>$total_user,
                        'num_of_leads'=>$last_cp->num_of_leads,
                        'billing_month'=> $billing_month,
                        'billing_year'=> $billing_year,
                        'billing_start_datetime'=>$now,
                        'billing_end_datetime'=>\Carbon\Carbon::parse($now)->addMonth(1)->toDateTimeString(),
                        'num_of_email'=>$total_user * 1000,
                        'num_of_storage'=>$total_user * 2,
                        'package_id'=>$package_id,
                        'status'=>1,
                        'added_by'=>0
                        ]);

                        $now = \Carbon\Carbon::parse($now)->addMonth(1)->toDateTimeString();

                    }
                        
                }
            }
                    
            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Invoice';
            $operation->summary     ='Payment method status change';
            $operation->action_type ='update';
            $operation->module_id   = $invoice->id; 
            $operation->user_id     = NULL;
            $operation->save();

            \DB::commit();

            return true;
    
        }catch(\Exception $e){
            \DB::rollback();
            info($e->getMessage());
        }

        return 'Something went wrong!';
    }
}