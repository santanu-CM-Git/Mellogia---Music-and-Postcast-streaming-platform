<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_pic',
        'cover_photo',
        'subscription_id',
        'subscription_expires_at',
        'trial_ends_at',
        'google_id',
        'user_type',
        'is_artist_approved',
        'is_admin',
        'stripe_customer_id',
        'stripe_payment_method_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'subscription_expires_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'is_artist_approved' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function userSubscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    public function playlists()
    {
        return $this->hasMany(Playlist::class);
    }

    public function artistProfile()
    {
        return $this->hasOne(ArtistProfile::class);
    }

    public function songs()
    {
        return $this->hasMany(Song::class);
    }

    public function savedPlaylists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class, 'saved_playlists')
            ->withTimestamps();
    }

    public function isArtist(): bool
    {
        return $this->user_type === 'artist' && $this->is_artist_approved;
    }

    public function isPrimeArtist(): bool
    {
        return $this->isArtist() && $this->artistProfile && $this->artistProfile->artist_type === 'prime';
    }

    public function isNormalArtist(): bool
    {
        return $this->isArtist() && (!$this->artistProfile || $this->artistProfile->artist_type === 'normal');
    }

    public function isNormalUser(): bool
    {
        return $this->user_type === 'normal';
    }

    public function isAdmin(): bool
    {
        // Check using Shield roles (super_admin role) or fallback to is_admin column
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            return $this->hasRole('super_admin') || $this->is_admin === true;
        }
        return $this->is_admin === true;
    }

    public function hasActiveSubscription(): bool
    {
        // Admins don't need subscription
        if ($this->isAdmin()) {
            return true;
        }

        // Check if subscription is not required by site settings
        if (!\App\Models\SiteSetting::isSubscriptionRequired()) {
            return true;
        }

        // Check if user has an active trial
        if ($this->trial_ends_at && $this->trial_ends_at->isFuture()) {
            return true;
        }

        // No subscription = free plan by default
        if (!$this->subscription_id) {
            return true;
        }

        // Free plan (price = 0) is always considered active
        $subscription = $this->subscription;
        if ($subscription && (float) $subscription->price === 0.0) {
            return true;
        }

        // Paid subscription: must not be expired
        return $this->subscription_expires_at === null || $this->subscription_expires_at->isFuture();
    }

    public function isOnTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function startTrial(int $days): void
    {
        $this->trial_ends_at = now()->addDays($days);
        $this->save();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function followedArtists(): BelongsToMany
    {
        return $this->belongsToMany(ArtistProfile::class, 'artist_user', 'user_id', 'artist_id')
            ->withTimestamps();
    }

    public function isFollowingArtist(ArtistProfile $artist): bool
    {
        return $this->followedArtists()->where('artist_id', $artist->id)->exists();
    }

    public function preference()
    {
        return $this->hasOne(UserPreference::class);
    }

    public function hasCompletedOnboarding(): bool
    {
        return $this->preference && $this->preference->onboarding_completed;
    }

    public function getPreferredLanguages(): array
    {
        return $this->preference?->preferred_languages ?? [];
    }

    public function getPreferredCategories(): array
    {
        return $this->preference?->preferred_categories ?? [];
    }

    public function likedSongs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'song_user')
            ->withTimestamps();
    }

    public function isLikingSong(Song $song): bool
    {
        return $this->likedSongs()->where('song_id', $song->id)->exists();
    }

    public function likedAlbums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class, 'album_user')
            ->withTimestamps();
    }

    public function isLikingAlbum(Album $album): bool
    {
        return $this->likedAlbums()->where('album_id', $album->id)->exists();
    }

    public function likedPodcasts(): BelongsToMany
    {
        return $this->belongsToMany(Podcast::class, 'podcast_user')
            ->withTimestamps();
    }

    public function isLikingPodcast(Podcast $podcast): bool
    {
        return $this->likedPodcasts()->where('podcast_id', $podcast->id)->exists();
    }

    public function purchasedPodcasts(): BelongsToMany
    {
        return $this->belongsToMany(Podcast::class, 'podcast_purchases', 'user_id', 'podcast_id')
            ->withPivot('payment_id', 'amount_paid', 'currency', 'purchased_at')
            ->withTimestamps();
    }

    public function podcastPurchases(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PodcastPurchase::class);
    }

    public function hasPurchasedPodcast(Podcast $podcast): bool
    {
        return $this->purchasedPodcasts()->where('podcast_id', $podcast->id)->exists();
    }

    public function playHistory(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'song_play_history', 'user_id', 'song_id')
            ->withPivot('played_at')
            ->withTimestamps()
            ->orderByPivot('played_at', 'desc');
    }

    /**
     * Get the full URL for the profile_pic attribute
     */
    public function getProfilePicAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        $path = ltrim($value, '/');
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }
        return asset('storage/' . $path);
    }

    /**
     * Get the full URL for the cover_photo attribute
     */
    public function getCoverPhotoAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        $path = ltrim($value, '/');
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }
        return asset('storage/' . $path);
    }

    public function likedGenres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'genre_user')
            ->withTimestamps();
    }

    public function isLikingGenre(Genre $genre): bool
    {
        return $this->likedGenres()->where('genre_id', $genre->id)->exists();
    }

    public function likedLanguages(): BelongsToMany
    {
        return $this->belongsToMany(Language::class, 'language_user')
            ->withTimestamps();
    }

    public function isLikingLanguage(Language $language): bool
    {
        return $this->likedLanguages()->where('language_id', $language->id)->exists();
    }
}
