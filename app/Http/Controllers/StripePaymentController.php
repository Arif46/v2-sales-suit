<?php
   
namespace App\Http\Controllers;
   
use Illuminate\Http\Request;
use Session;
use Stripe;
use Auth;
use App\Models\BillingHistory;
use App\Models\CurrentInvoice;
   
class StripePaymentController extends Controller
{
    
    public function __construct(){

        $this->middleware('agent');

    }
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe()
    {
        $agent = Auth::guard('agent')->user();
        $pending_billing = BillingHistory::where('company_id',$agent->company_id)->where('status',0)->first();
        if($pending_billing){
            $billing = $pending_billing;
            return view('agent.stripe',compact('billing'));
        }
    }
  
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripePost(Request $request)
    {
        $agent = Auth::guard('agent')->user();
        $billing = BillingHistory::where('company_id',$agent->company_id)->where('status',0)->findOrFail($request->billing);
        if($billing){
            Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            Stripe\Charge::create ([
                    "amount" => (float)$billing->to_be_paid,
                    "currency" => "gbp",
                    "source" => $request->stripeToken,
                    "description" => "Test payment from http://samsglobal.co.uk." 
            ]);

            $billing->status = 1;
            $billing->payment_date = date('Y-m-d H:m:s', time());
            $billing->update();

            $invoices = $billing->invoices()->pluck('invoice_id')->toArray();
            if(count($invoices) > 0){
                foreach ($invoices as $key => $id) {
                    $current_invoice = CurrentInvoice::find($id);
                    $current_invoice->status = 1;
                    $current_invoice->update();
                }
            }
      
            Session::flash('success', 'Payment successful!');
              
            return redirect()->action('Agent\PaymentController@billing_history');
        }else{
            Session::flash('alert', 'Incorrect Informations!');
              
            return back();
        }
    }

}