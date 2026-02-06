<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsArtist
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            // Check if this is an API request
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required. Please login to access the artist dashboard.',
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to access the artist dashboard.');
        }

        $user = Auth::user();

        // Load relationships to ensure they're available
        $user->loadMissing(['artistProfile']);

        // Check if user has an artist profile
        if (!$user->artistProfile) {
            // If user doesn't have an artist profile, return error
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your authentication token is not registered as an artist profile. Please create an artist profile first to access the artist dashboard.',
                ], 403);
            }

            // For web requests, redirect to create profile
            return redirect()->route('artist-profile.create')
                ->with('error', 'You need to create an artist profile first to access the dashboard.');
        }

        // Check if artist profile is approved
        $status = $user->artistProfile->status;

        if ($status !== 'approved') {
            // For pending status, redirect to pending status page
            if ($status === 'pending') {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your artist profile is pending approval.',
                        'data' => ['status' => 'pending'],
                    ], 403);
                }
                return redirect()->route('artist.pending-status');
            }

            // For rejected or other statuses
            $message = match($status) {
                'rejected' => 'Your artist profile has been rejected. Please contact admin for more information.',
                default => 'Your artist profile is not approved. Please contact admin for more information.',
            };

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'data' => [
                        'status' => $status,
                        'rejection_reason' => $user->artistProfile->rejection_reason ?? null,
                    ],
                ], 403);
            }

            return redirect()->route('artist-profile.show')
                ->with('error', $message);
        }

        // Artist profile is approved, allow access
        return $next($request);
    }
}

