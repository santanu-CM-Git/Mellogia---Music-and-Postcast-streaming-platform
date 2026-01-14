<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use App\Models\User;
use App\Models\Payment;

class StripeWebhookController extends Controller
{
    public function __construct()
    {
        $stripeSecret = \App\Models\SiteSetting::getStripeSecret() ?? config('services.stripe.secret');
        Stripe::setApiKey($stripeSecret);
    }

    /**
     * Handle Stripe webhook events
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = \App\Models\SiteSetting::getStripeWebhookSecret() ?? config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Stripe webhook: Invalid payload', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (SignatureVerificationException $e) {
            Log::error('Stripe webhook: Invalid signature', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;
            case 'customer.subscription.created':
            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($event->data->object);
                break;
            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($event->data->object);
                break;
            default:
                Log::info('Stripe webhook: Unhandled event type', ['type' => $event->type]);
        }

        return response()->json(['received' => true]);
    }

    /**
     * Handle successful payment intent
     */
    private function handlePaymentIntentSucceeded($paymentIntent)
    {
        $userId = $paymentIntent->metadata->user_id ?? null;
        $subscriptionId = $paymentIntent->metadata->subscription_id ?? null;

        // Update payment record
        $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        if ($payment) {
            $payment->update([
                'status' => 'succeeded',
                'paid_at' => now(),
            ]);
        } else {
            // Create payment record if it doesn't exist (from webhook)
            Payment::create([
                'user_id' => $userId,
                'subscription_id' => $subscriptionId,
                'stripe_payment_intent_id' => $paymentIntent->id,
                'stripe_customer_id' => $paymentIntent->customer ?? null,
                'amount' => $paymentIntent->amount / 100, // Convert from cents
                'currency' => $paymentIntent->currency ?? 'usd',
                'status' => 'succeeded',
                'paid_at' => now(),
                'metadata' => [
                    'user_id' => $userId,
                    'subscription_id' => $subscriptionId,
                ],
            ]);
        }

        if ($userId && $subscriptionId) {
            $user = User::find($userId);
            if ($user) {
                $subscription = \App\Models\Subscription::find($subscriptionId);
                if ($subscription) {
                    $expiresAt = $this->calculateExpirationDate($subscription->duration);
                    
                    $user->update([
                        'subscription_id' => $subscriptionId,
                        'subscription_expires_at' => $expiresAt,
                        'trial_ends_at' => null,
                    ]);

                    Log::info('Stripe webhook: Subscription activated', [
                        'user_id' => $userId,
                        'subscription_id' => $subscriptionId,
                    ]);
                }
            }
        }
    }

    /**
     * Handle failed payment intent
     */
    private function handlePaymentIntentFailed($paymentIntent)
    {
        // Update payment record
        $payment = Payment::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        if ($payment) {
            $payment->update([
                'status' => 'failed',
            ]);
        }

        Log::warning('Stripe webhook: Payment failed', [
            'payment_intent_id' => $paymentIntent->id,
            'error' => $paymentIntent->last_payment_error->message ?? 'Unknown error',
        ]);
    }

    /**
     * Handle subscription updated
     */
    private function handleSubscriptionUpdated($subscription)
    {
        // Handle subscription updates if needed
        Log::info('Stripe webhook: Subscription updated', [
            'subscription_id' => $subscription->id,
        ]);
    }

    /**
     * Handle subscription deleted
     */
    private function handleSubscriptionDeleted($subscription)
    {
        // Handle subscription cancellation if needed
        Log::info('Stripe webhook: Subscription deleted', [
            'subscription_id' => $subscription->id,
        ]);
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

