<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAgent
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @param  string|null  $guard
	 * @return mixed
	 */
	public function handle($request, Closure $next, $guard = 'agent')
	{
	    if (Auth::guard($guard)->check()) {
	    	if ($request->route()->uri()=='billing/login' || $request->route()->uri()=='billing') {
	    		return redirect('billing/dashboard');
	    	}
	        return redirect('agent/dashboard');
	    }

	    return $next($request);
	}
}