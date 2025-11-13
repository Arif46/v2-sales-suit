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

        // $companies = Company::whereNotNull('country_id')->get();
        
        // foreach ($companies as $company) {

        //     $offices = model('Office')::where('company_id',$company->id)->pluck('id')->toArray(); 
        //     $total = 0;
        //     foreach ($company->market_countries as $row) {
        //         $uni = model('AgentUniversity')::join('universities', 'agent_universities.university_id','=','universities.id')
        //             ->where('agent_universities.company_id', $company->id)
        //             ->where('universities.country_id',$row->id)
        //             ->where('uni_type','university')
        //             ->count();

        //         $total_leads = model('Lead')::join('enrollments', 'leads.id','=','enrollments.lead_id')
        //             ->whereIn('leads.office_id', $offices)
        //             ->where('leads.company_id',$company->id)
        //             ->where('enrollments.destination_id', $row->id)
        //             ->select('leads.id')->distinct()->count();
                
        //           if ($uni != 0) {
        //               array_push($data, [
        //                   'total_university' => $uni,
        //                   'total_leads' => $total_leads,
        //                   'country_id' => $row->id,
        //                   'company_id' => $company->id
        //               ]);
        //               $total += $total_leads;
        //           }
                
        //     }

        //     $company->update([
        //         'total_leads' => $total,
        //         'total_leads_updated_at' => now()
        //     ]);

        //     // array_push($leadsArray, [
        //     //     'total_leads' => $total,
        //     //     'company_id' => $company->id
        //     // ]);
        // }

        $companies = Company::with(['market_countries:id', 'offices:id,company_id'])
                    ->whereNotNull('country_id')
                    ->get();

        foreach ($companies as $company) {
            $totalLeads = 0;
            $officeIds = $company->offices->pluck('id');

            foreach ($company->market_countries as $country) {
                $universityCount = \DB::table('agent_universities')
                    ->join('universities', 'agent_universities.university_id', '=', 'universities.id')
                    ->where('agent_universities.company_id', $company->id)
                    ->where('universities.country_id', $country->id)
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
                'total_leads_updated_at' => now(),
            ]);
        }

        
        \DB::table('agent_lead_statistics')->truncate();
        \DB::table('agent_lead_statistics')->insert($data);

        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>now()
        ]);

        // info($data);
        return 'Job successfully done.';
    }
}
