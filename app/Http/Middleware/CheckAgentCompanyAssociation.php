<?php

namespace App\Http\Middleware;

use Closure;

class CheckAgentCompanyAssociation{

    public function handle($request, Closure $next, $guard='agent'){

        $company_exists=FALSE;

        $agent_signed_in=\Auth::guard($guard)->check();

        if($agent_signed_in){

            $company_exists=\Auth::guard($guard)->user()->company()->exists();

        }else return $next($request);

        if($company_exists) return $next($request);
        else{

            $listed_routes=active([
                route('agent.found-no-company'),
                url('agent/logout')
            ], TRUE);

            if($listed_routes){
                return $next($request);
            }

            return redirect()->route('agent.found-no-company');

        }

    }

}
