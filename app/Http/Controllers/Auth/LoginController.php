<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('frontend.login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->email;

        // Generate 4-digit OTP
        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Store OTP in cache with 5 minutes expiry
        $cacheKey = 'otp_' . $email;
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        // Send OTP via email
        try {
            Mail::raw("Your OTP for login is: {$otp}. This OTP will expire in 5 minutes.", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Your Login OTP - Mellogia');
            });
        } catch (\Exception $mailException) {
            Log::error('Failed to send OTP email: ' . $mailException->getMessage());
        }

        // Store email in session for OTP verification page
        $request->session()->put('login_email', $email);

        return redirect()->route('login.otp')->with('success', 'OTP has been sent to your email address.');
    }

    public function showOtpForm(Request $request)
    {
        // Get email from query parameter or session
        $email = $request->query('email') ?? $request->session()->get('login_email');

        if (!$email) {
            return redirect()->route('login')->with('error', 'Please enter your email first.');
        }

        // Store email in session if from query parameter
        if ($request->query('email')) {
            $request->session()->put('login_email', $email);
        }

        return view('frontend.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp_code' => 'required|string|size:4',
        ]);

        $email = $request->email;
        $otp = $request->otp_code;

        // Verify OTP
        $cacheKey = 'otp_' . $email;
        $storedOtp = Cache::get($cacheKey);

        if (!$storedOtp) {
            return redirect()->route('login.otp')->withErrors(['otp' => 'OTP has expired or not found. Please request a new OTP.'])->withInput();
        }

        if ($storedOtp !== $otp) {
            return redirect()->route('login.otp')->withErrors(['otp' => 'Invalid OTP. Please check and try again.'])->withInput();
        }

        // OTP is valid, delete it from cache
        Cache::forget($cacheKey);

        // Check if user exists, if not create a new user
        $user = User::where('email', $email)->first();

        if (!$user) {
            // Create new user
            $user = User::create([
                'name' => explode('@', $email)[0],
                'email' => $email,
                'email_verified_at' => now(), // Email is verified via OTP
            ]);

            // Fire registered event
            event(new Registered($user));
        }

        // Login the user
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Clear login email from session
        $request->session()->forget('login_email');

        // Start trial if user doesn't have subscription
        if (!$user->hasActiveSubscription() && !$user->trial_ends_at) {
            $subscription = \App\Models\Subscription::where('is_active', true)->first();
            $trialDays = $subscription?->trial_days ?? 15;
            $user->startTrial($trialDays);
        }

        // Redirect to onboarding if new user
        if (!$user->hasCompletedOnboarding()) {
            return redirect()->route('onboarding.show');
        }

        return redirect()->intended(route('home'));
    }

    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('login_email');

        if (!$email) {
            return redirect()->route('login')->with('error', 'Please enter your email first.');
        }

        // Generate new 4-digit OTP
        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Store OTP in cache with 5 minutes expiry
        $cacheKey = 'otp_' . $email;
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        // Send OTP via email
        try {
            Mail::raw("Your OTP for login is: {$otp}. This OTP will expire in 5 minutes.", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Your Login OTP - Mellogia');
            });
        } catch (\Exception $mailException) {
            Log::error('Failed to send OTP email: ' . $mailException->getMessage());
        }

        return redirect()->route('login.otp')->with('success', 'A new OTP has been sent to your email address.');
    }

    public function createWebSession(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        // Login the user for web session
        Auth::login($user);
        $request->session()->regenerate();

        // Clear login email from session
        $request->session()->forget('login_email');

        // Start trial if user doesn't have subscription
        if (!$user->hasActiveSubscription() && !$user->trial_ends_at) {
            $subscription = \App\Models\Subscription::where('is_active', true)->first();
            $trialDays = $subscription?->trial_days ?? 15;
            $user->startTrial($trialDays);
        }

        return response()->json([
            'success' => true,
            'message' => 'Session created successfully',
            'onboarding_completed' => $user->hasCompletedOnboarding(),
        ]);
    }

    public function login(Request $request)
    {
        // This method is kept for backward compatibility but redirects to OTP flow
        return $this->sendOtp($request);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
