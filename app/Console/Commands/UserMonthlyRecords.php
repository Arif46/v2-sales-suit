<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;

class UserMonthlyRecords extends Command
{
    protected $signature = 'user-monthly-records:cron';
    protected $description = 'Insert user monthly counter';

    public function __construct()
    {
        parent::__construct();
    }
  
    public function handle()
    {

        $query = model('Company')::whereIn('package_id',[2,3,6])->whereIn('apply_preference_status', [1,3]);

        $c_ids = (clone $query)->pluck('id');

        $agent_query = model('Agent')::whereIn('company_id', $c_ids)
                    ->where('type',1)
                    ->whereMonth('created_at',now()->month)
                    ->whereYear('created_at', now()->year);

        $total_user = (clone $agent_query)->withTrashed()->count();

        $active_user = (clone $agent_query)->withTrashed()->where('status',1)->count();

        $expired_c_ids =(clone $query)->whereMonth('expired_date', now()->month)
                        ->whereYear('expired_date', now()->year)
                        ->pluck('id');

        $lost_user = model('Agent')::where('type',1)->whereIn('company_id', $expired_c_ids)
                    ->withTrashed()
                    ->count();

        \DB::table('user_monthly_records')->insert([
            'month'=>date("F", mktime(null, null, null, now()->month)),
            'year'=>now()->year,
            'total_user'=>$total_user,
            'total_active_user'=>$active_user,
            'total_lost_user'=>$lost_user,
            'created_at'=> now()
        ]);


        model('CronjobLog')::create([
            'name'=>$this->description,
            'time'=>now()
        ]);

        echo 'Successfully done.';
    }
}