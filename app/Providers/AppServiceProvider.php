<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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
    }
}
