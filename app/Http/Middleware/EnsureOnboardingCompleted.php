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

        // Allow artist-profile routes without onboarding (e.g. after submitting artist application)
        if ($request->routeIs('artist-profile.*')) {
            return $next($request);
        }

        // Allow user profile and transactions routes without onboarding
        if ($request->routeIs('my-profile.*') || $request->routeIs('my-transactions')) {
            return $next($request);
        }

        // Allow subscription routes so subscription page opens without redirect
        if ($request->routeIs('subscriptions.*')) {
            return $next($request);
        }

        // Only check if user is authenticated
        if ($user && !$user->hasCompletedOnboarding()) {
            // Don't redirect if already on onboarding page
            if (!$request->routeIs('onboarding.*')) {
                if (\Illuminate\Support\Facades\Route::has('onboarding.show')) {
                    return redirect()->route('onboarding.show');
                }
                // Fallback if onboarding route is not defined (e.g. home)
                return redirect()->route('home');
            }
        }

        return $next($request);
    }
}
