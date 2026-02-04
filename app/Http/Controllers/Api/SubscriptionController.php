<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\UserSubscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * List all subscriptions with the current user's active plan marked.
     * GET /api/subscriptions (auth required).
     * is_my_plan is based on user_subscriptions table (latest active record).
     */
    public function index(Request $request)
    {
        $subscriptions = $this->getActiveSubscriptions();
        $user = $request->user();
        $myPlanId = $user ? $this->getMyPlanIdFromUserSubscription($user) : null;

        $activeUserSub = $user ? $this->getActiveUserSubscriptionRecord($user) : null;

        return response()->json([
            'success' => true,
            'data' => [
                'subscriptions' => $this->formatSubscriptionsForApi($subscriptions, $myPlanId),
                'my_plan_id' => $myPlanId,
                'user_subscription' => $activeUserSub ? $this->formatUserSubscriptionForApi($activeUserSub) : null,
                'user' => $user,
            ],
        ]);
    }

    /**
     * Active subscriptions API: returns only active, non-deleted plans.
     * GET /api/subscriptions/active
     * When authenticated, is_my_plan is based on user_subscriptions table.
     */
    public function active(Request $request)
    {
        $subscriptions = $this->getActiveSubscriptions();
        $user = $request->user();
        $myPlanId = $user ? $this->getMyPlanIdFromUserSubscription($user) : null;

        $activeUserSub = $user ? $this->getActiveUserSubscriptionRecord($user) : null;

        return response()->json([
            'success' => true,
            'data' => [
                'subscriptions' => $this->formatSubscriptionsForApi($subscriptions, $myPlanId),
                'my_plan_id' => $myPlanId,
                'user_subscription' => $activeUserSub ? $this->formatUserSubscriptionForApi($activeUserSub) : null,
            ],
        ]);
    }

    /**
     * Get the user's latest active user_subscription record.
     */
    private function getActiveUserSubscriptionRecord($user): ?UserSubscription
    {
        return UserSubscription::where('user_id', $user->id)
            ->active()
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Get the user's current plan id from user_subscriptions (latest active), else user.subscription_id.
     */
    private function getMyPlanIdFromUserSubscription($user): ?int
    {
        $latest = $this->getActiveUserSubscriptionRecord($user);

        if ($latest) {
            return (int) $latest->subscription_id;
        }

        return $user->subscription_id !== null ? (int) $user->subscription_id : null;
    }

    /**
     * Format user_subscription for API response.
     */
    private function formatUserSubscriptionForApi(UserSubscription $us): array
    {
        return [
            'id' => $us->id,
            'user_id' => $us->user_id,
            'subscription_id' => $us->subscription_id,
            'plan_name' => $us->plan_name,
            'price' => (float) $us->price,
            'currency' => $us->currency,
            'duration_days' => (int) $us->duration_days,
            'songs_limit' => $us->songs_limit,
            'listen_limit_label' => $us->songs_limit === null ? 'Unlimited' : ((int) $us->songs_limit . ' songs'),
            'purchase_date' => $us->purchase_date?->toIso8601String(),
            'expires_at' => $us->expires_at?->toIso8601String(),
            'listened_count' => (int) $us->listened_count,
            'is_active' => $us->isActive(),
        ];
    }

    /**
     * Get active subscriptions (is_active = true, not soft-deleted).
     */
    private function getActiveSubscriptions()
    {
        return Subscription::where('is_active', true)->orderBy('price')->get();
    }

    /**
     * Format subscription models for API response.
     * @param  int|null  $myPlanId  Current user's subscription id to set is_my_plan
     */
    private function formatSubscriptionsForApi($subscriptions, $myPlanId = null)
    {
        $myPlanId = $myPlanId !== null ? (int) $myPlanId : null;

        return $subscriptions->map(function (Subscription $s) use ($myPlanId) {
            $planId = (int) $s->id;
            return [
                'id' => $s->id,
                'name' => $s->name,
                'description' => $s->description,
                'price' => (float) $s->price,
                'duration' => (int) $s->duration,
                'duration_label' => (int) $s->duration === 1 ? '1 day' : ((int) $s->duration . ' days'),
                'songs_limit' => $s->songs_limit,
                'listen_limit_label' => $s->listen_limit_label,
                'is_unlimited_listens' => $s->isUnlimitedListens(),
                'is_active' => $s->is_active,
                'is_my_plan' => $myPlanId !== null && $planId === $myPlanId,
            ];
        })->values()->all();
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

        // Record payment (direct subscription, no Stripe)
        $payment = Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'amount' => $subscription->price,
            'currency' => 'usd',
            'status' => 'succeeded',
            'description' => "Subscription: {$subscription->name}",
            'paid_at' => now(),
            'metadata' => [
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'duration_days' => (int) $subscription->duration,
                'expires_at' => $expiresAt->toIso8601String(),
            ],
        ]);

        // Store user subscription record (plan details, validity, listen tracking)
        UserSubscription::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'payment_id' => $payment->id,
            'plan_name' => $subscription->name,
            'price' => $subscription->price,
            'currency' => 'usd',
            'duration_days' => (int) $subscription->duration,
            'songs_limit' => $subscription->songs_limit,
            'purchase_date' => now(),
            'expires_at' => $expiresAt,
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

    /**
     * My active plan API: returns the current user's plan.
     * Initially all users are on the free plan; they can subscribe to any plan.
     * GET /api/subscriptions/my-plan
     */
    public function myActivePlan(Request $request)
    {
        $user = $request->user();

        // If user has no subscription_id, assign free plan (initially all users go to free plan)
        if (!$user->subscription_id) {
            $freePlan = Subscription::getFreePlan();
            if ($freePlan) {
                $user->update(['subscription_id' => $freePlan->id]);
                $user->refresh();
            }
        }

        $plan = $user->subscription;
        if (!$plan) {
            $plan = Subscription::getFreePlan();
        }

        $isExpired = $user->subscription_expires_at && $user->subscription_expires_at->isPast();
        $planData = $plan ? $this->formatOnePlanForApi($plan) : null;

        if ($planData) {
            $planData['subscription_expires_at'] = $user->subscription_expires_at?->toIso8601String();
            $planData['is_expired'] = $isExpired;
            $planData['is_free_plan'] = (float) $plan->price === 0.0;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'plan' => $planData,
                'has_active_subscription' => $user->hasActiveSubscription(),
            ],
        ]);
    }

    /**
     * Format a single subscription for API response.
     */
    private function formatOnePlanForApi(Subscription $s): array
    {
        return [
            'id' => $s->id,
            'name' => $s->name,
            'description' => $s->description,
            'price' => (float) $s->price,
            'duration' => (int) $s->duration,
            'duration_label' => (int) $s->duration === 1 ? '1 day' : ((int) $s->duration . ' days'),
            'songs_limit' => $s->songs_limit,
            'listen_limit_label' => $s->listen_limit_label,
            'is_unlimited_listens' => $s->isUnlimitedListens(),
            'is_active' => $s->is_active,
        ];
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

