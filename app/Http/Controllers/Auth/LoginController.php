<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Start trial if user doesn't have subscription
            $user = Auth::user();
            if (!$user->hasActiveSubscription() && !$user->trial_ends_at) {
                // Get default trial days from subscription or use 15 days
                $subscription = \App\Models\Subscription::where('is_active', true)->first();
                $trialDays = $subscription?->trial_days ?? 15;
                $user->startTrial($trialDays);
            }

            return redirect()->intended(route('home'));
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}