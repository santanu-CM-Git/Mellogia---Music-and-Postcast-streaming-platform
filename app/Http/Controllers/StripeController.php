<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $user = Auth::user();
        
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

        $user = Auth::user();
        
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

            return redirect()->route('subscriptions.my')
                ->with('success', 'Subscription activated successfully!');
        } catch (ApiErrorException $e) {
            return redirect()->back()
                ->with('error', 'Payment confirmation failed: ' . $e->getMessage());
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

