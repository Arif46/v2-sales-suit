<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Broadcast;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
      //  Broadcast::routes([  "middleware" => "agent", ]);
      //  Broadcast::routes(['middleware' => 'agent']);

      //  require base_path('routes/channels.php');
    }
}
