<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        'App\Console\Commands\Ping',
        Commands\CheckBilling::class,
        Commands\CloseAgentSupportToken::class,
        Commands\AccountExpiryNotificationEmail::class,
        Commands\AgentMonthlyLeadStatisticsJob::class,
        Commands\AgentLeadStatisticsJob::class,
        Commands\LeadSourceStatsJob::class,
        Commands\LeadCreateLoginRecords::class,
        Commands\UserMonthlyRecords::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        //$schedule->command('command:sendnotify --force')->hourly();
        // $schedule->command('billing:check')->everyFiveMinutes();
        //$schedule->command('billing:check')->daily();
        //$schedule->command('support-token:close')->daily();
        //$schedule->command('billing:expiry-notification')->daily();
        $schedule->command('monthly-leads:cron')->daily();
        $schedule->command('lead-create-login-records:cron')->dailyAt('10:00 PM');
        $schedule->command('user-monthly-records:cron')->monthly();
        // $schedule->command('agent-leads:cron')->daily();
        // $schedule->command('lead-source-stats:cron')->daily();
        
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');

    }
}
