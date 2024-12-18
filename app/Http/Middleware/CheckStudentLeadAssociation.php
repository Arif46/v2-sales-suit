<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class CheckStudentLeadAssociation{

    public function handle($request, Closure $next, $guard = 'student'){

    	$auth=Auth::guard($guard);

        if(!$auth->check()){

            return redirect('student/login');

        }elseif($auth->user()->lead()->doesntExist()){

            return redirect('student/found-no-lead');

        }else{

        	$lead=$auth->user()->lead;

        	if(empty($lead->web_portal_active_status)){
        		$lead->web_portal_active_status=1;
        		$lead->update();
        	}

        }

        $lead_cookie=Cookie::get('lead');
        if(empty($lead_cookie)) Cookie::queue('lead', $lead->id, 24*60);

        return $next($request);

    }

}
