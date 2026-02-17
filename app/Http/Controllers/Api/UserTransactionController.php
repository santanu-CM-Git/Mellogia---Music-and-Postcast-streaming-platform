<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserTransactionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Summary stats
            $totalSpent = $user->payments()->where('status', 'succeeded')->sum('amount');
            $subscriptionSpent = $user->payments()->where('status', 'succeeded')->whereNotNull('subscription_id')->sum('amount');
            $podcastSpent = $user->payments()->where('status', 'succeeded')->whereNotNull('podcast_id')->sum('amount');
            $totalTransactions = $user->payments()->where('status', 'succeeded')->count();

            // Paginated transactions
            $payments = $user->payments()
                ->with(['subscription:id,name,price', 'podcast:id,title,image,price'])
                ->where('status', 'succeeded')
                ->latest('paid_at')
                ->paginate($request->get('per_page', 15));

            // Transform payment data
            $payments->getCollection()->transform(function ($payment) {
                return [
                    'id' => $payment->id,
                    'type' => $payment->subscription_id ? 'subscription' : ($payment->podcast_id ? 'podcast' : 'other'),
                    'description' => $payment->subscription_id && $payment->subscription
                        ? $payment->subscription->name . ' Plan'
                        : ($payment->podcast_id && $payment->podcast
                            ? $payment->podcast->title
                            : ($payment->description ?? 'Payment')),
                    'amount' => (float) $payment->amount,
                    'currency' => $payment->currency ?? 'USD',
                    'status' => $payment->status,
                    'paid_at' => $payment->paid_at?->toISOString() ?? $payment->created_at->toISOString(),
                    'subscription' => $payment->subscription ? [
                        'id' => $payment->subscription->id,
                        'name' => $payment->subscription->name,
                        'price' => (float) $payment->subscription->price,
                    ] : null,
                    'podcast' => $payment->podcast ? [
                        'id' => $payment->podcast->id,
                        'title' => $payment->podcast->title,
                        'image' => $payment->podcast->image,
                        'price' => (float) $payment->podcast->price,
                    ] : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'summary' => [
                        'total_spent' => (float) $totalSpent,
                        'subscription_spent' => (float) $subscriptionSpent,
                        'podcast_spent' => (float) $podcastSpent,
                        'total_transactions' => $totalTransactions,
                    ],
                    'transactions' => $payments,
                ],
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching user transactions: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching transactions.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
