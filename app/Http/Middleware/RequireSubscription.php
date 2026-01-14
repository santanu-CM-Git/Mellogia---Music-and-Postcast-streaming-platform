<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        // Admins don't need subscription
        if (auth()->check() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        // Check if subscription is required via site settings
        $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired();
        
        // If subscription is not required, allow access
        if (!$subscriptionRequired) {
            return $next($request);
        }

        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        $user = auth()->user();

        if (!$user->hasActiveSubscription()) {
            return redirect()->route('subscriptions.index')
                ->with('error', 'You need an active subscription to play songs. Start your free trial or subscribe now!');
        }

        return $next($request);
    }
}