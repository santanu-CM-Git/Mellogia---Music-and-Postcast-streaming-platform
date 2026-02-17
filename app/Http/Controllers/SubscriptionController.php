<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $subscriptions = Subscription::where('is_active', true)->orderBy('price')->get();
        $currentPlan = $user->subscription;
        $currentUserSub = $user->userSubscriptions()->active()->orderByDesc('purchase_date')->first();
        $isExpired = false;

        if ($currentUserSub) {
            $listenedCount = (int) ($currentUserSub->listened_count ?? 0);
            $songsLimit = $currentUserSub->songs_limit; // null = unlimited
        } else {
            // Check for last expired paid subscription — honour its limits
            $lastExpiredSub = UserSubscription::where('user_id', $user->id)
                ->where('expires_at', '<=', now())
                ->orderByDesc('expires_at')
                ->first();

            if ($lastExpiredSub && $lastExpiredSub->price > 0) {
                $isExpired = true;
                $currentPlan = $lastExpiredSub->subscription ?? $currentPlan;
                $songsLimit = $lastExpiredSub->songs_limit; // null = unlimited
                $durationDays = (int) ($lastExpiredSub->duration_days ?? 30);
                $periodStart = now()->subDays($durationDays > 0 ? $durationDays : 30);
                $listenedCount = DB::table('song_play_history')
                    ->where('user_id', $user->id)
                    ->where('played_at', '>=', $periodStart)
                    ->count();
            } else {
                // Fallback: no subscription at all (free plan) – count from song_play_history
                $songsLimit = $currentPlan ? $currentPlan->songs_limit : 5;
                $durationDays = $currentPlan ? (int) ($currentPlan->duration ?? 30) : 30;
                $periodStart = now()->subDays($durationDays > 0 ? $durationDays : 30);
                $listenedCount = DB::table('song_play_history')
                    ->where('user_id', $user->id)
                    ->where('played_at', '>=', $periodStart)
                    ->count();
            }
        }
        $payments = Payment::where('user_id', $user->id)
            ->whereNotNull('subscription_id')
            ->with('subscription')
            ->orderByDesc('paid_at')
            ->get();

        return view('frontend.subscriptions.index', compact(
            'subscriptions', 'user', 'currentPlan', 'currentUserSub',
            'listenedCount', 'songsLimit', 'payments', 'isExpired'
        ));
    }
}
