<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;

class AgentLeadStatisticsJob extends Command
{
    protected $signature = 'agent-leads:cron';
    protected $description = 'Insert agent lead statistics';

    public function __construct()
    {
        parent::__construct();
    }
  
    public function handle()
    {
        $data = [];

        $companies = Company::with(['market_countries:id', 'offices:id,company_id'])
                    ->whereNotNull('country_id')
                    ->where('deleted_at', NULL)
                    ->get();

        foreach ($companies as $company) {
            $totalLeads = 0;
            $officeIds = $company->offices->pluck('id');

            foreach ($company->market_countries as $country) {
                $universityCount = \DB::table('agent_universities')
                    ->join('universities', 'agent_universities.university_id', '=', 'universities.id')
                    ->where('agent_universities.company_id', $company->id)
                    ->where('universities.country_id', $country->id)
                    ->where('universities.deleted_at', NULL)
                    ->where('universities.uni_type', 'university')
                    ->count();

                if ($universityCount === 0) {
                    continue;
                }

                $leadCount = \DB::table('leads')
                    ->join('enrollments', 'leads.id', '=', 'enrollments.lead_id')
                    ->whereIn('leads.office_id', $officeIds)
                    ->where('leads.company_id', $company->id)
                    ->where('enrollments.destination_id', $country->id)
                    ->where('leads.deleted_at', NULL)
                    ->where('enrollments.deleted_at', NULL)
                    ->distinct('leads.id')
                    ->count('leads.id');

                $data[] = [
                    'total_university' => $universityCount,
                    'total_leads'      => $leadCount,
                    'country_id'       => $country->id,
                    'company_id'       => $company->id
                ];

                $totalLeads += $leadCount;
            }

            $company->update([
                'total_leads' => $totalLeads,
                'total_leads_updated_at' => now()
            ]);
        }

        
        \DB::table('agent_lead_statistics')->delete();
        \DB::table('agent_lead_statistics')->insert($data);

        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>now()
        ]);

        // info($data);
        return 'Job successfully done.';
    }
}
