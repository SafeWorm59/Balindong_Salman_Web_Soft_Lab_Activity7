<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class TieredRateLimiter
{
    public function handle(Request $request, Closure $next, string $tier = 'public'): Response
    {
        $user = $request->user();
        $key = $user ? 'user:' . $user->id : 'ip:' . $request->ip();

        $limits = [
            'public' => 30,   // /min
            'standard' => 60,
            'premium' => 300,
            'admin' => 1000,
            'auth' => 10,
        ];

        $limit = $limits[$tier] ?? 30;
        $decaySeconds = 60; // per minute

        $exceeded = RateLimiter::tooManyAttempts($key, $limit);

        if ($exceeded) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'message' => 'Rate limit exceeded. Retry in ' . $seconds . 's',
                'retry_after' => $seconds,
            ], 429, [
                'X-RateLimit-Limit' => $limit,
                'X-RateLimit-Remaining' => 0,
                'Retry-After' => $seconds,
            ]);
        }

        RateLimiter::hit($key, $decaySeconds);

        $response = $next($request);

        $response->headers->set('X-RateLimit-Limit', $limit);
        $response->headers->set('X-RateLimit-Remaining', RateLimiter::remaining($key, $limit));
        $response->headers->set('X-RateLimit-Reset', RateLimiter::availableIn($key));

        return $response;
    }
}
