<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'email_verified_at' => now(),
                ]);

                // Start trial period
                $subscription = \App\Models\Subscription::where('is_active', true)->first();
                $trialDays = $subscription?->trial_days ?? 15;
                $user->startTrial($trialDays);
            } else {
                // Update google_id if not set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->id;
                    $user->save();
                }

                // Start trial if user doesn't have subscription
                if (!$user->hasActiveSubscription() && !$user->trial_ends_at) {
                    $subscription = \App\Models\Subscription::where('is_active', true)->first();
                    $trialDays = $subscription?->trial_days ?? 15;
                    $user->startTrial($trialDays);
                }
            }

            Auth::login($user);

            // Redirect to onboarding if new user
            if (!$user->hasCompletedOnboarding()) {
                return redirect()->route('onboarding.show');
            }

            return redirect()->route('home');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Unable to login with Google. Please try again.');
        }
    }
}