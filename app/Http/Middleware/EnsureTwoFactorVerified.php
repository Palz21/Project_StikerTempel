<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->two_factor_enabled) {
            return $next($request);
        }

        if ($request->routeIs('two-factor.*') || $request->routeIs('filament.admin.auth.logout')) {
            return $next($request);
        }

        if ((int) $request->session()->get('two_factor_verified_user_id') === (int) $user->id) {
            return $next($request);
        }

        return redirect()->route('two-factor.challenge');
    }
}
