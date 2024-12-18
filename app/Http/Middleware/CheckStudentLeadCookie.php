<?php

namespace App\Http\Middleware;

use Closure;
use Hashids\Hashids;
use Illuminate\Support\Facades\Cookie;

class CheckStudentLeadCookie{

    public function handle($request, Closure $next){

        $current_route_name=\Route::currentRouteName();

        if($current_route_name=='student-login' && empty($request->id)){

            $lead_cookie=Cookie::get('lead');

            if($lead_cookie){

                $lead=model("Lead")::find($lead_cookie);

                if($lead && $lead->company_id){

                    $hashids=new Hashids('hash_company_ids', 25);
                    $token=$hashids->encode($lead->company_id);

                    return redirect("student/login/{$token}");

                }

            }

        }

        return $next($request);

    }

}
