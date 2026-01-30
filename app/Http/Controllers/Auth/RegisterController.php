<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('frontend.register');
    }

    public function step1(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
        ]);

        // Store name in session
        $request->session()->put('register_first_name', $request->first_name);
        $request->session()->put('register_last_name', $request->last_name);

        return redirect()->route('register.step2');
    }

    public function showStep2(Request $request)
    {
        if (!$request->session()->has('register_first_name')) {
            return redirect()->route('register')->with('error', 'Please enter your name first.');
        }

        return view('frontend.register-email');
    }

    public function step2(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        ]);

        $email = $request->email;

        // Store email in session
        $request->session()->put('register_email', $email);

        // Generate 4-digit OTP
        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Store OTP in cache with 5 minutes expiry
        $cacheKey = 'otp_' . $email;
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        // Send OTP via email
        try {
            Mail::raw("Your OTP for registration is: {$otp}. This OTP will expire in 5 minutes.", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Your Registration OTP - Mellogia');
            });
        } catch (\Exception $mailException) {
            Log::error('Failed to send OTP email: ' . $mailException->getMessage());
        }

        return redirect()->route('register.otp')->with('success', 'OTP has been sent to your email address.');
    }

    public function showOtpForm(Request $request)
    {
        if (!$request->session()->has('register_email')) {
            return redirect()->route('register')->with('error', 'Please complete the registration steps.');
        }

        return view('frontend.register-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => ['required', 'string', 'size:4'],
        ]);

        $email = $request->session()->get('register_email');
        $first_name = $request->session()->get('register_first_name');
        $last_name = $request->session()->get('register_last_name');
        $otp = $request->otp_code;

        if (!$email || !$first_name || !$last_name) {
            return redirect()->route('register')->with('error', 'Session expired. Please start again.');
        }

        // Verify OTP
        $cacheKey = 'otp_' . $email;
        $storedOtp = Cache::get($cacheKey);

        if (!$storedOtp) {
            return redirect()->route('register.otp')->withErrors(['otp' => 'OTP has expired or not found. Please request a new OTP.'])->withInput();
        }

        if ($storedOtp !== $otp) {
            return redirect()->route('register.otp')->withErrors(['otp' => 'Invalid OTP. Please check and try again.'])->withInput();
        }

        // OTP is valid, delete it from cache
        Cache::forget($cacheKey);

        // Create user
        $user = User::create([
            'name' => trim($first_name . ' ' . $last_name),
            'email' => $email,
            'email_verified_at' => now(), // Email is verified via OTP
        ]);

        // Fire registered event
        event(new Registered($user));

        // Clear registration data from session
        $request->session()->forget('register_first_name');
        $request->session()->forget('register_last_name');
        $request->session()->forget('register_email');

        // Login the user
        Auth::login($user);
        $request->session()->regenerate();

        // Start trial period
        $subscription = \App\Models\Subscription::where('is_active', true)->first();
        $trialDays = $subscription?->trial_days ?? 15;
        $user->startTrial($trialDays);

        // Redirect to genre selection page
        return redirect()->route('genre.show');
    }

    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('register_email');

        if (!$email) {
            return redirect()->route('register')->with('error', 'Please complete the registration steps.');
        }

        // Generate new 4-digit OTP
        $otp = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Store OTP in cache with 5 minutes expiry
        $cacheKey = 'otp_' . $email;
        Cache::put($cacheKey, $otp, now()->addMinutes(5));

        // Send OTP via email
        try {
            Mail::raw("Your OTP for registration is: {$otp}. This OTP will expire in 5 minutes.", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Your Registration OTP - Mellogia');
            });
        } catch (\Exception $mailException) {
            Log::error('Failed to send OTP email: ' . $mailException->getMessage());
        }

        return redirect()->route('register.otp')->with('success', 'A new OTP has been sent to your email address.');
    }

    // Keep old register method for backward compatibility
    public function register(Request $request)
    {
        return $this->step1($request);
    }
}
