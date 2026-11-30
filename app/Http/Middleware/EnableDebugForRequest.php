<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnableDebugForRequest
{
    /**
     * Show detailed errors for a single request when a secret token is supplied.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configured = (string) config('app.debug_token');

        if ($configured === '') {
            return $next($request);
        }

        $provided = $request->query('debug_token') ?? $request->query('enable_errors');

        if (is_string($provided) && hash_equals($configured, $provided)) {
            config(['app.debug' => true]);
        }

        return $next($request);
    }
}
