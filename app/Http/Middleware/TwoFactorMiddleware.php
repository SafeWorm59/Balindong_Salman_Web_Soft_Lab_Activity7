<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // If user is not authenticated, continue
        if (!$user) {
            return $next($request);
        }

        // If 2FA is not enabled for this user, continue
        if (!$user->two_factor_enabled) {
            return $next($request);
        }

        // If 2FA is verified, continue
        if ($request->session()->get('2fa_verified')) {
            return $next($request);
        }
        
        // If 2FA pending, redirect to form
        if ($request->session()->get('2fa_pending')) {
            return redirect()->route('2fa.form');
        }

        return $next($request);
    }
}

