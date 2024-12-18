<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider{

    public function boot(){

        Blade::directive('fa', function($icon='fa-question-circle-o'){
            return "<?=fa($icon)?>";
        });

        Blade::directive('js', function($url){
            return "<script type='text/javascript' src='<?=asset('cdns/node_modules/'.$url)?>'></script>";
        });

        Blade::directive('css', function($url){
            return "<link rel='stylesheet' href='<?=asset('cdns/node_modules/'.$url)?>'>";
        });

        Blade::directive('custom_js', function($url){
            return "<script type='text/javascript' src='<?=asset('cdns/custom/js/'.$url)?>'></script>";
        });

        Blade::directive('custom_css', function($url){
            return "<link rel='stylesheet' href='<?=asset('cdns/custom/css/'.$url)?>'>";
        });

        //Paginator::defaultView('paginator');

    }


    public function register(){

        view()->composer('agent.layouts.header', function($view){

            $view->with('notify', \App\Models\AgentTask::notifications());

        });
        view()->composer('agent.layouts.header', function($view){
            $agent_task_ids=model('AgentTask')::where([
            'agent_id'=>\Auth::guard('agent')->user()->id,
            'type'=>2
            ])->pluck('task_id');
            $overdue=model('Task')::whereIn(
            'id', @$agent_task_ids
            )->where(
                'task_status','<',4
            )->whereDate('task_date', '<=', today()
            )->count();

            $agent =\Auth::guard('agent')->user();

            $agent_token_count =model('ManageTicket')::where('creator_agent_id', $agent->id)
                            ->where('company_id',$agent->company_id) 
                            ->whereDate('created_at', '<=', today())
                            ->count(); 

            $view->with('total_agent_task', $overdue)->with('total_agent_token',$agent_token_count);

        });

        view()->composer('agent.layouts.subagent-layouts.header', function($view){

            $view->with('notify', \App\Models\AgentTask::notifications());
            
        });

        if($this->app->environment()=='local'){
            $this->app->register('Hesto\MultiAuth\MultiAuthServiceProvider');
        }
    }
}
