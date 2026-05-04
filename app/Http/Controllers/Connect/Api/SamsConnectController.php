<?php

namespace App\Http\Controllers\Connect\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SamsConnectController extends Controller
{

	public function paidInvoices(Request $req)
    {
        $carbon = new \Carbon\Carbon;

        $invoices = model('SamsInvoice')::with(['company', 'package', 'company.franchise', 'invoice_details', 'sams_bank_account', 'invoice_details_user', 'coupon', 'pricing_period_data', 'invoice_for'])
                ->orderBy('created_at', 'DESC');

        /*
        |--------------------------------------------------------------------------
        | Invoice Date Filter
        |--------------------------------------------------------------------------
        */
        if ($req->invoice_date) {
            $data_query = explode("to", $req->invoice_date);

            $from_invoice_date = $carbon->parse(trim($data_query[0]))->toDateString();
            $to_invoice_date   = $carbon->parse(trim($data_query[1]))->toDateString();

            $invoices->whereBetween(\DB::raw('DATE(invoice_date)'), [
                $from_invoice_date,
                $to_invoice_date
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Date Filter
        |--------------------------------------------------------------------------
        */
        if ($req->payment_date) {
            $data_query = explode("to", $req->payment_date);

            $from_payment_date = $carbon->parse(trim($data_query[0]))->toDateString();
            $to_payment_date   = $carbon->parse(trim($data_query[1]))->toDateString();

            $invoices->whereBetween(\DB::raw('DATE(payment_date)'), [
                $from_payment_date,
                $to_payment_date
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Renewal Date Filter
        |--------------------------------------------------------------------------
        */
        if ($req->renewal_date) {
            $data_query = explode("to", $req->renewal_date);

            $from_renewal_date = $carbon->parse(trim($data_query[0]))->toDateString();
            $to_renewal_date   = $carbon->parse(trim($data_query[1]))->toDateString();

            $invoices->whereBetween(\DB::raw('DATE(payment_date)'), [
                $from_renewal_date,
                $to_renewal_date
            ])->where('payment_term', 'renew');
        }

        /*
        |--------------------------------------------------------------------------
        | Expired Date (Company wise)
        |--------------------------------------------------------------------------
        */
        if ($req->expired_date) {
            $data_query = explode("to", $req->expired_date);

            $from_expired_date = $carbon->parse(trim($data_query[0]))->toDateString();
            $to_expired_date   = $carbon->parse(trim($data_query[1]))->toDateString();

            $company_ids = model('Company')::whereBetween(\DB::raw('DATE(expired_date)'), [
                $from_expired_date,
                $to_expired_date
            ])->pluck('id');

            $invoices->whereIn('company_id', $company_ids);
        }

        /*
        |--------------------------------------------------------------------------
        | Franchise Filter
        |--------------------------------------------------------------------------
        */
        if ($req->franchise) {
            $company_ids = model('Company')::where('franchise_id', $req->franchise)->pluck('id');
            $invoices->whereIn('company_id', $company_ids);
        }

        /*
        |--------------------------------------------------------------------------
        | Client Name Filter
        |--------------------------------------------------------------------------
        */
        if ($req->client_name) {
            $company_ids = model('Company')::where('name', 'like', "%{$req->client_name}%")->pluck('id');
            $invoices->whereIn('company_id', $company_ids);
        }

        /*
        |--------------------------------------------------------------------------
        | Payment Method
        |--------------------------------------------------------------------------
        */
        if ($req->pay_method) {
            $invoices->where('payment_method', $req->pay_method);
        }

        /*
        |--------------------------------------------------------------------------
        | Package
        |--------------------------------------------------------------------------
        */
        if ($req->package) {
            $invoices->where('package_id', $req->package);
        }

        /*
        |--------------------------------------------------------------------------
        | ONLY PAID INVOICES 🔥
        |--------------------------------------------------------------------------
        */
        $invoices->whereIn('payment_status', ['Paid', 'Due']);

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */
        $invoices = $invoices->paginate(50);

        return response()->json([
            'status' => true,
            'message' => 'Paid invoice list',
            'data' => $invoices
        ]);
    }

    public function crmPaidClients(Request $req)
    {
        $carbon = \Carbon\Carbon::now();
        $auth_user = auth_user('admin');
        $user_type = $auth_user->type;

        // Base Query
        // $member_list = model('Company')::with(['company_paid_invoices.invoice_details_user', 'company_paid_invoice_last','package','franchise', 'company_country', 'company_calling_code','offices','active_user', 'market_countries', 'company_leads_statistics', 'company_leads'])
        //         ->withCount('market_countries') 
        //         ->withCount('company_leads_statistics') 
        //         ->withCount('company_leads') 
        //         ->whereNull('deleted_at')
        //         ->where('company_type', 0)
        //         ->whereIn('membership',[2,3,6])
        //         ->where('is_trial', 0)
        //         ->where('is_exclusive',0)
        //         ->whereIn('package_id', [3,6])
        //         ->whereDate('expired_date','>=', $carbon)
        //         ->orderBy('expired_date', 'ASC');

        // Base Query
        $member_list = model('Company')::with([
                'company_paid_invoices.invoice_details_user', 
                'company_paid_invoice_last',
                'package', 
                'franchise', 
                'company_country', 
                'company_calling_code',
                'offices',
                'active_user', 
                'market_countries', 
                'company_leads_statistics', 
                'company_leads'
            ])
            ->withCount([
                'market_countries',
                'company_leads_statistics',
                'leads'  // Changed from 'company_leads' to 'leads' for consistency
            ])
            ->whereNull('deleted_at')
            ->where('company_type', 0)
            ->whereIn('membership', [2,3,6])
            ->where('is_trial', 0)
            ->where('is_exclusive', 0)
            ->whereIn('package_id', [3,6])
            ->whereDate('expired_date', '>=', $carbon)
            ->orderBy('expired_date', 'ASC');

        if($req->client_name){
            $member_list->where('name','like', "%{$req->client_name}%");
        }

        if($req->country){
            $member_list->where('country_id', $req->country);
        }

        if($req->preference){
            $member_list->where('has_sams_apply', $req->preference==2 ? 0 : 1);
        }

        if($req->package){
            $member_list->where('package_id', $req->package);
        }

        if($req->franchise){
            $member_list->where('franchise_id', $req->franchise);
        }

        if($req->expired_date){
            $member_list->whereDate('expired_date', '>=', Carbon::parse($req->expired_date));
        }

        if($req->expired_date_to){
            $member_list->whereDate('expired_date', '<=', Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status=='Yes'){
            $member_list->whereDate('expired_date','<',Carbon::today());
        }

        if($req->expired_date_status=='No'){
            $member_list->whereDate('expired_date','>',Carbon::today());
        }

        if($req->email){
            $agent = model('Agent')::where('email', $req->email)->where('primary',1)->first();
            if($agent){
                $member_list->where('id',$agent->company_id);
            }
        }

        if($req->email_verified){
            $verified = $req->email_verified == "verified" ? 1 : 0;
            $agent_company_ids = model('Agent')::where('primary',1)->where('status',1)->where('verified',$verified)->pluck('company_id');
            $member_list->whereIn('id',$agent_company_ids);
        }

        // Paid invoice filter
        // $member_list->whereHas('company_paid_invoices', function($q){
        //     $q->where('payment_status','Paid');
        // });

        // Pagination
        $list = $member_list->paginate(50);

        return response()->json([
            'status' => true,
            'message' => 'Paid clients list',
            'data' => [
                'members' => $list
            ]
        ]);
    }


    //**All Trail List  */
    public function getTrailList(Request $req)
    {

        $carbon = \Carbon\Carbon::now();
        $auth_user = auth_user('admin');
        $user_type = $auth_user->type;
        $incomplete_values = model('InitialSetupStatus')::whereNull('overall_setup_status')->pluck('company_id')->toArray();
        $unverified_agents = model('Agent')::where('primary',1)->where('verified',0)->pluck('company_id')->toArray();
        $added_in_initial_config= model('InitialSetupStatus')::pluck('company_id')->toArray();
        $missing_ids = model('Company')::whereNotIn('id',$added_in_initial_config)->pluck('id')->toArray();
        $excludes_com_ids = array_merge($incomplete_values,$unverified_agents,$missing_ids); 

        // Base Query
        $member_list =model('Company')::with(['company_paid_invoices.invoice_details_user', 'company_paid_invoice_last','package','franchise', 'company_country', 'offices','active_user', 'market_countries', 'company_leads_statistics', 'company_leads'])
            ->withCount('market_countries') 
            ->withCount('company_leads_statistics') 
            ->withCount('company_leads')     
            ->whereNull('deleted_at')
            ->whereDate('expired_date', '>=', now())
            ->orderBy('id','DESC')
            ->where('is_trial', 1)
            ->whereNotIn('membership',[2,3,6]);

        if($req->client_name){
            $member_list->where('name','like', "%{$req->client_name}%");
        }

        if($req->country){
            $member_list->where('country_id', $req->country);
        }

        if($req->preference){
            $member_list->where('has_sams_apply', $req->preference == 2 ? 0 : 1);
        }

        if($req->package){
            $member_list->where('package_id', $req->package);
        }

        if($req->franchise){
            $member_list->where('franchise_id', $req->franchise);
        }

        if($req->expired_date){
            $member_list->whereDate('expired_date', '>=', Carbon::parse($req->expired_date));
        }

        if($req->expired_date_to){
            $member_list->whereDate('expired_date', '<=', Carbon::parse($req->expired_date_to));
        }

        if($req->expired_date_status=='Yes'){
            $member_list->whereDate('expired_date','<',Carbon::today());
        }

        if($req->expired_date_status=='No'){
            $member_list->whereDate('expired_date','>',Carbon::today());
        }

        if($req->email){
            $agent = model('Agent')::where('email', $req->email)->where('primary',1)->first();
            if($agent){
                $member_list->where('id',$agent->company_id);
            }
        }

        if($req->email_verified){
            $verified = $req->email_verified == "verified" ? 1 : 0;
            $agent_company_ids = model('Agent')::where('primary',1)->where('status',1)->where('verified',$verified)->pluck('company_id');
            $member_list->whereIn('id',$agent_company_ids);
        }

        // Paid invoice filter
        // $member_list->whereHas('company_paid_invoices', function($q){
        //     $q->where('payment_status','Paid');
        // });

        // Pagination
        $list = $member_list->paginate(50);

        return response()->json([
            'status' => true,
            'message' => 'Trail list',
            'data' => [
                'members' => $list
            ]
        ]);

    }



    public function getCountryList(Request $req)
    {

        $country = model('Country')::orderBy('name')->select('name', 'id')->get();

        return response()->json([
            'status' => true,
            'message' => 'Country list',
            'data' => [
                'countries' => $country
            ]
        ]);

    }

    public function getPackageList(Request $req)
    {

        $package = model('Package')::where('status', 1)->orderBy('name')->get();

        return response()->json([
            'status' => true,
            'message' => 'Package list',
            'data' => [
                'packages' => $package
            ]
        ]);

    }

    public function getFrachiseList(Request $req)
    {

        $Franchise = model('FranchiseCompany')::where(
                'status',1
            )->orderBy(
                'name'
            )->get();

        return response()->json([
            'status' => true,
            'message' => 'Franchise list',
            'data' => [
                'franchise' => $Franchise
            ]
        ]);

    }
}
