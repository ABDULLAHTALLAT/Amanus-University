<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorChallengePassed
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->hasTwoFactor() && $request->session()->get('two_factor_passed') !== $user->id) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
