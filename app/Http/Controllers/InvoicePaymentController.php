<?php
   
namespace App\Http\Controllers;
   
use Illuminate\Http\Request;
use Session;
use Stripe;
use Auth;
use Crypt;

class InvoicePaymentController extends Controller
{
    public function index($id) {
        $decrypt_id = Crypt::decrypt($id);

        $invoice = model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find($decrypt_id);
        $bank_info = model('SamsBankAccount')::first();

        return view('invoice_payment.invoice_payment',compact('invoice','bank_info'));

    }


    public function payment_success(Request $req) {
        // dd($req->all());

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        try{

          $session = $stripe->checkout->sessions->retrieve($req->session_id); 
          
        //   dd($session->payment_method_types[0]);

          if($session->payment_status=='paid'){

            $metadata=$session->metadata;
    
            // model('SamsInvoice')::where('id', $metadata->invoice_id)->update([
            //     'payment_status'=> 'Paid',
            //     'payment_method'=> $session->payment_method_types[0] == 'card' ? 'Credit Card' : NULL
            // ]);

            // $invoice = model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find($metadata->invoice_id);
            $bank_info = model('SamsBankAccount')::first();


            $invoices = model('SamsInvoice')::with('package')->find($metadata->invoice_id);

            $com_package_last_entry = model('CompanyPackage')::where('company_id', $invoices->company_id)->whereNull('deleted_at')->orderBy('id', 'DESC')->first();
            if($com_package_last_entry){

                $new_start_date = \Carbon\Carbon::parse($com_package_last_entry->expired_date)->addDays(1)->format('Y-m-d');
                // return $new_start_date;
            }

            $invoices->payment_date =now();
            $invoices->payment_method = $session->payment_method_types[0] == 'card' ? 'Credit Card' : NULL;
            $invoices->payment_status ='Paid';
            $invoices->start_date = $new_start_date ? $new_start_date : date("Y-m-d");  // old expire date + 1 day
            $invoices->end_date = $new_start_date ? \Carbon\Carbon::parse($new_start_date)->addMonths($invoices->pricing_period)->format('Y-m-d') : \Carbon\Carbon::now()->addMonth($invoices->pricing_period); // new start date + pricing period
            $invoices->update(); 


            if($invoices->invoice_type != 'Addon'){
                $new_exp_date = \Carbon\Carbon::now()->addMonth($invoices->pricing_period)->toDateString();
                $company =model('Company')::find($invoices->company_id);
                $company->is_trial =0;
                $company->is_invoice=0;
                $company->membership =$invoices->package_id;
                $company->package_id =$invoices->package_id;
                $company->expired_date =$new_exp_date;
                $company->update();
            }
           
            $last_cp =model('SamsInvoiceDetail')::where('invoice_id',$invoices->id)->orderBy('id','asc')->first();
            $total_user =model('SamsInvoiceDetail')::where('invoice_id',$invoices->id)->sum('num_of_user');
            $package_id = $invoices->package_id; 

            if($invoices->invoice_type == 'Addon'){
                
                $current_month = (int)date('m');
                $current_date = date("Y-m-d");
                $end_months = ($current_month+$invoices->pricing_period)-1;

                $com_package_info = model('CompanyPackage')::where('company_id', $invoices->company_id)->where('expired_date', '>=', $current_date)->where('billing_month', '>=', $current_month)->where('billing_month', '<=', $end_months)->pluck('id')->toArray();

                foreach($com_package_info as $key=>$val){
                    $package_upd = model('CompanyPackage')::find($val);
                    $package_upd->num_of_user = $package_upd->num_of_user + $total_user;
                    $package_upd->package_id = $invoices->package_id;
                    $package_upd->num_of_email = $package_upd->num_of_email + $last_cp->num_of_email;
                    $package_upd->package_id= $package_id;
                    $package_upd->update();
                }
            }else{

                for($i=0; $i< $invoices->pricing_period; $i++){
                    
                    $expired_date = \Carbon\Carbon::now()->addMonth($invoices->pricing_period)->toDateString();

                    if($com_package_last_entry){
                        if($com_package_last_entry->expired_date >= now()){
                            
                            $billing_month = $com_package_last_entry->billing_month + $i> 12? 1: $com_package_last_entry->billing_month;
                            $billing_year =$com_package_last_entry->billing_month + $i>12?$com_package_last_entry->billing_year +1: now()->year;

                            $expired_date =\Carbon\Carbon::parse($com_package_last_entry->expired_date)->addMonth($invoices->pricing_period)->toDateString();
                        
                        }else{
                            $billing_month =now()->month + $i> 12? 1: now()->month + $i;
                            $billing_year =now()->month + $i>12?now()->year +1: now()->year;
                            
                        }
                        
                    }
                    else{
                        $billing_month =now()->month + $i> 12? 1: now()->month + $i;
                        $billing_year =now()->month + $i>12?now()->year +1: now()->year;
                    }
                  
                    model('CompanyPackage')::create([
                        'company_id'=>$invoices->company_id,
                        'name'=>$invoices->package->name,
                        'price'=>$last_cp->price,
                        'expired_date'=>$expired_date, // old_expiryDate + pricing period 
                        'num_of_office'=>$last_cp->num_of_office,
                        'num_of_user'=>$total_user,
                        'num_of_leads'=>$last_cp->num_of_leads,
                        'billing_month'=> $billing_month,
                        'billing_year'=> $billing_year,
                        'num_of_email'=>$last_cp->num_of_email,
                        'num_of_storage'=>$last_cp->num_of_storage,
                        'package_id'=>$package_id,
                        'status'=>1,
                        'added_by'=>0
                    ]);
                }
            }
                
            $operation=new \App\Models\AdminCrudOperation;
            $operation->module_type ='Invoice';
            $operation->summary     ='Payment method status change';
            $operation->action_type ='update';
            $operation->module_id   = $invoices->id; 
            $operation->user_id     = NULL;
            $operation->save();

            return view('invoice_payment.invoice_payment_success',compact('invoice','bank_info'));

          }

        }catch(\Exception $e){
            info($e);
        }


    }


    public function payment_cancel(Request $req) {
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        try{
            
            $session = $stripe->checkout->sessions->retrieve($req->session_id);      
            
            if($session->payment_status=='unpaid'){
            
              $metadata=$session->metadata;
                // dd($metadata);
              $invoice = model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find($metadata->invoice_id);
                $bank_info = model('SamsBankAccount')::first();

                // return view('invoice_payment.invoice_payment_success',compact('invoice','bank_info'));
        
                return view('invoice_payment.invoice_payment_cancel',compact('invoice','bank_info'));
            }
        }catch(\Exception $e){
            
        }
    }

    public function invoice_payment_post(Request $request){
        
        $id = Crypt::decrypt($request->invoice_id);
        $invoice=model('SamsInvoice')::find($id);

        if(empty($invoice)){
            return back()->with('error', 'Incorrect Informations!');
        }else{

            $total = $invoice->grand_total;
            // $stripe = new \Stripe\StripeClient('sk_test_4eC39HqLyjWDarjtT1zdp7dc');
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

            $id = Crypt::encrypt($request->invoice_id);

            $checkout_session = $stripe->checkout->sessions->create([
              'line_items'=>[[
                'price_data'=>[
                  'currency'=>'gbp',
                  'product_data'=>[
                    "name"=>"Invoice No. #{$invoice->invoice_no} paid for {$invoice->package->name} package from {$invoice->company->name}",
                  ],
                  'unit_amount' => round((float)$total) * 100
                ],
                'quantity' => 1
              ]],
              'mode' => 'payment',
              'success_url' => url('invoice-payment-success')."?session_id={CHECKOUT_SESSION_ID}",
              'cancel_url' => url('invoice-payment-cancel')."?session_id={CHECKOUT_SESSION_ID}",
              //'client_reference_id'=>$invoice->id,
              'metadata'=>[
                'invoice_id'=>$invoice->id
              ]
            ]);
            
            header("HTTP/1.1 303 See Other");
            header("Location: " . $checkout_session->url);
            exit;

        }

    }
}