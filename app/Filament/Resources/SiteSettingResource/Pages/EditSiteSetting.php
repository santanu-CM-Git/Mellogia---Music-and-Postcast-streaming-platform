<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    public function mount(int | string $record): void
    {
        // Use the first site setting record or create a dummy one
        $settingsRecord = SiteSetting::first();
        if (!$settingsRecord) {
            $settingsRecord = SiteSetting::create(['key' => 'settings', 'value' => '']);
        }
        parent::mount($settingsRecord->id);
        
        // Fill form with current settings
        $this->form->fill([
            'app_name' => SiteSetting::get('app_name', 'Mellogia'),
            'app_logo' => SiteSetting::get('app_logo'),
            'subscription_required' => (bool) SiteSetting::get('subscription_required', true),
            'contact_email' => SiteSetting::get('contact_email'),
            'contact_phone' => SiteSetting::get('contact_phone'),
            'contact_address' => SiteSetting::get('contact_address'),
            'footer_text' => SiteSetting::get('footer_text'),
            'facebook_url' => SiteSetting::get('facebook_url'),
            'twitter_url' => SiteSetting::get('twitter_url'),
            'instagram_url' => SiteSetting::get('instagram_url'),
            'youtube_url' => SiteSetting::get('youtube_url'),
            'stripe_key' => SiteSetting::get('stripe_key', env('STRIPE_KEY')),
            'stripe_secret' => SiteSetting::get('stripe_secret', env('STRIPE_SECRET')),
            'stripe_webhook_secret' => SiteSetting::get('stripe_webhook_secret', env('STRIPE_WEBHOOK_SECRET')),
            'google_client_id' => SiteSetting::get('google_client_id', env('GOOGLE_CLIENT_ID')),
            'google_client_secret' => SiteSetting::get('google_client_secret', env('GOOGLE_CLIENT_SECRET')),
            'google_redirect_uri' => SiteSetting::get('google_redirect_uri', env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback')),
        ]);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Don't save to the record, save to SiteSetting model
        SiteSetting::set('subscription_required', ($data['subscription_required'] ?? false) ? '1' : '0');
        SiteSetting::set('app_name', $data['app_name'] ?? 'Mellogia');
        SiteSetting::set('app_logo', $data['app_logo'] ?? null);
        SiteSetting::set('contact_email', $data['contact_email'] ?? null);
        SiteSetting::set('contact_phone', $data['contact_phone'] ?? null);
        SiteSetting::set('contact_address', $data['contact_address'] ?? null);
        SiteSetting::set('footer_text', $data['footer_text'] ?? null);
        SiteSetting::set('facebook_url', $data['facebook_url'] ?? null);
        SiteSetting::set('twitter_url', $data['twitter_url'] ?? null);
        SiteSetting::set('instagram_url', $data['instagram_url'] ?? null);
        SiteSetting::set('youtube_url', $data['youtube_url'] ?? null);
        SiteSetting::set('stripe_key', $data['stripe_key'] ?? null);
        SiteSetting::set('stripe_secret', $data['stripe_secret'] ?? null);
        SiteSetting::set('stripe_webhook_secret', $data['stripe_webhook_secret'] ?? null);
        SiteSetting::set('google_client_id', $data['google_client_id'] ?? null);
        SiteSetting::set('google_client_secret', $data['google_client_secret'] ?? null);
        SiteSetting::set('google_redirect_uri', $data['google_redirect_uri'] ?? null);

        // Return empty array to prevent saving to record
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Settings saved successfully')
            ->body('All settings have been updated.');
    }
}

