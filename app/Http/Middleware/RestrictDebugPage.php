<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictDebugPage
{
    public function handle($request, Closure $next)
    {

        $allowedIPs = ['178.131.21.62','86.109.32.131','91.107.163.212'];

        $clientIP = $request->ip();

        if (in_array($clientIP, $allowedIPs)) {
            config(['app.debug' => true]);
            return $next($request);
        }
        config(['app.debug' => false]);
        return $next($request);
    }
}
