<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-cog-6-tooth';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Site Settings';
    }

    public static function getNavigationLabel(): string
    {
        return 'Settings';
    }

    public static function getNavigationUrl(): string
    {
        // Directly link to the edit page
        $settingsRecord = SiteSetting::first();
        if (!$settingsRecord) {
            $settingsRecord = SiteSetting::create(['key' => 'settings', 'value' => '']);
        }
        return static::getUrl('edit', ['record' => $settingsRecord->id]);
    }

    public static function getNavigationSort(): ?int
    {
        return 999; // Put it at the end of the menu
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaSection::make('General Settings')
                    ->description('Basic application information')
                    ->schema([
                        Forms\Components\TextInput::make('app_name')
                            ->label('App Name')
                            ->maxLength(255)
                            ->helperText('The name of your application'),
                        Forms\Components\FileUpload::make('app_logo')
                            ->label('App Logo')
                            ->image()
                            ->directory('settings')
                            ->disk('public')
                            ->visibility('public')
                            ->imageEditor()
                            ->helperText('Upload your application logo'),
                    ])
                    ->columns(2),

                SchemaSection::make('Subscription Settings')
                    ->description('Control whether users need subscriptions to access content')
                    ->schema([
                        Forms\Components\Toggle::make('subscription_required')
                            ->label('Require Subscription')
                            ->helperText('If enabled, users must have an active subscription to play songs. If disabled, all content is free for everyone.'),
                    ]),

                SchemaSection::make('Contact Information')
                    ->description('Contact details for your application')
                    ->schema([
                        Forms\Components\TextInput::make('contact_email')
                            ->label('Contact Email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('Contact Phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('contact_address')
                            ->label('Contact Address')
                            ->rows(3)
                            ->maxLength(500),
                    ])
                    ->columns(2),

                SchemaSection::make('Social Media Links')
                    ->description('Social media profile URLs')
                    ->schema([
                        Forms\Components\TextInput::make('facebook_url')
                            ->label('Facebook URL')
                            ->url()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('twitter_url')
                            ->label('Twitter/X URL')
                            ->url()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('instagram_url')
                            ->label('Instagram URL')
                            ->url()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('youtube_url')
                            ->label('YouTube URL')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                SchemaSection::make('Footer Settings')
                    ->description('Footer text and additional information')
                    ->schema([
                        Forms\Components\Textarea::make('footer_text')
                            ->label('Footer Text')
                            ->rows(3)
                            ->helperText('Text to display in the footer')
                            ->maxLength(1000),
                    ]),

                SchemaSection::make('Stripe Payment Settings')
                    ->description('Stripe API keys for payment processing')
                    ->schema([
                        Forms\Components\TextInput::make('stripe_key')
                            ->label('Stripe Publishable Key')
                            ->placeholder('pk_test_your_publishable_key')
                            ->helperText('Your Stripe publishable key (starts with pk_)')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('stripe_secret')
                            ->label('Stripe Secret Key')
                            ->placeholder('sk_test_your_secret_key')
                            ->password()
                            ->helperText('Your Stripe secret key (starts with sk_)')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('stripe_webhook_secret')
                            ->label('Stripe Webhook Secret')
                            ->placeholder('whsec_your_webhook_secret')
                            ->password()
                            ->helperText('Your Stripe webhook signing secret (starts with whsec_)')
                            ->maxLength(255),
                    ])
                    ->columns(1),

                SchemaSection::make('Google OAuth Settings')
                    ->description('Google OAuth credentials for social login')
                    ->schema([
                        Forms\Components\TextInput::make('google_client_id')
                            ->label('Google Client ID')
                            ->placeholder('your-google-client-id.apps.googleusercontent.com')
                            ->helperText('Your Google OAuth Client ID from Google Cloud Console')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('google_client_secret')
                            ->label('Google Client Secret')
                            ->placeholder('GOCSPX-your-google-client-secret')
                            ->password()
                            ->helperText('Your Google OAuth Client Secret from Google Cloud Console')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('google_redirect_uri')
                            ->label('Google Redirect URI')
                            ->placeholder(env('APP_URL') . '/auth/google/callback')
                            ->helperText('The redirect URI configured in Google Cloud Console')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->label('Setting Key')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => ucwords(str_replace('_', ' ', $state))),
                Tables\Columns\ToggleColumn::make('value')
                    ->label('Value')
                    ->visible(fn ($record) => $record && $record->key === 'subscription_required')
                    ->getStateUsing(fn ($record) => $record ? (bool) $record->value : false)
                    ->afterStateUpdated(function ($state, $record) {
                        if ($record) {
                            $record->update(['value' => $state ? '1' : '0']);
                            \App\Models\SiteSetting::set('subscription_required', $state ? '1' : '0');
                        }
                    }),
                Tables\Columns\TextColumn::make('value')
                    ->label('Value')
                    ->visible(fn ($record) => $record && $record->key !== 'subscription_required')
                    ->limit(50),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
