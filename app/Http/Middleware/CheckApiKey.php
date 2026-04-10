<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        $headerKey = trim($request->header('X-API-KEY'));
        $envKey = config('services.sale_suite.token');

        // \Log::info('Header key:', ['key' => $headerKey]);
        // \Log::info('Env key:', ['envKey' => $envKey]);

        if ($headerKey !== $envKey) {
            return response()->json([
                'error' => 'Unauthorized',
                //'header_key' => $headerKey,
                //'env_key' => $envKey
            ], 401);
        }

        return $next($request);
    }
}
