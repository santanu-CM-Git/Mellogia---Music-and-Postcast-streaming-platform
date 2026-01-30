<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Podcast extends Model
{
    protected $fillable = [
        'title',
        'artist_id',
        'video_file',
        'description',
        'category_id',
        'price',
        'image',
        'is_public',
        'label',
        'release_date',
        'release_time',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_public' => 'boolean',
            'release_date' => 'date',
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(ArtistProfile::class, 'artist_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'podcast_user')
            ->withTimestamps();
    }

    public function likesCount(): int
    {
        return $this->likedBy()->count();
    }

    public function purchasedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'podcast_purchases', 'podcast_id', 'user_id')
            ->withPivot('payment_id', 'amount_paid', 'currency', 'purchased_at')
            ->withTimestamps();
    }

    public function purchases(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PodcastPurchase::class);
    }

    public function isPurchasedBy(User $user): bool
    {
        return $this->purchasedBy()->where('user_id', $user->id)->exists();
    }

    /**
     * Get the full URL for the image attribute
     */
    public function getImageAttribute($value): ?string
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
     * Get the full URL for the video_file attribute
     */
    public function getVideoFileAttribute($value): ?string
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
}
