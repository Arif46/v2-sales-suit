<?php

namespace App\Http\Middleware;

use Closure;

class CheckBillingAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!auth()->guard('agent')->user()->primary) {
            abort(404);
        }
        return $next($request);
    }
}
