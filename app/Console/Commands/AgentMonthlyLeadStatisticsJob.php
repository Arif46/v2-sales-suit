<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;

class AgentMonthlyLeadStatisticsJob extends Command
{
    protected $signature = 'monthly-leads:cron {--month=}';
    protected $description = 'Insert monthly agent lead statistics';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $companies = Company::get();

        /* for($i=6;$i<12;$i++){

            $data = [];

            foreach ($companies as $company) {    
            
                $total_leads=model('Lead')::where('company_id', $company->id)->whereNull('deleted_at')->whereMonth(
                    'created_at', $i
                )->whereYear(
                    'created_at', 2022
                )->count();
    
                if($total_leads < 1) continue;
    
                array_push($data, [
                    'company_id' => $company->id,
                    'month' => $i,
                    'year' => 2022,
                    'total_leads' =>$total_leads
                ]);
    
            }

            \DB::table('agent_monthly_lead_statistics')->insert($data);

        } */

        
        
        $data = [];
        $current_month = $this->option('month');

        if(empty($current_month)){
            $current_month = now()->month;
        }
		
		// $current_month=now()->month;
		$current_year=now()->year;

        \DB::table('agent_monthly_lead_statistics')->where([
            'month' =>"{$current_month}",
			'year' =>"{$current_year}"
        ])->delete();

        foreach ($companies as $company) {    
            
            $total_leads=model('Lead')::where('company_id', $company->id)->whereNull('deleted_at')->whereMonth(
                'created_at',$current_month
            )->whereYear(
                'created_at', $current_year
            )->count();

            if($total_leads < 1) continue;

            array_push($data, [
                'company_id' => $company->id,
                'month' => $current_month,
                'year' => $current_year,
                'total_leads' =>$total_leads
            ]);

            Company::where('id', $company->id)->update([
                'total_leads_updated_at'=>now()
            ]);
        }

        \DB::table('agent_monthly_lead_statistics')->insert($data);

        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>now()
        ]);

        return 'Job successfully done.';
    }
}
