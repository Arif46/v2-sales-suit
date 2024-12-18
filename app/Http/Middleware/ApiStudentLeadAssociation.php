<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ApiStudentLeadAssociation{

    public function handle($request, Closure $next, $guard = 'student_api'){

        if(!Auth::guard($guard)->check()){

            return response(['msg'=>'Sorry!, user not authenticated.'], 401);

        }elseif(!Auth::guard($guard)->user()->lead()->exists()){

            return response(['msg'=>'Sorry!, logged in user not associated with any lead, Please! contact to admin.'], 401);

        }

        return $next($request);

    }

}
