<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key
     */
    public static function get(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key
     */
    public static function set(string $key, $value): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Check if subscription is required
     */
    public static function isSubscriptionRequired(): bool
    {
        return (bool) self::get('subscription_required', true);
    }

    /**
     * Get app name
     */
    public static function getAppName(): string
    {
        return self::get('app_name', 'Mellogia');
    }

    /**
     * Get app logo
     */
    public static function getAppLogo(): ?string
    {
        return self::get('app_logo');
    }

    /**
     * Get contact email
     */
    public static function getContactEmail(): ?string
    {
        return self::get('contact_email');
    }

    /**
     * Get contact phone
     */
    public static function getContactPhone(): ?string
    {
        return self::get('contact_phone');
    }

    /**
     * Get contact address
     */
    public static function getContactAddress(): ?string
    {
        return self::get('contact_address');
    }

    /**
     * Get footer text
     */
    public static function getFooterText(): ?string
    {
        return self::get('footer_text');
    }

    /**
     * Get social media URLs
     */
    public static function getSocialMediaUrls(): array
    {
        return [
            'facebook' => self::get('facebook_url'),
            'twitter' => self::get('twitter_url'),
            'instagram' => self::get('instagram_url'),
            'youtube' => self::get('youtube_url'),
        ];
    }

    /**
     * Get Stripe publishable key
     */
    public static function getStripeKey(): ?string
    {
        return self::get('stripe_key', env('STRIPE_KEY'));
    }

    /**
     * Get Stripe secret key
     */
    public static function getStripeSecret(): ?string
    {
        return self::get('stripe_secret', env('STRIPE_SECRET'));
    }

    /**
     * Get Stripe webhook secret
     */
    public static function getStripeWebhookSecret(): ?string
    {
        return self::get('stripe_webhook_secret', env('STRIPE_WEBHOOK_SECRET'));
    }

    /**
     * Get Google OAuth Client ID
     */
    public static function getGoogleClientId(): ?string
    {
        return self::get('google_client_id', env('GOOGLE_CLIENT_ID'));
    }

    /**
     * Get Google OAuth Client Secret
     */
    public static function getGoogleClientSecret(): ?string
    {
        return self::get('google_client_secret', env('GOOGLE_CLIENT_SECRET'));
    }

    /**
     * Get Google OAuth Redirect URI
     */
    public static function getGoogleRedirectUri(): ?string
    {
        return self::get('google_redirect_uri', env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'));
    }
}
