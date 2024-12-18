<?php

namespace App\Http\Middleware;

use Closure;

class CheckCronJobToken
{
    
    public function handle($request, Closure $next)
    {
        $cron_job_token =$request->header('Cron-Job-Token');

        if($cron_job_token=='tBhwqZhWEfKoy2aTlkjWYPtcUOzjOvAcoUDw9l2N07No9VjD6ZL7zf8BbcqBC2i3'){
            return $next($request);
        }else{
            abort(404);
        }
        
    }
}
