<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Show invoice for a subscription payment (public – anyone with the link can view).
     */
    public function show(Request $request, Payment $payment)
    {
        $payment->load(['user', 'subscription', 'userSubscription']);
        $user = $payment->user;
        $subscription = $payment->subscription;

        $invoiceNumber = 'MG-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
        $invoiceDate = $payment->paid_at ?? $payment->created_at;
        $amount = (float) $payment->amount;
        $currency = strtoupper($payment->currency ?? 'usd');
        $planName = $subscription?->name ?? $payment->description ?? 'Subscription';

        $billingPeriodStart = $invoiceDate;
        $billingPeriodEnd = null;
        if ($payment->userSubscription) {
            $billingPeriodStart = $payment->userSubscription->purchase_date;
            $billingPeriodEnd = $payment->userSubscription->expires_at;
        } elseif ($subscription && $invoiceDate) {
            $billingPeriodEnd = $invoiceDate->copy()->addDays((int) $subscription->duration);
        }

        return view('frontend.invoice', [
            'payment' => $payment,
            'user' => $user,
            'subscription' => $subscription,
            'invoiceNumber' => $invoiceNumber,
            'invoiceDate' => $invoiceDate,
            'billingPeriodStart' => $billingPeriodStart,
            'billingPeriodEnd' => $billingPeriodEnd,
            'amount' => $amount,
            'currency' => $currency,
            'planName' => $planName,
            'status' => $payment->status,
        ]);
    }
}
