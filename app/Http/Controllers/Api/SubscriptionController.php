<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $subscriptions = Subscription::where('is_active', true)->get();
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'subscriptions' => $subscriptions,
                'user' => $user,
            ],
        ]);
    }

    public function subscribe(Request $request, Subscription $subscription)
    {
        $user = $request->user();
        
        // If payment method is provided, use Stripe
        if ($request->has('payment_method_id') || $request->has('payment_intent_id')) {
            // Use Stripe payment flow
            $stripeController = new \App\Http\Controllers\Api\StripeController();
            return $stripeController->confirmPayment($request);
        }
        
        // Calculate expiration date based on duration (dynamic parsing)
        $expiresAt = self::calculateExpirationDate($subscription->duration);

        $user->update([
            'subscription_id' => $subscription->id,
            'subscription_expires_at' => $expiresAt,
            'trial_ends_at' => null, // End trial when subscribing
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subscription activated successfully!',
            'data' => [
                'user' => $user->fresh(),
                'subscription' => $subscription,
            ],
        ]);
    }

    public function mySubscription(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'has_active_subscription' => $user->hasActiveSubscription(),
                'subscription' => $user->subscription,
                'subscription_expires_at' => $user->subscription_expires_at,
                'trial_ends_at' => $user->trial_ends_at,
            ],
        ]);
    }

    /**
     * Calculate expiration date based on duration (number of days)
     */
    private static function calculateExpirationDate($duration): \Carbon\Carbon
    {
        // If it's a number, treat it as days
        $days = (int) $duration;
        if ($days > 0) {
            return now()->addDays($days);
        }

        // Fallback: try to parse string format (for backward compatibility)
        $durationStr = strtolower(trim((string) $duration));
        $durationStr = str_replace('_', ' ', $durationStr);

        // Try to extract number from string
        if (preg_match('/(\d+)/', $durationStr, $matches)) {
            $days = (int) $matches[1];
            return now()->addDays($days);
        }

        // Default fallback: 30 days
        return now()->addDays(30);
    }
}

