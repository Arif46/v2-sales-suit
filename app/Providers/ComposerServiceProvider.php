<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ComposerServiceProvider extends ServiceProvider{

    public function boot(){

        View::composer(
            'agent.layouts.admin',
            'App\Http\ViewComposers\HeaderComposer'
        );

        View::composer(
            'agent.layouts.subagent-layouts.admin',
            'App\Http\ViewComposers\HeaderComposer'
        );

        view()->composer('agent.layouts.header','App\Http\ViewComposers\AgentNotificationComposer');
        view()->composer('admin.layouts.header','App\Http\ViewComposers\AdminNotificationComposer');
        view()->composer('applyuser.layout.header','App\Http\ViewComposers\ApplyuserNotificationComposer');

    }
    

    public function register(){}
    

}
