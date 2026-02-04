<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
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

            // Create user – initially on free plan
            $freePlan = Subscription::getFreePlan();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'subscription_id' => $freePlan?->id,
            ]);

            // Fire registered event
            event(new Registered($user));

            // Store free-plan record in user_subscriptions for new user
            $this->ensureFreeUserSubscription($user);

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
                // Create new user – initially on free plan (login via email OTP)
                $freePlan = Subscription::getFreePlan();
                $user = User::create([
                    'name' => '',
                    'email' => $email,
                    'email_verified_at' => now(), // Email is verified via OTP
                    'subscription_id' => $freePlan?->id,
                ]);

                // Fire registered event
                event(new Registered($user));
            }

            // Ensure free user has a record in user_subscriptions (new or existing free user)
            $this->ensureFreeUserSubscription($user);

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

            // Ensure profile_pic and cover_photo are included in response
            // Explicitly access attributes to trigger accessors
            $user->makeVisible(['profile_pic', 'cover_photo']);
            $userData = $user->toArray();
            $userData['profile_pic'] = $user->profile_pic;
            $userData['cover_photo'] = $user->cover_photo;

            return response()->json([
                'success' => true,
                'user' => $userData,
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

    public function updateProfile(Request $request)
    {
        try {
            // Get authenticated user
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Check if we have any data to update
            $hasName = $request->has('name') && !empty($request->input('name'));
            $hasProfilePic = $request->hasFile('profile_pic');
            $hasCoverPhoto = $request->hasFile('cover_photo');

            // At least one field must be provided
            if (!$hasName && !$hasProfilePic && !$hasCoverPhoto) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data provided to update.',
                ], 422);
            }

            // Build validation rules dynamically
            $rules = [];
            if ($hasName) {
                $rules['name'] = 'required|string|max:255';
            }
            if ($hasProfilePic) {
                $rules['profile_pic'] = 'nullable|image';
            }
            if ($hasCoverPhoto) {
                $rules['cover_photo'] = 'nullable|image';
            }

            // Validate
            $validated = $request->validate($rules);

            // Prepare update data
            $updateData = [];
            if (isset($validated['name'])) {
                $updateData['name'] = $validated['name'];
            }

            // Handle profile_pic upload
            if ($request->hasFile('profile_pic')) {
                try {
                    // Delete old profile pic if exists
                    $oldProfilePic = $user->getRawOriginal('profile_pic');
                    if ($oldProfilePic) {
                        Storage::disk('public')->delete($oldProfilePic);
                    }
                    $updateData['profile_pic'] = $request->file('profile_pic')->store('user-profiles', 'public');
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload profile picture.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Handle cover_photo upload
            if ($request->hasFile('cover_photo')) {
                try {
                    // Delete old cover photo if exists
                    $oldCoverPhoto = $user->getRawOriginal('cover_photo');
                    if ($oldCoverPhoto) {
                        Storage::disk('public')->delete($oldCoverPhoto);
                    }
                    $updateData['cover_photo'] = $request->file('cover_photo')->store('user-profiles/cover-photos', 'public');
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload cover photo.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Update user profile
            if (!empty($updateData)) {
                $user->update($updateData);
                $user->refresh();
            }

            // Ensure profile_pic and cover_photo are included in response
            // Explicitly access attributes to trigger accessors
            $user->makeVisible(['profile_pic', 'cover_photo']);
            $userData = $user->toArray();
            $userData['profile_pic'] = $user->profile_pic;
            $userData['cover_photo'] = $user->cover_photo;

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => $userData,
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
                'message' => 'Failed to update profile. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while updating profile.',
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
                // Create new user – initially on free plan
                $freePlan = \App\Models\Subscription::getFreePlan();
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'email_verified_at' => now(),
                    'subscription_id' => $freePlan?->id,
                ]);
            } else {
                // Update google_id if not set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->id;
                    $user->save();
                }

                // If user has no plan, assign free plan
                if (!$user->subscription_id) {
                    $freePlan = \App\Models\Subscription::getFreePlan();
                    if ($freePlan) {
                        $user->update(['subscription_id' => $freePlan->id]);
                    }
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

    /**
     * Ensure user has a free-plan record in user_subscriptions (for new or existing free users).
     * Called on email login and register so free users get a row with plan details, validity, listen count.
     */
    private function ensureFreeUserSubscription(User $user): void
    {
        $freePlan = Subscription::getFreePlan();
        if (!$freePlan) {
            return;
        }

        // Ensure user is assigned free plan if they have no subscription
        if (!$user->subscription_id) {
            $user->update(['subscription_id' => $freePlan->id]);
        }

        // If user already has an active user_subscription, do nothing
        if (UserSubscription::where('user_id', $user->id)->active()->exists()) {
            return;
        }

        $durationDays = (int) $freePlan->duration ?: 365;
        $expiresAt = now()->addDays($durationDays);

        UserSubscription::create([
            'user_id' => $user->id,
            'subscription_id' => $freePlan->id,
            'payment_id' => null,
            'plan_name' => $freePlan->name,
            'price' => $freePlan->price ?? 0,
            'currency' => 'usd',
            'duration_days' => $durationDays,
            'songs_limit' => $freePlan->songs_limit,
            'purchase_date' => now(),
            'expires_at' => $expiresAt,
        ]);
    }
}

