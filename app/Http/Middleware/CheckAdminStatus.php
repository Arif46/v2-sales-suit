<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckAdminStatus {

	public function handle($request, Closure $next, $guard = 'admin'){
				
		$admin=\App\Models\Admin::where('email', $request->email)->first();
		
		if(empty($admin)){
			return back()->with('error','Unknown Email address!');
		}elseif($admin->status=='0'){
            return back()->with('error','Account is de-activated!');
        }

	    return $next($request);
		
	}
	
}