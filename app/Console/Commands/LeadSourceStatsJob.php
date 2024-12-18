<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LeadSourceStatsJob extends Command
{
    protected $signature = 'lead-source-stats:cron';
    protected $description = 'Insert lead source statistics.';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(){

        $companies = \DB::table('companies')->whereNull('deleted_at')->get();
        
        $data = [];

        foreach ($companies as $company) {

            //$lead = \DB::table('leads')->where('company_id', $company->id)->whereNull('deleted_at')->count();
            //$count_agent = \DB::table('agents')->where('company_id', $company->id)->where('type',2)->whereNull('deleted_at')->count();

            model("LeadSourceStat")::updateOrCreate(['company_id' => $company->id, 'source_type' => 'total_leads'],[
                'company_id' => $company->id,
                'source_type' => 'total_leads',
                'quantity' => \DB::table('leads')->where(['company_id'=>$company->id, 'deleted_at'=>NULL])->count()
            ]);

            // array_push($data, [
            //     'company_id' => $company->id,
            //     'source_type' => 'total_leads',
            //     'quantity' => \DB::table('leads')->where(['company_id'=>$company->id, 'deleted_at'=>NULL])->count(),
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ]);

            model("LeadSourceStat")::updateOrCreate(['company_id' => $company->id, 'source_type' => 'student_portal'],[
                'company_id' => $company->id,
                'source_type' => 'student_portal',
                'quantity' => \DB::table('leads')->join(
                    'students', 'students.lead_id', '=', 'leads.id'
                )->where([
                    'leads.company_id'=>$company->id,
                    'leads.deleted_at'=>NULL
                ])->select('leads.id')->groupBy('leads.id')->count(),
            ]);

            // array_push($data, [
            //     'company_id' => $company->id,
            //     'source_type' => 'student_portal',
            //     'quantity' => \DB::table('leads')->join(
            //         'students', 'students.lead_id', '=', 'leads.id'
            //     )->where([
            //         'leads.company_id'=>$company->id,
            //         'leads.deleted_at'=>NULL
            //     ])->select('leads.id')->groupBy('leads.id')->count(),
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ]);

            model("LeadSourceStat")::updateOrCreate(['company_id' => $company->id, 'source_type' => 'sub_agent'],[
                'company_id' => $company->id,
                'source_type' => 'sub_agent',
                'quantity' => \DB::table('subagent_informations')->where(['company_id'=>$company->id, 'type' => 1])->whereNull('deleted_at')->count()
            ]);

            // array_push($data, [
            //     'company_id' => $company->id,
            //     'source_type' => 'sub_agent',
            //     'quantity' => \DB::table('subagent_informations')->where(['company_id'=>$company->id, 'type' => 1])->whereNull('deleted_at')->count(),
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ]);

            model("LeadSourceStat")::updateOrCreate(['company_id' => $company->id, 'source_type' => 'q_form'],[
                'company_id' => $company->id,
                'source_type' => 'q_form',
                'quantity' => \DB::table('leads')->join(
                    'lead_sources', 'lead_sources.lead_id', '=', 'leads.id'
                )->where([
                    'leads.company_id'=>$company->id,
                    'leads.deleted_at'=>NULL
                ])
                ->where(function($q){
                    $q->where('lead_sources.channel', 19)
                    ->orWhere('lead_sources.q_form', 1); //channels id 19 -> Q Form
                })
                ->select('leads.id')->distinct()->count()
            ]);

            // array_push($data, [
            //     'company_id'=>$company->id,
            //     'source_type'=>'q_form',
            //     'quantity'=>\DB::table('leads')->join(
            //         'lead_sources', 'lead_sources.lead_id', '=', 'leads.id'
            //     )->where([
            //         'leads.company_id'=>$company->id,
            //         'leads.deleted_at'=>NULL
            //     ])
            //     ->where(function($q){
            //         $q->where('lead_sources.channel', 19)
            //         ->orWhere('lead_sources.q_form', 1); //channels id 19 -> Q Form
            //     })
            //     ->select('leads.id')->distinct()->count(),
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ]);

            model("LeadSourceStat")::updateOrCreate(['company_id' => $company->id, 'source_type' => 'sub_agent_portal'],[
                'company_id' => $company->id,
                'source_type' => 'sub_agent_portal',
                'quantity' => \DB::table('leads')->join(
                    'lead_sources', 'lead_sources.lead_id', '=', 'leads.id'
                )->where([
                    'leads.company_id'=>$company->id,
                    'lead_sources.channel'=>3,
                    'leads.deleted_at'=>NULL
                ])->select('leads.id')->distinct()->count()
            ]);

            // array_push($data, [
            //     'company_id'=>$company->id,
            //     'source_type'=>'sub_agent_portal',
            //     'quantity'=>\DB::table('leads')->join(
            //         'lead_sources', 'lead_sources.lead_id', '=', 'leads.id'
            //     )->where([
            //         'leads.company_id'=>$company->id,
            //         'lead_sources.channel'=>3, //channels id 19 -> Sub Agent
            //         'leads.deleted_at'=>NULL
            //     ])->select('leads.id')->distinct()->count(),
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ]);

        }

        // \DB::table('lead_source_stats')->truncate();
        // \DB::table('lead_source_stats')->insert($data);

        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>now()
        ]);

        echo 'Job successfully done.';

    }
}
