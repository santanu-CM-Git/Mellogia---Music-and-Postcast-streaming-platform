<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            // Validate request data
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Fire registered event
            event(new Registered($user));

            // Start trial period
            // $subscription = \App\Models\Subscription::where('is_active', true)->first();
            // $trialDays = $subscription?->trial_days ?? 15;
            // $user->startTrial($trialDays);

            // Create authentication token
            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'user' => $user,
                'token' => $token,
                'onboarding_completed' => $user->hasCompletedOnboarding(),
            ], 201);

        } catch (ValidationException $e) {
            // Validation errors are handled automatically by Laravel
            // This catch is here for explicit handling if needed
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            // Handle any other exceptions (database errors, etc.)
            return response()->json([
                'success' => false,
                'message' => 'Registration failed. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred during registration.',
            ], 500);
        }
    }

    public function sendOtp(Request $request)
    {
        try {
            // Validate request data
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
                // If mail fails, still return success (for development/testing)
                // In production, you might want to handle this differently
                Log::error('Failed to send OTP email: ' . $mailException->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'OTP has been sent to your email address.',
                'data' => [
                    'email' => $email,
                    'otp' => $otp,
                    'expires_in' => 300, // 5 minutes in seconds
                ],
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while sending OTP.',
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            // Validate request data
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|string|size:4',
                // 'name' => 'nullable|string|max:255', // Optional name for new user registration
            ]);

            $email = $request->email;
            $otp = $request->otp;

            // Verify OTP first
            $cacheKey = 'otp_' . $email;
            $storedOtp = Cache::get($cacheKey);

            if (!$storedOtp) {
                throw ValidationException::withMessages([
                    'otp' => ['OTP has expired or not found. Please request a new OTP.'],
                ]);
            }

            if ($storedOtp !== $otp) {
                throw ValidationException::withMessages([
                    'otp' => ['Invalid OTP. Please check and try again.'],
                ]);
            }

            // OTP is valid, delete it from cache
            Cache::forget($cacheKey);

            // Check if user exists, if not create a new user
            $user = User::where('email', $email)->first();

            if (!$user) {
                // Extract name from email (part before @) or use email as name
                // $name = $request->input('name', explode('@', $email)[0]);

                // Create new user
                $user = User::create([
                    'name' => '',
                    'email' => $email,
                    'email_verified_at' => now(), // Email is verified via OTP
                ]);

                // Fire registered event
                event(new Registered($user));
            }

            // Start trial if user doesn't have subscription
            if (!$user->hasActiveSubscription() && !$user->trial_ends_at) {
                $subscription = \App\Models\Subscription::where('is_active', true)->first();
                $trialDays = $subscription?->trial_days ?? 15;
                $user->startTrial($trialDays);
            }

            // Create authentication token
            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => $user,
                'token' => $token,
                'onboarding_completed' => $user->hasCompletedOnboarding(),
            ]);

        } catch (ValidationException $e) {
            // Handle validation errors (including invalid credentials)
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            // Handle any other exceptions (database errors, token creation failures, etc.)
            return response()->json([
                'success' => false,
                'message' => 'Login failed. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred during login.',
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            // Check if user is authenticated
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Check if token exists
            $token = $user->currentAccessToken();

            if (!$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token not found. You may already be logged out.',
                ], 404);
            }

            // Delete the current access token
            $token->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully',
            ]);

        } catch (\Exception $e) {
            // Handle any exceptions (database errors, token deletion failures, etc.)
            return response()->json([
                'success' => false,
                'message' => 'Logout failed. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred during logout.',
            ], 500);
        }
    }

    public function user(Request $request)
    {
        try {
            // Get authenticated user
            $user = $request->user();

            // Check if user exists
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            return response()->json([
                'success' => true,
                'user' => $user,
                'onboarding_completed' => $user->hasCompletedOnboarding(),
            ]);

        } catch (\Exception $e) {
            // Handle any exceptions (database errors, token issues, etc.)
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve user information. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while retrieving user data.',
            ], 500);
        }
    }

    public function updateName(Request $request)
    {
        try {
            // Get authenticated user
            $user = $request->user();

            // Check if user exists
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Validate request data
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
            ]);

            // Update user's name
            $user->name = $validated['name'];
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Name updated successfully',
                'user' => $user,
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update name. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while updating name.',
            ], 500);
        }
    }

    public function googleRedirect()
    {
        return response()->json([
            'success' => true,
            'url' => Socialite::driver('google')->redirect()->getTargetUrl(),
        ]);
    }

    public function googleCallback(Request $request)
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

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Google login successful',
                'user' => $user,
                'token' => $token,
                'onboarding_completed' => $user->hasCompletedOnboarding(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to login with Google. Please try again.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

