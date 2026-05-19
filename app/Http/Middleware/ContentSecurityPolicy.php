<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ContentSecurityPolicy
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        // Development vs Production CSP
        if (app()->environment('production')) {
            // Production CSP - more restrictive
            $csp = "default-src 'self'; " .
                   "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
                   "style-src 'self' 'unsafe-inline'; " .
                   "img-src 'self' data: https:; " .
                   "font-src 'self' data:; " .
                   "connect-src 'self' https://*.inertiajs.com; " .
                   "frame-ancestors 'none'; " .
                   "base-uri 'self'; " .
                   "form-action 'self'";
        } else {
            // Development CSP - allows eval for Vue dev tools
            $csp = "default-src 'self'; " .
                   "script-src 'self' 'unsafe-eval' 'unsafe-inline' https://cdn.jsdelivr.net; " .
                   "style-src 'self' 'unsafe-inline'; " .
                   "img-src 'self' data: https:; " .
                   "font-src 'self' data:; " .
                   "connect-src 'self' https://*.inertiajs.com ws://localhost:* wss://localhost:*; " .
                   "frame-ancestors 'none'; " .
                   "base-uri 'self'";
        }
        
        $response->header('Content-Security-Policy', $csp);
        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('X-Frame-Options', 'DENY');
        $response->header('X-XSS-Protection', '1; mode=block');
        
        return $response;
    }
}