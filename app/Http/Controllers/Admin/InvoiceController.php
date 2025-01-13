<?php

namespace App\Http\Controllers\Admin;

use App\Exports\InvoicePdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Session;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function invoice_list(Request $req)
    { 
        $auth_user = auth_user('admin');
        $carbon =new Carbon;
        $invoices = model('SamsInvoice')::OrderBy(
        	'created_at', 'DESC');

        $req->flash();  

        if($req->invoice_date){
            $data_query = explode("to",$req->invoice_date);
            $from_date  = date('d-m-Y', strtotime($data_query[0]));
            $to_date    = date('d-m-Y', strtotime($data_query[1]));
            $from_invoice_date =$carbon->parse($from_date)->toDateString();
            $to_invoice_date =$carbon->parse($to_date)->toDateString(); 
            $invoices->whereRaw("Date(invoice_date) >= ? AND Date(invoice_date) <= ?", [$from_invoice_date, $to_invoice_date]); 
            //$invoices->whereDate('invoice_date', '>=',Carbon::parse($req->invoice_date)->toDateString());
        }

        
        if($req->renewal_date){
            $data_query = explode("to",$req->renewal_date);
            $from_date  = date('d-m-Y', strtotime($data_query[0]));
            $to_date    = date('d-m-Y', strtotime($data_query[1]));
            $from_renewal_date =$carbon->parse($from_date)->toDateString();
            $to_renewal_date =$carbon->parse($to_date)->toDateString(); 
            $invoices->whereRaw("Date(payment_date) >= ? AND Date(payment_date) <= ?", [$from_renewal_date, $to_renewal_date])
            ->where('payment_term','renew'); 
            //$invoices->whereDate('invoice_date', '>=',Carbon::parse($req->invoice_date)->toDateString());
        }

        if($req->payment_date){
            $data_query = explode("to",$req->payment_date);
            $from_date  = date('d-m-Y', strtotime($data_query[0]));
            $to_date    = date('d-m-Y', strtotime($data_query[1]));
            $from_payment_date =$carbon->parse($from_date)->toDateString();
            $to_payment_date =$carbon->parse($to_date)->toDateString(); 
            $invoices->whereRaw("Date(payment_date) >= ? AND Date(payment_date) <= ?", [$from_payment_date, $to_payment_date]); 
            //$invoices->whereDate('invoice_date', '>=',Carbon::parse($req->invoice_date)->toDateString());
        }

        if($req->expired_date){
            $data_query = explode("to",$req->expired_date);
            $from_date  = date('d-m-Y', strtotime($data_query[0]));
            $to_date    = date('d-m-Y', strtotime($data_query[1]));
            $from_expired_date =$carbon->parse($from_date)->toDateString();
            $to_expired_date =$carbon->parse($to_date)->toDateString();  
            $f_company_id =model('Company')::whereRaw("Date(expired_date) >= ? AND Date(expired_date) <= ?", [$from_expired_date, $to_expired_date])->pluck('id');
            //$f_company_id =model('Company')::whereDate('expired_date', '>=',Carbon::parse($req->expired_date))->pluck('id');
            $invoices->whereIn('company_id',$f_company_id);
        }

        // if($req->date_from && $req->date_to){

        //     $invoices->whereDate('created_at', '>=',Carbon::parse($req->date_from))
        //                 ->whereDate('created_at', '<=',Carbon::parse($req->date_to)); 
        // }
        // if($req->date_from){
        //    $invoices->whereDate('created_at', '>=',Carbon::parse($req->date_from)); 

        // }

        // if($req->date_to){
        //    $invoices->whereDate('created_at', '<=',Carbon::parse($req->date_to));
        // }



        if($req->franchise){

            $f_company_id =model('Company')::where('franchise_id',$req->franchise)->pluck('id');

            $invoices->whereIn('company_id', $f_company_id);
            
        }

        if($req->client_name){

            $f_company_id =model('Company')::where('name', 'like', "%{$req->client_name}%")->pluck('id');

            $invoices->whereIn('company_id', $f_company_id); 

        }

        
        if($req->invoice_status){

            $invoices->whereIn('payment_status', $req->invoice_status);
            
        }else{
            $invoices->where('payment_status', '!=', 'Cancelled');
        }

        if($req->pay_method){

            $invoices->where('payment_method', $req->pay_method);
            
        } 

        if($req->package){

            $invoices->where('package_id', $req->package);
            
        }

        if($auth_user->id == 65){

            $invoices->where('company_id', 7);
            
        }

        $invoices=$invoices->paginate(50);

        $data=[

            'page_sl'=>new \App\Helpers\PageSL($invoices),

            'invoices'=>$invoices, 

            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'),

            'franchise' => model('FranchiseCompany')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id') 
        ];  
        
        return view('admin.invoice.list', $data);
    }

    public function invoice_details()
    {
        return view('admin.invoice.details');
    }


    public function invoiceExcelDownload(Request $req){

        $page = $req->page;

        $req->flash();

        $invoices = model('SamsInvoice')::OrderBy(
            'created_at', 'DESC');



        if($req->invoice_date){
            $invoices->whereDate('invoice_date', '>=',Carbon::parse($req->invoice_date)->toDateString());
        }

        if($req->expired_date){
            $f_company_id =model('Company')::whereDate('expired_date', '>=',Carbon::parse($req->expired_date))->pluck('id');
            $invoices->whereIn('company_id',$f_company_id);
        }

        if($req->date_from && $req->date_to){

            $invoices->whereDate('created_at', '>=',Carbon::parse($req->date_from))
                        ->whereDate('created_at', '<=',Carbon::parse($req->date_to)); 
        }
        if($req->date_from){
           $invoices->whereDate('created_at', '>=',Carbon::parse($req->date_from)); 

        }

        if($req->date_to){
           $invoices->whereDate('created_at', '<=',Carbon::parse($req->date_to));
        }

        if($req->franchise){

            $f_company_id =model('Company')::where('franchise_id',$req->franchise)->pluck('id');

            $invoices->whereIn('company_id', $f_company_id);
            
        }

        if($req->client_name){

            $f_company_id =model('Company')::where('name', 'like', "%{$req->client_name}%")->pluck('id');

            $invoices->whereIn('company_id', $f_company_id); 

        }


        if($req->invoice){

            $invoices->where('payment_status', $req->invoice);
            
        } 

        if($req->package){

            $invoices->where('package_id', $req->package);
            
        }

        $invoices=$invoices->paginate(50);

        $data=[]; 

        foreach ($invoices as $key => $value) { 
            if($value->package_id ==2)
            {
                $package = 'P';
            }elseif($value->package_id ==3){
                $package = 'E';
            }

            if($value->payment_status == 'Due')  
            {  
                $due_date =date('d M Y',strtotime(cn($value,'company.expired_date','')));  
            }

            if(!empty($value->payment_date)){
                $payment_date =date('d M Y',strtotime($value->payment_date));
            }else{
                $payment_date ='';  
            }

            $data[]=[
                'invoice_no'=>$value->invoice_no,
                'company_id' =>$value->company->name ."\r\n". date('d M Y',strtotime($value->company->expired_date)),
                'franchise' =>$value->company->franchise->name, 
                'package_id'=>$package, 
                'pricing_period'=>$value->pricing_period.''.M, 
                'invoice_date'=>date('d M Y',strtotime($value->invoice_date)), 
                'expired_date'=>$due_date, 
                'payment_date'=>$payment_date, 
                'grand_total'=>round($value->grand_total), 
                'payment_status'=>$value->payment_status, 
                
           ];
           
        }

        $invoices = collect($data);

        return (new FastExcel($invoices))->download('invoice.xlsx', function ($row) {
                                                                         
            return [
                'Invoice No' => $row['invoice_no'],
                'Company Name' => $row['company_id'],
                'Franchise' => $row['franchise'], 
                'Package Name' => $row['package_id'], 
                'Pricing Duration' => $row['pricing_period'], 
                'Invoice Date' => $row['invoice_date'], 
                'Due Date' => $row['expired_date'], 
                'Date Of Payment' => $row['payment_date'], 
                'Amount' => $row['grand_total'], 
                'Payment Status' => $row['payment_status'], 
            ];
        });
    }



    public function invoice_report(Request $req,$page){ 

        $req->flash();
        $carbon=new \Carbon\Carbon;
        $lists=[];
        $year_01 = $req->year?$req->year:date('Y');
        $year_02 = $year_01 - 1;
        $year_03 = $year_01 - 2;
        $year_01_ary = [];
        $year_01_total = 0;
        $year_02_ary = [];
        $year_02_total = 0;
        $year_03_ary = [];
        $year_03_total = 0;
        $company_wise_ary = [];
        $pricing_period_wise_ary = [];
        $package_wise_ary = [];
        $current_year_total = 0;
        $month_wise_paid_ary = [];
        $month_wise_due_ary = [];
        $month_wise_new_paid_ary = [];
        $month_wise_new_due_ary = [];
        $month_wise_renew_paid_ary = [];
        $month_wise_renew_due_ary = [];
        $all_month_wise_paid_ary = [];
        $all_month_wise_paid_amount_ary = [];
        $total_amount = 0;
        $total_paid_amount = 0;
        $total_due_amount = 0;

        $paid_new_details =[];  
        $paid_payment_status =""; 
        $paid_payment_term ="";

        $due_new_details =[];  
        $due_payment_status =""; 
        $due_payment_term ="";

        $month_wise_paid_details=[]; 
        $month_wise_paid_payment_status=""; 
        $month_wise_paid_payment_term="";


        $month_wise_due_details=[]; 
        $month_wise_due_payment_status=""; 
        $month_wise_due_payment_term="";

        $renew_paid_details=[]; 
        $renew_paid_payment_status=""; 
        $renew_paid_payment_term="";

        $renew_due_details=[]; 
        $renew_due_payment_status=""; 
        $renew_due_payment_term="";

        // summary
        $monthwise_sb_ary =[]; 
        $monthwise_lost_sb_ary =[]; 
        
        // dd($req->year, $page);

        if($page =='final-report'){
            $invoice_query = model('SamsInvoice')::whereIn(
                'payment_status', ['Paid','Due']
            );

            $data_current_year = (clone $invoice_query)->whereYear('payment_date', $year_01)->get();
            $data_year_02 = (clone $invoice_query)->whereYear('payment_date', $year_02)->get();
            $data_year_03 = (clone $invoice_query)->whereYear('payment_date', $year_03)->get();

            foreach($data_current_year as $key=>$val){
                
                $year_01_total += $val->grand_total;

                if($val->payment_date >= "$year_01-01-01" && $val->payment_date <= "$year_01-01-31"){
                    $year_01_ary['January']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['January']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['January']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['January']['addon'] +=1;
                    }

                }elseif($val->payment_date >= "$year_01-02-01" && $val->payment_date <= "$year_01-02-31") {
                    $year_01_ary['February']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['February']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['February']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['February']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-03-01" && $val->payment_date <= "$year_01-03-31") {
                    $year_01_ary['March']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['March']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['March']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['March']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-04-01" && $val->payment_date <= "$year_01-04-31") {
                    $year_01_ary['April']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['April']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['April']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['April']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-05-01" && $val->payment_date <= "$year_01-05-31") {
                    $year_01_ary['May']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['May']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['May']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['May']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-06-01" && $val->payment_date <= "$year_01-06-31") {
                    $year_01_ary['June']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['June']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['June']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['June']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-07-01" && $val->payment_date <= "$year_01-07-31") {
                    $year_01_ary['July']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['July']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['July']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['July']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-08-01" && $val->payment_date <= "$year_01-08-31") {
                    $year_01_ary['August']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['August']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['August']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['August']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-09-01" && $val->payment_date <= "$year_01-09-31") {
                    $year_01_ary['September']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['September']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['September']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['September']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-10-01" && $val->payment_date <= "$year_01-10-31") {
                    $year_01_ary['October']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['October']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['October']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['October']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-11-01" && $val->payment_date <= "$year_01-11-31") {
                    $year_01_ary['November']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['November']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['November']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['November']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_01-12-01" && $val->payment_date <= "$year_01-12-31") {
                    $year_01_ary['December']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_01_ary['December']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_01_ary['December']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_01_ary['December']['addon'] +=1;
                    }
                }
            }

            foreach($data_year_02 as $key=>$val){
                
                $year_02_total += $val->grand_total;

                if($val->payment_date >= "$year_02-01-01" && $val->payment_date <= "$year_02-01-31"){
                    $year_02_ary['January']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['January']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['January']['renew'] += 1;
                    }

                }elseif($val->payment_date >= "$year_02-02-01" && $val->payment_date <= "$year_02-02-31") {
                    $year_02_ary['February']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['February']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['February']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-03-01" && $val->payment_date <= "$year_02-03-31") {
                    $year_02_ary['March']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['March']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['March']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-04-01" && $val->payment_date <= "$year_02-04-31") {
                    $year_02_ary['April']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['April']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['April']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-05-01" && $val->payment_date <= "$year_02-05-31") {
                    $year_02_ary['May']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['May']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['May']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-06-01" && $val->payment_date <= "$year_02-06-31") {
                    $year_02_ary['June']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['June']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['June']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-07-01" && $val->payment_date <= "$year_02-07-31") {
                    $year_02_ary['July']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['July']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['July']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-08-01" && $val->payment_date <= "$year_02-08-31") {
                    $year_02_ary['August']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['August']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['August']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-09-01" && $val->payment_date <= "$year_02-09-31") {
                    $year_02_ary['September']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['September']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['September']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-10-01" && $val->payment_date <= "$year_02-10-31") {
                    $year_02_ary['October']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['October']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['October']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-11-01" && $val->payment_date <= "$year_02-11-31") {
                    $year_02_ary['November']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['November']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['November']['renew'] += 1;
                    }
                }elseif($val->payment_date >= "$year_02-12-01" && $val->payment_date <= "$year_02-12-31") {
                    $year_02_ary['December']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_02_ary['December']['new'] += 1;    
                    }elseif($val->invoice_type == 'Addon'){
                        $year_02_ary['December']['addon'] += 1;
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_02_ary['December']['renew'] += 1;
                    }
                }
            } 

            foreach($data_year_03 as $key=>$val){
                
                $year_03_total += $val->grand_total;

                if($val->payment_date >= "$year_03-01-01" && $val->payment_date <= "$year_03-01-31"){
                    $year_03_ary['January']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['January']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['January']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['January']['addon'] +=1;
                    }

                }elseif($val->payment_date >= "$year_03-02-01" && $val->payment_date <= "$year_03-02-31") {
                    $year_03_ary['February']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['February']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['February']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['February']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-03-01" && $val->payment_date <= "$year_03-03-31") {
                    $year_03_ary['March']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['March']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['March']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['March']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-04-01" && $val->payment_date <= "$year_03-04-31") {
                    $year_03_ary['April']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['April']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['April']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['April']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-05-01" && $val->payment_date <= "$year_03-05-31") {
                    $year_03_ary['May']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['May']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['May']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['May']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-06-01" && $val->payment_date <= "$year_03-06-31") {
                    $year_03_ary['June']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['June']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['June']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['June']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-07-01" && $val->payment_date <= "$year_03-07-31") {
                    $year_03_ary['July']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['July']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['July']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['July']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-08-01" && $val->payment_date <= "$year_03-08-31") {
                    $year_03_ary['August']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['August']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['August']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['August']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-09-01" && $val->payment_date <= "$year_03-09-31") {
                    $year_03_ary['September']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['September']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['September']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['September']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-10-01" && $val->payment_date <= "$year_03-10-31") {
                    $year_03_ary['October']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['October']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['October']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['October']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-11-01" && $val->payment_date <= "$year_03-11-31") {
                    $year_03_ary['November']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['November']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['November']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['November']['addon'] +=1;
                    }
                }elseif($val->payment_date >= "$year_03-12-01" && $val->payment_date <= "$year_03-12-31") {
                    $year_03_ary['December']['atm'] += $val->grand_total;
                    
                    if($val->payment_term == 'new' && $val->invoice_type == 'Package'){
                        $year_03_ary['December']['new'] += 1;    
                    }
                    elseif($val->payment_term == 'renew' && $val->invoice_type == 'Package'){
                        $year_03_ary['December']['renew'] += 1;
                    }elseif($val->invoice_type == 'Addon'){
                        $year_03_ary['December']['addon'] +=1;
                    }
                }
            }            
        }elseif($page =='yearly-subscriber-details'){

            $month_wise_paid = \DB::Select("SELECT `pricing_period`, MONTH(`payment_date`) as month , count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Paid' and YEAR(`payment_date`) = $year_01 group BY `pricing_period`, MONTH(`payment_date`)"); 

            $month_wise_paid_details = model('SamsInvoice')::where('payment_status','Paid')->whereYear('payment_date', $year_01)->first();   

            $month_wise_paid_payment_status = $month_wise_paid_details->payment_status; 
            $month_wise_paid_payment_term = $month_wise_paid_details->payment_term;

            $month_wise_due = \DB::Select("SELECT `pricing_period`, MONTH(`created_at`) as month , count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Due' and YEAR(`created_at`) = $year_01 group BY `pricing_period`, MONTH(`created_at`)");

            $month_wise_due_details = model('SamsInvoice')::where('payment_status','Due')->whereYear('created_at', $year_01)->first();    
             
            $month_wise_due_payment_status = $month_wise_due_details->payment_status; 
            $month_wise_due_payment_term = $month_wise_due_details->payment_term;

            $current_year_total = model('SamsInvoice')::where('payment_status', 'Paid')->whereYear('payment_date', $year_01)->sum('grand_total');
            $current_year_paid = \DB::Select("SELECT `company_id`, `pricing_period`, count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Paid' and YEAR(`payment_date`) = $year_01 group BY `company_id`, `pricing_period`");
            $current_year_paid_package = \DB::Select("SELECT `company_id`, `package_id`, count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Paid' and YEAR(`payment_date`) = $year_01 group BY `company_id`, `package_id`");


            $month_wise_paid_new = \DB::Select("SELECT `package_id`, MONTH(`payment_date`) as month , count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Paid' and `payment_term` = 'new' and YEAR(`payment_date`) = $year_01 group BY `package_id`, MONTH(`payment_date`)");  

            $paid_new_details = model('SamsInvoice')::where('payment_status', 'Paid')->where('payment_term', 'new')->whereYear('payment_date', $year_01)->first();   
            
            $paid_payment_status = $paid_new_details->payment_status; 
            $paid_payment_term = $paid_new_details->payment_term;
             
           

          /*   $month_wise_due_new = \DB::Select("SELECT `package_id`, MONTH(`created_at`) as month , COUNT(DISTINCT 'company_id') as 'count' from sams_invoices WHERE `payment_status`= 'Due' and `payment_term` = 'new' and YEAR(`created_at`) = $year_01 group BY `package_id`, MONTH(`created_at`)");  */
          

            $due_new_details = model('SamsInvoice')::where('payment_status', 'Due')->where('payment_term', 'new')->whereYear('created_at', $year_01)->first();  
             
            $due_payment_status = $due_new_details->payment_status; 
            $due_payment_term = $due_new_details->payment_term; 

            $month_wise_paid_renew = \DB::Select("SELECT `package_id`, MONTH(`payment_date`) as month , count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Paid' and `payment_term` = 'renew' and YEAR(`payment_date`) = $year_01 group BY `package_id`, MONTH(`payment_date`)");

            $renew_paid_details = model('SamsInvoice')::where('payment_status', 'Paid')->where('payment_term', 'renew')->whereYear('payment_date', $year_01)->first();   
            
            $renew_paid_payment_status = $renew_paid_details->payment_status; 
            $renew_paid_payment_term = $renew_paid_details->payment_term;

            $month_wise_due_renew = \DB::Select("SELECT `package_id`, MONTH(`created_at`) as month , count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Due' and `payment_term` = 'renew' and YEAR(`created_at`) = $year_01 group BY `package_id`, MONTH(`created_at`)"); 

            $renew_due_details = model('SamsInvoice')::where('payment_status', 'Due')->where('payment_term', 'renew')->whereYear('created_at', $year_01)->first();   
            
            $renew_due_payment_status = $renew_due_details->payment_status; 
            $renew_due_payment_term = $renew_due_details->payment_term;
 

            foreach($month_wise_paid_new as $key=>$val){
                $month_wise_new_paid_ary[$val->package_id][$val->month] = $val->count;
                // dd($month_wise_paid_new_ids);
            }
            $package_items=model('Package')::where('id','>',1)->where('status',1)->pluck('id');
            foreach($package_items as $package_item){
                for($j=1; $j<13; $j++){
                    $month_wise_new_due_ary[$package_item][$j] = model('SamsInvoice')::
                    where('payment_status', 'Due')->where('payment_term', 'new')->whereYear('created_at', $year_01)->whereMonth('created_at', $j)->where('package_id',$package_item)->groupBy('package_id')->distinct('company_id')->count('company_id');
                }
            }
            
           

            foreach($month_wise_paid_renew as $key=>$val){
                $month_wise_renew_paid_ary[$val->package_id][$val->month] = $val->count;
            }

            foreach($month_wise_due_renew as $key=>$val){
                $month_wise_renew_due_ary[$val->package_id][$val->month] = $val->count;
            }

            // dd($month_wise_paid_new, $month_wise_due_new, $month_wise_paid_renew, $month_wise_due_renew);

            foreach($month_wise_paid as $key=>$val){
                $month_wise_paid_ary[$val->pricing_period][$val->month] = $val->count;
            } 
            

            /* old code    
            foreach($month_wise_due as $key=>$val){
                $month_wise_due_ary[$val->pricing_period][$val->month] = $val->count;
            } */
            $pricing_items=[1,3,6,12];
            foreach($pricing_items as $package_item){
                for($j=1; $j<13; $j++){
                    $month_wise_due_ary[$package_item][$j] = model('SamsInvoice')::
                    where('payment_status', 'Due')->whereYear('created_at', $year_01)->whereMonth('created_at', $j)->where('pricing_period',$package_item)->groupBy('pricing_period')->distinct('company_id')->count('company_id');
                }
            }

            // dd($month_wise_paid, $month_wise_paid_ary, $month_wise_due_ary, $month_wise_due);

            foreach($current_year_paid as $key=>$val){
                $company_wise_ary[$val->company_id][] = $val;
            }

            foreach($current_year_paid as $key=>$val){
                $pricing_period_wise_ary[$val->pricing_period][] = $val;
            }

            foreach($current_year_paid_package as $key=>$val){
                $package_wise_ary[$val->package_id][] = $val;
            } 
             
        }elseif($page=='package-wise-breakdown'){
            $month_wise_paid = \DB::Select("SELECT MONTH(`payment_date`) as month , count('*') as 'count' from sams_invoices WHERE `payment_status`= 'Paid' and YEAR(`payment_date`) = $year_01 group BY MONTH(`payment_date`)");

            $month_wise_paid_amount = \DB::Select("SELECT MONTH(`payment_date`) as month , SUM(grand_total) as 'amount' from sams_invoices WHERE `payment_status`= 'Paid' and YEAR(`payment_date`) = $year_01 group BY month");

            $total_amount = model('SamsInvoice')::whereYear('payment_date', $year_01)->sum('grand_total');
            $total_paid_amount = model('SamsInvoice')::where('payment_status', 'Paid')->whereYear('payment_date', $year_01)->sum('grand_total');
            $total_due_amount = model('SamsInvoice')::where('payment_status', 'Due')->whereYear('payment_date', $year_01)->sum('grand_total');

            // dd($month_wise_paid, $month_wise_paid_amount);
            foreach($month_wise_paid as $key=>$val){
                $all_month_wise_paid_ary[$val->month] = $val->count;
            }

            foreach($month_wise_paid_amount as $key=>$val){
                $all_month_wise_paid_amount_ary[$val->month] = $val->amount;
            }
        }elseif($page=='summary'){

            // Subscribe Report

            $package_type = $req->package_type;
            if($package_type ==1){
                $package_id =[3];  //3 =Enterprise
            }else{
                $package_id =[6,3];  // 6 =Micro; 3 =Enterprise
            }

            $package_year = $req->year_01;
            if($package_year){
                $year_01 = $package_year;
            }

            $subs_types=[
                [
                    'type'=>'renew',
                    'label'=>'Renewed', 
                    'months'=>[]
                ],
                [
                    'type'=>'new',
                    'label'=>'New Subscriber', 
                    'months'=>[]
                ],
                [
                    'type'=>'lost',
                    'label'=>'Lost Subscriber', 
                    'months'=>[]
                ],
                [
                    'type'=>'dropouts',
                    'label'=>'Trial Dropouts', 
                    'months'=>[]
                ],
                [
                    'type'=>'column_total',
                    'label'=>'Total', 
                    'months'=>[]
                ]
            ];
 

            $months=months();

            foreach($subs_types as $i=>$row){ 
                
                $total=0;

                foreach($months as $key=>$month){  

                    $sbs_qb =\DB::table('sams_invoices')
                    ->where('invoice_type','Package')
                    ->whereMonth(
                        'payment_date', $key
                    )->whereYear(
                        'payment_date', $year_01
                    )->whereIn(
                        'payment_status', ['Paid','Due']
                    );

                    if($row['type'] == 'renew'){

                        $company_ids=$sbs_qb->where(
                            'payment_term', 'renew'
                        )->distinct('company_id')->pluck('company_id'); 

                        //dd($company_ids);

                        $subs_types[$i]['months'][$key]=$company_ids->count();
                        $total+=$company_ids->count();

                    }elseif($row['type'] =='new'){
                        
                        $company_ids=$sbs_qb->where(
                            'payment_term', 'new'
                        )->distinct('company_id')->pluck('company_id');  

                        $subs_types[$i]['months'][$key]=$company_ids->count();
                        $total+=$company_ids->count();

                    }elseif($row['type']=='lost'){
                        //only paid or due;
                        // $company_ids=$sbs_qb->pluck('company_id');
                        //dd($company_ids);
        
                        $lost_company_ids=model('Company')::whereIn('apply_preference_status',[1,3])
                        ->where('approval_status','Approved')
                        ->whereIn('membership',[2,3,6])
                        ->whereMonth(
                            'expired_date', $key
                        )->whereYear(
                            'expired_date', $year_01
                        )
                        ->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $subs_types[$i]['months'][$key]=$lost_company_ids->count();
                        $total+=$lost_company_ids->count();

                    }elseif($row['type']=='dropouts'){
                        //Trial but not paid or due;
        
                        $dropout_company_ids=model('Company')::whereIn('apply_preference_status',[1,3])
                        ->where('approval_status','Approved')
                        ->where('membership',1)
                        ->whereMonth(
                            'expired_date', $key
                        )->whereYear(
                            'expired_date', $year_01
                        )
                        ->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $subs_types[$i]['months'][$key]=$dropout_company_ids->count();
                        $total+=$dropout_company_ids->count();

                    }else{

                        $company_ids=\DB::table('sams_invoices')
                                    ->where('invoice_type','Package')
                                    ->whereMonth(
                                        'payment_date', $key
                                    )->whereYear(
                                        'payment_date', $year_01
                                    )->whereIn(
                                        'payment_term', ['new', 'renew']
                                    )->whereIn(
                                        'payment_status', ['Paid','Due']
                                    )->distinct('company_id')
                                    ->pluck('company_id');
        
                        // $lost_company_ids=model('Company')::whereIn(
                        //     'id', $company_ids
                        // )->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $lost_company_ids=model('Company')::whereIn('apply_preference_status',[1,3])
                        ->where('approval_status','Approved')
                        ->whereIn('membership',[2,3,6])
                        ->whereMonth(
                            'expired_date', $key
                        )->whereYear(
                            'expired_date', $year_01
                        )
                        ->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $dropout_company_ids=model('Company')::whereIn('apply_preference_status',[1,3])
                        ->where('approval_status','Approved')
                        ->where('membership',1)
                        ->whereMonth(
                            'expired_date', $key
                        )->whereYear(
                            'expired_date', $year_01
                        )
                        ->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $total_companies=$company_ids->count();
                        $total_lost=$lost_company_ids->count();
                        $total_lost += $dropout_company_ids->count();

                        // $subs_types[$i]['months'][$key]=($total_companies - $total_lost);
                        // $total+=($total_companies - $total_lost);

                        $subs_types[$i]['months'][$key]=$total_companies;
                        $total+=$total_companies;

                    } 
                }

                $subs_types[$i]['total']=$total;

            } 
           

            //Paid User Report

            $paid_user_type =[
                [
                    'type'=>'renew',
                    'label'=>'Renewed', 
                    'months'=>[]
                ],
                [
                    'type'=>'new',
                    'label'=>'New Users', 
                    'months'=>[]
                ],
                [
                    'type'=>'lost',
                    'label'=>'Lost Users',  
                    'months'=>[]
                ],[
                    'type'=>'column_total',
                    'label'=>'Total', 
                    'months'=>[]
                ],[
                    'type'=>'avarage',
                    'label'=>'Avg User per Subscriber', 
                    'months'=>[]
                ]
            ]; 
            
            foreach($paid_user_type as $i=>$row){
                $total =0;
                $avarage_total =0;
                foreach($months as $key=>$month){

                    $inv_qb=\DB::table('sams_invoices')->whereMonth(
                        'payment_date', $key
                    )->whereYear(
                        'payment_date', $year_01
                    );

                    if(in_array($row['type'],['renew','new'])){

                        $company_ids=(clone $inv_qb)->where(
                            'payment_term', $row['type']
                        )->whereIn(
                            'package_id',$package_id
                        )->where(
                            'payment_status', 'Paid'
                        )->pluck('company_id'); 

                        $paid_user_type[$i]['months'][$key]= $company_ids->count();
                        $total+= $company_ids->count();

                    }elseif($row['type']=='lost'){

                        $company_ids=(clone $inv_qb)->whereIn(
                            'payment_term', ['new', 'renew']
                        )->whereIn(
                            'package_id',$package_id
                        )->where(
                            'payment_status', 'Paid'
                        )->pluck('company_id');
                        
        
                        $lost_company_ids=model('Company')::whereIn(
                            'id', $company_ids
                        )->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $paid_user_type[$i]['months'][$key]=$lost_company_ids->count();  
                        $total+=$lost_company_ids->count();

                    }elseif($row['type']=='column_total'){

                        $company_ids=(clone $inv_qb)->where(
                            'payment_status', 'Paid'
                        )->whereIn(
                            'payment_term', ['new', 'renew']
                        )->whereIn(
                            'package_id',$package_id
                        )->pluck('company_id');
        
                        $lost_company_ids=model('Company')::whereIn(
                            'id', $company_ids
                        )->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $total_companies =$company_ids->count();
                        $total_lost_companies = $lost_company_ids->count();

                        $paid_user_type[$i]['months'][$key]=($total_companies - $total_lost_companies);
                        $total+=($total_companies - $total_lost_companies);
                        
                    }elseif($row['type']=='avarage'){ 
                        // Avarage User

                        $subs_ids=(clone $inv_qb)->whereIn(
                            'payment_term', ['new', 'renew']
                        )->pluck('company_id');
                        
                        $lost_subs_ids=model('Company')::whereIn(
                            'id', $subs_ids
                        )->whereDate('expired_date', '<', now()->toDateString())->pluck('id');

                        $total_subs=$subs_ids->count();
                        $lost_subs = $lost_subs_ids->count();

                        $sbs_total = ($total_subs - $lost_subs);

                        // Total User
                        $user_ids=(clone $inv_qb)->whereIn(
                            'payment_term', ['new', 'renew']
                        )->where(
                            'payment_status', 'Paid'
                        )->whereIn(
                            'package_id',$package_id
                        )->pluck('company_id');

                        $lost_user_ids=model('Company')::whereIn(
                            'id', $user_ids
                        )->whereDate('expired_date', '<', now()->toDateString())->pluck('id'); 

                        $total_users =$user_ids->count();
                        $lost_users = $lost_user_ids->count();

                        
                        $month_wise_total =($total_users - $lost_users); 
                          

                        $avg_total=0.00;
                        
                        if($month_wise_total > 0 && $sbs_total > 0){
                            $avg_total=($month_wise_total / $sbs_total);
                        }

                        $paid_user_type[$i]['months'][$key]=$avg_total;                        
                        $total+=$avg_total; 
                    } 
                }

                $paid_user_type[$i]['total']=$total;
              
            } 
            
            //Yearly Breakdown 
            // $yearly_breakdown= range($carbon->now()->year-3,$carbon->now()->year);
            // $data_summary = [];
                
        
            // foreach($yearly_breakdown as $row){
            //     $temp_row=['year'=> $row, 'months'=>[]];
            //     foreach($months as $key=>$month){
                 
            //       $company_ids=\DB::table('sams_invoices')->whereMonth(
            //             'payment_date', $key
            //         )->whereYear(
            //             'payment_date', $row
            //         )->pluck('company_id'); 
            //         array_push($temp_row['months'], [
            //             'users'=>model('Agent')::whereIn('company_id', $company_ids)->where('status',1)->count(),
            //             'sbs'=>$company_ids->count()

            //         ]);
            //     } 
                  
            //     array_push($data_summary, $temp_row);  
            // }

            $year_range = [
                'years'=>range($carbon->now()->year-3, $carbon->now()->year)
            ]; 

            

            $data_summary=[];

            foreach($year_range['years'] as $y=>$row){

                $data_summary[$y]['year']=$row; 

                $total_user=0;
                $total_subscriber =0;
                $avg_total =0;

                foreach($months as $key=>$month){

                    $query=\DB::table('sams_invoices')
                    ->where('invoice_type','Package')
                    ->whereMonth(
                        'payment_date', $key
                    )->whereYear(
                        'payment_date', $row
                    ); 

                    if($req->status == 1){
                        $query->where('payment_term','new');
                    }

                    if($req->status == 2){
                        $query->where('payment_term','renew');
                    }

                    if($req->status == 3){
                        $query->whereDate('payment_date','<',now());
                    }

                    $company_ids = (clone $query)->pluck('company_id');
                    $invoice_ids = (clone $query)->pluck('id');

                    
                    $total = model('SamsInvoiceDetail')::whereIn('type',['Package','User','Extra'])->whereIn('invoice_id',$invoice_ids)->sum('num_of_user');
                    

                    if($total > 0) $total_user = $total;
                    
                    $company_users_count =model('Agent')::whereIn(
                        'company_id', $company_ids
                    )->where('type',1)->where('status',1)->count();
                    
                    $sbs_user_count = $company_ids->count();
                    $avg =0.00;
                    if($total > 0 && $sbs_user_count > 0){
                        $avg = ($total / $sbs_user_count);
                    }


                    // $data_summary[$y]['months'][$key]['users']=$company_users_count;
                    $data_summary[$y]['months'][$key]['users']=$total;
                    $data_summary[$y]['months'][$key]['subscriber']=$sbs_user_count;
                    $data_summary[$y]['months'][$key]['avg']=round($avg);

                    $total_user +=$total; 
                    $total_subscriber +=$sbs_user_count;
                    //$avg_total +=$avg; 
                }
                
                $data_summary[$y]['total_user']=$total_user;
                $data_summary[$y]['total_subscriber']=$total_subscriber; 

                $data_summary[$y]['avg_total']=$total_user > 0 ? round($total_user / $total_subscriber) : 00;

            } 
            //dd($data_summary); 

            // Summary last 3 yeqars Graph Report

            
            $last_three_years =[
                'years'=>range($carbon->now()->year-2, $carbon->now()->year)
            ];

            $yearly_comparison_data =[];
            
            foreach($last_three_years['years'] as $y=>$row){   

                $tmp_data =['name'=>$row,'data'=>[]];
                foreach($months as $key=>$month){

                    $company_ids=\DB::table('sams_invoices')->whereMonth(
                        'payment_date', $key
                        )->whereYear(
                            'payment_date', $row
                        )->pluck('company_id'); 
    
                    $company_users_count =model('Agent')::whereIn(
                            'company_id', $company_ids
                        )->where('status',1)->count();
    
                    $sbs_user_count = $company_ids->count(); 
    
                    array_push($tmp_data['data'],$sbs_user_count);    
                   
                }

                array_push($yearly_comparison_data,$tmp_data);
            }

            $monthly_total = [];

            for ($i=1; $i < 13; $i++) { 
                $total_users = 0;
                $total_subscriber = 0;
                $total_avg = 0;

                $total_users += $data_summary[0]['months'][$i]['users'];
                $total_users += $data_summary[1]['months'][$i]['users'];
                $total_users += $data_summary[2]['months'][$i]['users'];
                $total_users += $data_summary[3]['months'][$i]['users'];
        
                $total_subscriber += $data_summary[0]['months'][$i]['subscriber'];
                $total_subscriber += $data_summary[1]['months'][$i]['subscriber'];
                $total_subscriber += $data_summary[2]['months'][$i]['subscriber'];
                $total_subscriber += $data_summary[3]['months'][$i]['subscriber'];
        
                $total_avg += $data_summary[0]['months'][$i]['avg'];
                $total_avg += $data_summary[1]['months'][$i]['avg'];
                $total_avg += $data_summary[2]['months'][$i]['avg'];
                $total_avg += $data_summary[3]['months'][$i]['avg'];

                array_push($monthly_total, [
                    'users'=>$total_users,
                    'subscriber'=>$total_subscriber,
                    'avg'=>$total_avg
                ]);
            }

            $total_users1 = 0;
            $total_subscriber1 = 0;
            $total_avg1 = 0;

            $total_users1 += $data_summary[0]['total_user'];
            $total_users1 += $data_summary[1]['total_user'];
            $total_users1 += $data_summary[2]['total_user'];
            $total_users1 += $data_summary[3]['total_user'];

            $total_subscriber1 += $data_summary[0]['total_subscriber'];
            $total_subscriber1 += $data_summary[1]['total_subscriber'];
            $total_subscriber1 += $data_summary[2]['total_subscriber'];
            $total_subscriber1 += $data_summary[3]['total_subscriber'];

            $total_avg1 += $data_summary[0]['avg_total'];
            $total_avg1 += $data_summary[1]['avg_total'];
            $total_avg1 += $data_summary[2]['avg_total'];
            $total_avg1 += $data_summary[3]['avg_total'];

            array_push($monthly_total, [
                'users'=>$total_users1,
                'subscriber'=>$total_subscriber1,
                'avg'=>$total_avg1
            ]);

            // dd(months());

            $monthly_users = model("UserMonthlyRecord")::query();

            $total_agents = [];
            $lost_agents = [];
            $tmp_total_agents=0;
            $tmp_active_agents=0;

            $adjusted_agents_total = [];
            $adjusted_agents_active = [];

            $lost = 0;
            

            $total_month = 24+ intval(date('m')-1);
            for ($i=1; $i <= $total_month; $i++) { 
                $lost_user = 0;
                if(13 > $i){
                    $tmp_total_agents_count = (clone $monthly_users)->where('month', months()[$i])->where('year', date('Y')-2)->sum('total_user');
                    $tmp_active_agents_count = (clone $monthly_users)->where('month', months()[$i])->where('year', date('Y')-2)->sum('total_active_user');
                    $lost_user = (clone $monthly_users)->where('month', months()[$i])->where('year', date('Y')-2)->sum('total_lost_user');

                    $tmp_total_agents += $tmp_total_agents_count;
                    $tmp_active_agents += $tmp_active_agents_count;

                    array_push($total_agents, ($tmp_total_agents - $lost_user) - $lost);
                    array_push($lost_agents, ($tmp_active_agents - $lost_user) - $lost);

                    array_push($adjusted_agents_total, $tmp_total_agents);
                    array_push($adjusted_agents_active, $tmp_active_agents);

                }elseif(25 > $i && 12 < $i){

                    $tmp_total_agents_count = (clone $monthly_users)->where('month', months()[$i-12])->where('year', date('Y')-1)->sum('total_user');
                    $tmp_active_agents_count = (clone $monthly_users)->where('month', months()[$i-12])->where('year', date('Y')-1)->sum('total_active_user');
                    $lost_user = (clone $monthly_users)->where('month', months()[$i-12])->where('year', date('Y')-1)->sum('total_lost_user');

                    $tmp_total_agents += $tmp_total_agents_count;
                    $tmp_active_agents += $tmp_active_agents_count;

                    array_push($total_agents, ($tmp_total_agents - $lost_user) - $lost);
                    array_push($lost_agents, ($tmp_active_agents - $lost_user) - $lost);

                    array_push($adjusted_agents_total, $tmp_total_agents);
                    array_push($adjusted_agents_active, $tmp_active_agents);

                }elseif(37 > $i && 24 < $i){

                    $tmp_total_agents_count = (clone $monthly_users)->where('month', months()[$i-24])->where('year', date('Y'))->sum('total_user');
                    $tmp_active_agents_count = (clone $monthly_users)->where('month', months()[$i-24])->where('year', date('Y'))->sum('total_active_user');
                    $lost_user = (clone $monthly_users)->where('month', months()[$i-24])->where('year', date('Y'))->sum('total_lost_user');

                    $tmp_total_agents += $tmp_total_agents_count;
                    $tmp_active_agents += $tmp_active_agents_count;

                    array_push($total_agents, ($tmp_total_agents - $lost_user) - $lost);
                    array_push($lost_agents, ($tmp_active_agents - $lost_user) - $lost);

                    array_push($adjusted_agents_total, $tmp_total_agents);
                    array_push($adjusted_agents_active, $tmp_active_agents);

                }

                $lost = $lost_user > 0 ? $lost_user : $lost;
            }

        } 
        // function adjustAgentsValues($value) {
        //     $previousValue = 0;
        //     return array_map(function($currentValue) use (&$previousValue) {
        //         $currentValue = (int)$currentValue;
        
        //         if ($currentValue < $previousValue) {
        //             $currentValue = $previousValue;
        //         }
        
        //         $previousValue = $currentValue;
        
        //         return $currentValue;
        //     }, $value);
        // }
        
        // $adjusted_agents_total = adjustAgentsValues($total_agents);
        // $adjusted_agents_active = adjustAgentsValues($active_agents);
        $data=[
            'page'    => $page,
            'year_01' => $year_01,
            'year_02' => $year_02,
            'year_03' => $year_03,
            'year_01_ary' => $year_01_ary,
            'year_01_total' => $year_01_total,
            'year_02_ary' => $year_02_ary,
            'year_02_total' => $year_02_total,
            'year_03_ary' => $year_03_ary,
            'year_03_total' => $year_03_total,
            'company_wise_ary' => $company_wise_ary,
            'pricing_period_wise_ary' => $pricing_period_wise_ary,
            'current_year_total' => $current_year_total,
            'month_wise_paid_ary' => $month_wise_paid_ary,
            'month_wise_due_ary' => $month_wise_due_ary,
            'month_wise_new_paid_ary' => $month_wise_new_paid_ary,
            'month_wise_new_due_ary' => $month_wise_new_due_ary,
            'month_wise_renew_paid_ary' => $month_wise_renew_paid_ary,
            'month_wise_renew_due_ary' => $month_wise_renew_due_ary,
            'package_wise_ary' => $package_wise_ary,
            'all_month_wise_paid_ary' => $all_month_wise_paid_ary,
            'all_month_wise_paid_amount_ary' => $all_month_wise_paid_amount_ary,
            'total_amount' => $total_amount,
            'total_paid_amount' => $total_paid_amount,
            'total_due_amount' => $total_due_amount,   
            'paid_payment_status' => $paid_payment_status,  
            'paid_payment_term' => $paid_payment_term, 
            'due_payment_status' => $due_payment_status,  
            'due_payment_term' => $due_payment_term,  
            'monthly_paid_payment_status' => $month_wise_paid_payment_status, 
            'monthly_paid_payment_term' => $month_wise_paid_payment_term,   
            'monthly_due_payment_status' => $month_wise_due_payment_status,   
            'monthly_due_payment_term' => $month_wise_due_payment_term,  
            'renew_paid_payment_status' => $renew_paid_payment_status,  
            'renew_due_payment_status' => $renew_due_payment_status,  
            'renew_paid_payment_term' => $renew_paid_payment_term,  
            'renew_due_payment_term' => $renew_due_payment_term,   
            'subs_types'=>$subs_types,
            'months'=>months(),
            'paid_user_type'=>$paid_user_type,
            'package_type'=>$package_type,  
            'package_id'=>json_encode($package_id),  
            'data_summary'=>$data_summary,  
            'year_range'=>$year_range,  
            'yearly_comparison_data'=>$yearly_comparison_data, 
            'monthly_total'=>$monthly_total,
            'status'=>$req->status ?? NULL,
            'total_agents'=>$total_agents,
            'lost_agents'=>$lost_agents,
            'fake_total_agents'=>$adjusted_agents_total,
            'fake_active_agents'=>$adjusted_agents_active,
        ];

        //dd($data);
       
       return view('admin.invoice.invoice_report',$data);
    }

    public function summary_breackdown_user_details($year,$month){

        $inv_query=\DB::table('sams_invoices')
                    ->where('invoice_type','Package')
                    ->whereMonth(
                        'payment_date', $month
                    )->whereYear(
                        'payment_date', $year
                    )
                    ->whereIn('payment_status',['Due','Paid'])
                    ->whereIn('package_id',[2,3,6]);

        $company_ids = (clone $inv_query)->distinct('company_id')
        ->pluck('company_id');

        $invoice_ids = (clone $inv_query)->pluck('id');
                    
        $query =model('Agent')::whereIn(
            'company_id', $company_ids
        )->where('type',1);

        $total = model('SamsInvoiceDetail')::whereIn('type',['Package','User','Extra'])->whereIn('invoice_id',$invoice_ids)->sum('num_of_user');
        

        $list = (clone $query)->where('status',1)->paginate(30);

        $active = (clone $query)->where('status',1)->count(); 

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'active'=>$active,
            'total'=>$total,
            'year'=>$year,
            'month'=>$month
        ];
       
        return view('admin.invoice.reports.summary_breackdown_user_details',$data); 
    }

    public function summary_breackdown_subscriber_details($year,$month){

        $company_ids=\DB::table('sams_invoices')->where('invoice_type','Package')->whereMonth(
            'payment_date', $month
        )->whereYear(
            'payment_date', $year
        )->pluck('company_id'); 

        $list = model('Company')::whereIn(
            'id', $company_ids
        )->orderBy(
            'expired_date','ASC'
        )->paginate(50); 

        $total = $list->count(); 

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'total'=>$total,
            'year'=>$year,
            'month'=>$month
        ];
       
        return view('admin.invoice.reports.summary_breackdown_subscriber_details',$data); 
    }

    public function yearly_subscriber_details_list($year,$month,$package_id,$payment_status,$payment_term,$type){ 

            $year_month = \Carbon\Carbon::parse('01-'.$month.'-'.$year)->toDateString();
           
            if($type=="new-subscriber"){
                                

                if($payment_status =="Paid"){ 

                    $paid_new_subscriber = model('SamsInvoice')::where(
                        'payment_status', $payment_status
                    )->where(
                        'package_id',$package_id
                    )->where(
                        'payment_term', $payment_term
                    )->whereYear(
                        'payment_date', $year
                    )->whereMonth(
                        'payment_date',$month
                    )->pluck('company_id');

                    $list = model('Company')::whereIn(
                        'id', $paid_new_subscriber
                    )->orderBy(
                        'expired_date','ASC'
                    )->paginate(50); 

                    $count =$list->count();
                }



                if($payment_status =="Due"){
                    $due_new_subscriber = model('SamsInvoice')::where(
                        'payment_status', 'Due'
                    )->where(
                        'package_id',$package_id
                    )->where(
                        'payment_term', $payment_term
                    )->whereYear(
                        'created_at', $year
                    )->whereMonth(
                        'created_at',$month
                    )->pluck('company_id');

                
    

                    $list = model('Company')::whereIn(
                        'id', $due_new_subscriber
                    )->orderBy(
                       'expired_date','ASC'
                   )->paginate(50); 

                    $count =$list->count(); 
                } 

                $package =model('Package')::where('id',$package_id)->select('name')->first(); 

            }


            if($type=="package-summery"){ 

                $paid_pricing_period = model('SamsInvoice')::where(
                    'payment_status', $payment_status
                )->where(
                    'pricing_period',$package_id
                )->whereYear(
                    'payment_date', $year
                )->whereMonth(
                    'payment_date',$month
                )->pluck('company_id');

                 

                if($payment_status =="Paid"){

                    $list = model('Company')::whereIn(
                        'id', $paid_pricing_period
                    )->orderBy(
                        'expired_date','ASC'
                    )->paginate(50);

                    $count =$list->count();
                }

                $due_pricing_period = model('SamsInvoice')::where(
                    'payment_status', $payment_status
                )->where(
                    'pricing_period',$package_id
                )->whereYear(
                    'created_at', $year
                )->whereMonth(
                    'created_at',$month
                )->pluck('company_id');  

                if($payment_status =="Due"){

                    $list = model('Company')::whereIn(
                        'id', $due_pricing_period
                    )->orderBy(
                        'expired_date','ASC'
                    )->paginate(50); 

                    $count =$list->count();
                } 


            } 

            if($type=="expired-renewed"){
                $paid_renew_subscriber = model('SamsInvoice')::where(
                    'payment_status', $payment_status
                )->where(
                    'package_id',$package_id
                )->where(
                    'payment_term', $payment_term
                )->whereYear(
                    'payment_date', $year
                )->whereMonth(
                    'payment_date',$month
                )->pluck('company_id');

                 

                if($payment_status =="Paid"){

                    $list = model('Company')::whereIn(
                        'id', $paid_renew_subscriber
                    )->orderBy(
                        'expired_date','ASC'
                    )->paginate(50); 

                    $count =$list->count();
                }

                $due_renew_subscriber = model('SamsInvoice')::where(
                    'payment_status', $payment_status
                )->where(
                    'package_id',$package_id
                )->where(
                    'payment_term', $payment_term
                )->whereYear(
                    'created_at', $year
                )->whereMonth(
                    'created_at',$month
                )->pluck('company_id');

               

                if($payment_status =="Due"){

                    $list = model('Company')::whereIn(
                        'id', $due_renew_subscriber
                    )->orderBy(
                        'expired_date','ASC'
                    )->paginate(50);

                    $count =$list->count(); 
                } 

                $package =model('Package')::where('id',$package_id)->select('name')->first(); 

            }

 

            $data=[
                'page_sl'=>new \App\Helpers\PageSL($list),
                'members'=>$list,
                'countries'=>model('Country')::orderBy(
                    'name'
                )->pluck('name', 'id'),
                'package'=>model('Package')::where(
                    'status',1
                )->orderBy(
                    'name'
                )->pluck('name','id'),     
                'franchise'=>[],
                'auth_admin'=>auth_user('admin'),
                'type'=>$type,
                'year'=>$year,
                'month'=>$month,
                'package'=>$package->name,
                'payment_status'=>$payment_status,
                'payment_term'=>$payment_term,
                'count'=>$count,
                'package_id'=>$package_id,
                
            ];
            $data['priority_images']=[
                'Highest Priority'=>"fast_track.png",
                'Regular'=>"regular.png",
                'Potential'=>"potential.png",
                'Not Perspective'=>"dropped.png",
                'Future Lead'=>"feature_lead.png",
             ];

             return view('admin.invoice.reports.yearly_subscriber.yearly_subscriber_details_list', $data);
    }

    public function subscribe_summary_details($year,$month,$payment_term){

        $qry = model('SamsInvoice')::whereMonth(
                'payment_date',$month
            )->whereYear(
                'payment_date',$year
            )
            ->where('invoice_type','Package')
            ->whereIn(
                'payment_status', ['Paid','Due']
            );
         

        if($payment_term=='renew'){ 

            $company_ids =$qry->where(
                'payment_term','renew'
            )->pluck('company_id'); 


            $list = model('Company')::whereIn(
                    'id', $company_ids
                )->orderBy(
                    'expired_date','ASC'
                )->paginate(50); 

            $count =$company_ids->count();

        }

        if($payment_term=='new'){ 

            $company_ids =$qry->where(
                'payment_term','new'
            )->pluck('company_id');  
            
            $list = model('Company')::whereIn(
                    'id', $company_ids
                )->orderBy(
                    'expired_date','ASC'
                )->paginate(50); 

            //dd($company_ids);

            $count =$company_ids->count();

        }

        if($payment_term == 'lost'){ 

            // $company_ids =$qry->whereIn(
            //     'payment_term',['renew','new']
            // )->pluck('company_id');  

            // $list = model('Company')::whereIn(
            //     'id', $company_ids
            // )->whereDate(
            //     'expired_date', '<', now()->toDateString()
            // )->orderBy(
            //     'expired_date','ASC'
            // )->paginate(50); 

            $list = model('Company')::whereIn('apply_preference_status',[1,3])
            ->where('approval_status','Approved')
            ->whereIn('membership',[2,3,6])
            ->whereMonth(
                'expired_date', $month
            )->whereYear(
                'expired_date', $year
            )->whereDate('expired_date', '<', now()->toDateString())
            ->orderBy(
                'expired_date','ASC'
            )->paginate(50);

            $count =$list->count();

        } 

        if($payment_term=='dropouts'){
            //Trial but not paid or due;

            $list=model('Company')::whereIn('apply_preference_status',[1,3])
            ->where('approval_status','Approved')
            ->where('membership',1)
            ->whereMonth(
                'expired_date', $month
            )->whereYear(
                'expired_date', $year
            )
            ->whereDate('expired_date', '<', now()->toDateString())
            ->orderBy(
                'expired_date','ASC'
            )->paginate(50);

            $count =$list->count();

        }

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'),     
            'franchise'=>[],
            'auth_admin'=>auth_user('admin'), 
            'year'=>$year,
            'month'=>$month, 
            'payment_term'=>$payment_term,
            'count'=>$count, 
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

         return view('admin.invoice.reports.subscribe_summary_details', $data);
    }

    public function user_summary_details($year,$month,$payment_term,$package_id){ 

        $package_id =json_decode($package_id); 

        $company_ids =  model('SamsInvoice')::whereIn(
                'payment_term', ['renew','new']
            )->whereYear(
                'payment_date', $year
            )->whereMonth(
                'payment_date',$month
            )->whereIn(
                'package_id',$package_id
            )->where(
                'payment_status', 'Paid'
            )->pluck('company_id'); 

        if($payment_term=='renew' || $payment_term=='new'){ 

            $list = model('Company')::whereIn(
                    'id', $company_ids
                )->orderBy(
                    'expired_date','ASC'
                )->paginate(50); 

            $count =$list->count(); 
        }

        if($payment_term=='lost'){  

            $list = model('Company')::whereIn(
                'id', $company_ids
            )->whereDate(
                'expired_date', '<', now()->toDateString()
            )->orderBy(
                'expired_date','ASC'
            )->paginate(50); 

            $count =$list->count(); 
        }  

        $data=[
            'page_sl'=>new \App\Helpers\PageSL($list),
            'members'=>$list,
            'countries'=>model('Country')::orderBy(
                'name'
            )->pluck('name', 'id'),
            'package'=>model('Package')::where(
                'status',1
            )->orderBy(
                'name'
            )->pluck('name','id'),     
            'franchise'=>[],
            'auth_admin'=>auth_user('admin'), 
            'year'=>$year,
            'month'=>$month, 
            'payment_term'=>$payment_term,
            'count'=>$count, 
        ];

        $data['priority_images']=[
            'Highest Priority'=>"fast_track.png",
            'Regular'=>"regular.png",
            'Potential'=>"potential.png",
            'Not Perspective'=>"dropped.png",
            'Future Lead'=>"feature_lead.png",
         ];

        return view('admin.invoice.reports.paid_user_summary_details', $data);
    }

    public function invoicePdfDownload(Request $req){

        $invoice = model('SamsInvoice')::with('company','package','invoice_details','pricing_period_data')->find($req->invoice_id);

        $data = [
            'invoice'=> $invoice,
            'bank_info'=> model('SamsBankAccount')::first()
        ];

        $pdf = PDF::loadView('exports.invoice_pdf', $data);
        
        // $pdf->save(public_path("/static/sams-invoice-{$invoice->id}.pdf"));
        // // return $pdf->stream();
        // dd($pdf);

        // $destinationPath =   public_path('/uploads/invoice');
        // $file = $pdf->download('invoice.pdf');
        // // dd($file);
        // // $ext = $file->getClientOriginalExtension();
        // $fileName = 'invoice.'.'pdf';
        // if(file_exists($destinationPath.'/'.$fileName)){
        //     @unlink($destinationPath.'/'.$fileName);
        // }
        // $file->move($destinationPath, $fileName);

        return $pdf->download('invoice.pdf');
    }

    public function subscriber_counter() {
        $company_ids = \DB::table('companies')->pluck('id')->toArray();

        foreach ($company_ids as $key => $company_id) {
            $invoice = \DB::table('sams_invoices')->where([
                'company_id'=>$company_id,
                'invoice_type'=>'Package',
                'payment_status'=>'Paid'
            ]);

            $first_invoice = (clone $invoice)->orderBy('id','ASC')->first();

            if(!empty($first_invoice)){
                
                \DB::table('sams_invoices')->where([
                    'company_id'=>$company_id,
                    'invoice_type'=>'Package',
                    'payment_status'=>'Paid'
                ])->where('id','!=',$first_invoice->id)->update([
                    'payment_term'=>'renew'
                ]);
            }

            $invoice->where('id',$first_invoice->id)->update([
                'payment_term'=>'new'
            ]);
        }

        echo 'Successfully done';
    }
}
