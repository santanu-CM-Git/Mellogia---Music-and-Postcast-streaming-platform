<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    /**
     * List subscription payments only (billing history for plans).
     * GET /api/billing
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $payments = $user->payments()
            ->whereNotNull('subscription_id')
            ->with('subscription:id,name,price,duration,songs_limit')
            ->orderByDesc('created_at')
            ->get();

        $data = $payments->map(function ($payment) {
            return [
                'id' => $payment->id,
                'invoice_url' => route('invoice.show', $payment),
                'subscription_id' => $payment->subscription_id,
                'subscription' => $payment->subscription ? [
                    'id' => $payment->subscription->id,
                    'name' => $payment->subscription->name,
                    'price' => (float) $payment->subscription->price,
                    'duration' => (int) $payment->subscription->duration,
                    'songs_limit' => $payment->subscription->songs_limit,
                ] : null,
                'amount' => (float) $payment->amount,
                'currency' => $payment->currency,
                'status' => $payment->status,
                'description' => $payment->description,
                'paid_at' => $payment->paid_at?->toIso8601String(),
                'created_at' => $payment->created_at->toIso8601String(),
                'metadata' => $payment->metadata,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'payments' => $data,
            ],
        ]);
    }
}
