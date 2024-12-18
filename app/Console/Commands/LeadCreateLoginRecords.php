<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;

class LeadCreateLoginRecords extends Command
{
    protected $signature = 'lead-create-login-records:cron';
    protected $description = 'Insert daily lead create and total agent login counter';

    public function __construct()
    {
        parent::__construct();
    }
  
    public function handle()
    {
        $ids = model("Company")::whereNull('deleted_at')
        ->where('company_type',0)->pluck('id');

        foreach ($ids as $key => $id) {
            $exists = \DB::table("lead_create_and_agent_login_records")->where('company_id',$id)->whereDate('created_at',\Carbon\Carbon::today()->toDateString())->exists();

            if(!$exists){

                $total_leads = \DB::table('leads')->where('company_id', $id)->whereDate("created_at", \Carbon\Carbon::today()->toDateString())->count();

                // $total_agent_login = model("LoginRecords")::whereHas('agent_data', function($q) use($id){
                //     $q->where("company_id", $id);
                // })->whereDate("created_at", \Carbon\Carbon::today()->toDateString())->count();

                $company_users = \DB::table('agents')->where('company_id', $id)->pluck('id');

                $total_agent_login = \DB::table('login_records')
                                    ->where('auth_type', 'agents')
                                    ->whereDate("created_at",'=', \Carbon\Carbon::today()->toDateString())
                                    ->whereIn('auth_id', $company_users)
                                    ->distinct('auth_id')->count('auth_id');

                if($total_leads > 0 || $total_agent_login > 0){
                    \DB::table("lead_create_and_agent_login_records")->insert([
                        'company_id'=>$id,
                        'total_leads'=>$total_leads,
                        'total_agent_login'=>$total_agent_login,
                        'created_at'=>now()
                    ]);
                }
            }
            
        }

        echo "Successfully done.";
    }
}