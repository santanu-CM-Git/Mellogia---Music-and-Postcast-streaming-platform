<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // After admin login, redirect to admin dashboard
        $this->app->singleton(
            \Filament\Auth\Http\Responses\Contracts\LoginResponse::class,
            \App\Http\Responses\Auth\LoginResponse::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dynamically set APP_URL based on current request (for ngrok support)
        if (app()->runningInConsole() === false && request()->hasHeader('Host')) {
            $scheme = request()->getScheme();
            $host = request()->getHost();
            $port = request()->getPort();

            $url = $scheme . '://' . $host;
            if ($port && !in_array($port, [80, 443])) {
                $url .= ':' . $port;
            }

            config(['app.url' => $url]);
        }

        // Dynamically set Google OAuth config from site settings
        try {
            $googleClientId = \App\Models\SiteSetting::getGoogleClientId();
            $googleClientSecret = \App\Models\SiteSetting::getGoogleClientSecret();
            $googleRedirectUri = \App\Models\SiteSetting::getGoogleRedirectUri();

            if ($googleClientId || $googleClientSecret || $googleRedirectUri) {
                config([
                    'services.google.client_id' => $googleClientId ?? config('services.google.client_id'),
                    'services.google.client_secret' => $googleClientSecret ?? config('services.google.client_secret'),
                    'services.google.redirect' => $googleRedirectUri ?? config('services.google.redirect'),
                ]);
            }
        } catch (\Exception $e) {
            // If database is not available or SiteSetting table doesn't exist, use env values
            // This prevents errors during migrations or when database is not ready
        }

        // Share current user's plan data with sidebar for dynamic Free Plan section
        View::composer('frontend.partials.sidebar', function ($view) {
            $planName = 'Free Plan';
            $planPrice = 0;
            $listenedCount = 0;
            $songsLimit = 5;
            $usageLabel = '0/05';

            $user = Auth::user();
            if ($user) {
                $currentPlan = $user->subscription;
                $currentUserSub = $user->userSubscriptions()->active()->first();
                if ($currentPlan) {
                    $planName = $currentPlan->name;
                    $planPrice = (float) $currentPlan->price;
                }
                if ($currentUserSub) {
                    $listenedCount = (int) ($currentUserSub->listened_count ?? 0);
                    $limit = $currentUserSub->songs_limit;
                    if ($limit !== null && $limit > 0) {
                        $songsLimit = (int) $limit;
                    } else {
                        $songsLimit = 0; // unlimited
                    }
                } elseif ($currentPlan) {
                    $limit = $currentPlan->songs_limit;
                    $songsLimit = ($limit !== null && $limit > 0) ? (int) $limit : 0;
                }
                $usageLabel = $songsLimit > 0
                    ? $listenedCount . '/' . str_pad((string) $songsLimit, 2, '0', STR_PAD_LEFT)
                    : $listenedCount . '/∞';
            } else {
                $usageLabel = '0/05';
            }

            $view->with(compact('planName', 'planPrice', 'listenedCount', 'songsLimit', 'usageLabel'));
        });
    }
}
