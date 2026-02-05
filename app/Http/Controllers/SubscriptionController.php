<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $subscriptions = Subscription::where('is_active', true)->orderBy('price')->get();
        $currentPlan = $user->subscription;
        $currentUserSub = $user->userSubscriptions()->active()->first();
        $listenedCount = $currentUserSub ? (int) ($currentUserSub->listened_count ?? 0) : 0;
        $songsLimit = $currentPlan !== null
            ? (int) ($currentPlan->songs_limit ?? 0)
            : 5;
        if ($songsLimit <= 0) {
            $songsLimit = 5;
        }
        $payments = Payment::where('user_id', $user->id)
            ->whereNotNull('subscription_id')
            ->with('subscription')
            ->orderByDesc('paid_at')
            ->get();

        return view('frontend.subscriptions.index', compact(
            'subscriptions', 'user', 'currentPlan', 'currentUserSub',
            'listenedCount', 'songsLimit', 'payments'
        ));
    }

    public function subscribe(Request $request, Subscription $subscription)
    {
        $user = Auth::user();

        // If payment method is provided, use Stripe
        if ($request->has('payment_method_id') || $request->has('payment_intent_id')) {
            // Redirect to Stripe payment flow
            return redirect()->route('stripe.create-payment-intent', $subscription);
        }

        // Calculate expiration date based on duration (dynamic parsing)
        $expiresAt = self::calculateExpirationDate($subscription->duration);

        $user->update([
            'subscription_id' => $subscription->id,
            'subscription_expires_at' => $expiresAt,
            'trial_ends_at' => null, // End trial when subscribing
        ]);

        return redirect()->route('home')->with('success', 'Subscription activated successfully!');
    }

    public function mySubscription()
    {
        $user = Auth::user();
        return view('subscriptions.my-subscription', compact('user'));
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
