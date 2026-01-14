<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        // This middleware should only run after authentication
        // If user is not authenticated, Filament's Authenticate middleware should have handled it
        if (!$user) {
            abort(403, 'Unauthorized. Please login first.');
        }
        
        // Check if user has super_admin role or is_admin flag
        if (!$user->hasRole('super_admin') && !$user->is_admin) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        return $next($request);
    }
}
