<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Customer;
use Stripe\Exception\ApiErrorException;

class StripeController extends Controller
{
    public function __construct()
    {
        $stripeSecret = \App\Models\SiteSetting::getStripeSecret() ?? config('services.stripe.secret');
        Stripe::setApiKey($stripeSecret);
    }

    /**
     * Create payment intent for subscription
     */
    public function createPaymentIntent(Request $request, Subscription $subscription)
    {
        $user = $request->user();

        try {
            // Create or retrieve Stripe customer
            $customer = $this->getOrCreateCustomer($user);

            // Create payment intent
            $paymentIntent = PaymentIntent::create([
                'amount' => (int)($subscription->price * 100), // Convert to cents
                'currency' => 'usd',
                'customer' => $customer->id,
                'metadata' => [
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                ],
            ]);

            // Create payment record
            Payment::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'stripe_payment_intent_id' => $paymentIntent->id,
                'stripe_customer_id' => $customer->id,
                'amount' => $subscription->price,
                'currency' => 'usd',
                'status' => 'pending',
                'description' => "Subscription: {$subscription->name}",
                'metadata' => [
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                ],
            ]);

            return response()->json([
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ]);
        } catch (ApiErrorException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Confirm payment and activate subscription
     */
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
            'subscription_id' => 'required|exists:subscriptions,id',
        ]);

        $user = $request->user();

        try {
            $paymentIntent = PaymentIntent::retrieve($request->payment_intent_id);

            if ($paymentIntent->status !== 'succeeded') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not completed',
                ], 400);
            }

            $subscription = Subscription::findOrFail($request->subscription_id);

            // Calculate expiration date
            $expiresAt = $this->calculateExpirationDate($subscription->duration);

            // Update user subscription
            $user->update([
                'subscription_id' => $subscription->id,
                'subscription_expires_at' => $expiresAt,
                'trial_ends_at' => null,
            ]);

            // Update payment record
            $payment = Payment::where('stripe_payment_intent_id', $request->payment_intent_id)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'succeeded',
                    'paid_at' => now(),
                ]);
            }

            // Store user subscription record (plan details, validity, listen tracking)
            UserSubscription::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'payment_id' => $payment?->id,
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
        } catch (ApiErrorException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment confirmation failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get or create Stripe customer
     */
    private function getOrCreateCustomer($user)
    {
        if ($user->stripe_customer_id) {
            try {
                return Customer::retrieve($user->stripe_customer_id);
            } catch (ApiErrorException $e) {
                // Customer doesn't exist, create new one
            }
        }

        $customer = Customer::create([
            'email' => $user->email,
            'name' => $user->name,
            'metadata' => [
                'user_id' => $user->id,
            ],
        ]);

        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }

    /**
     * Calculate expiration date based on duration
     */
    private function calculateExpirationDate($duration): \Carbon\Carbon
    {
        $days = (int) $duration;
        if ($days > 0) {
            return now()->addDays($days);
        }

        $durationStr = strtolower(trim((string) $duration));
        $durationStr = str_replace('_', ' ', $durationStr);

        if (preg_match('/(\d+)/', $durationStr, $matches)) {
            $days = (int) $matches[1];
            return now()->addDays($days);
        }

        return now()->addDays(30);
    }
}

