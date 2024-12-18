<?php

namespace App\Http\Middleware;

use Closure;

class CheckInitialSetup{

    public function handle($request, Closure $next, $guard = 'agent'){

        $active_status=TRUE;

        if(auth()->guard($guard)->check() && $active_status){

            $company_id=auth()->guard($guard)->user()->company_id;

            $initial_setup_completed=\DB::table(
                'initial_setup_statuses'
            )->where(
                'company_id', $company_id
            )->whereNotNull(
                'overall_setup_status'
            )->exists();

            if($request->segment(1) == 'agent'){
                if($initial_setup_completed){ 
                    return $next($request);
                }else{
                    $is_in_initial_setup_routes=active([
                        route('agent.manage-market-countries'),
                        route('agent.complete-initial-setup-skip'),
                        route('agent-university'),
                        route('agent-university-groups'),
                        route('agent.complete-initial-setup','page'),
                        route('agent.preferrence.update'),
                        route('agent.company.update'),
                        route('agent.office.add'),
                        route('agent.user.add'),
                        route('agents_store_modal'),
                        route('agent.country.add'),
                        route('agent.country.store'),
                        route('agent.university.store'),
                        route('agent.group.store'),
                        route('agent.initial-setup-remove'),
                        url('/agent/logout')
                    ], TRUE);

                    if($is_in_initial_setup_routes || $request->isJson() || $request->wantsJson()){

                        return $next($request);

                    }elseif($request->is('agent/universities/application_through/*', 'agent/ajax-form/*', 'agent/universities/application_through_group/*', 'agent/ajax-get/*', 'agent/agents/*')){

                        return $next($request);
                        
                    }

                    return redirect()->route('agent.complete-initial-setup','preferrence');

                }
            }else{
                return $next($request);
            }

        }

        return $next($request);

    }

}
