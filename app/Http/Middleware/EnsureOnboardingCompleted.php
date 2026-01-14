<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        // Only check if user is authenticated
        if ($user && !$user->hasCompletedOnboarding()) {
            // Don't redirect if already on onboarding page
            if (!$request->routeIs('onboarding.*')) {
                return redirect()->route('onboarding.show');
            }
        }

        return $next($request);
    }
}
