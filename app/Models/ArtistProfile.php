<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class ArtistProfile extends Model
{
    protected $fillable = [
        'user_id',
        'artist_name',
        'bio',
        'image',
        'cover_photo',
        'status',
        'rejection_reason',
        'artist_type',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'artist_id');
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'artist_id');
    }

    public function podcasts(): HasMany
    {
        return $this->hasMany(Podcast::class, 'artist_id');
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'artist_user', 'artist_id', 'user_id')
            ->withTimestamps();
    }

    public function followersCount(): int
    {
        return $this->followers()->count();
    }

    // Alias for artist_name to maintain compatibility
    public function getNameAttribute(): string
    {
        return $this->artist_name;
    }

    /**
     * Get the full URL for the image attribute
     * Returns the full URL if image exists, otherwise returns null
     */
    public function getImageAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // If it's already a full URL (starts with http:// or https://), return as is
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        // Generate full URL for storage path
        // For public disk, files are accessible via /storage/ path
        $path = ltrim($value, '/');

        // Check if file exists in storage
        if (Storage::disk('public')->exists($path)) {
            // Use asset() helper to generate full URL
            return asset('storage/' . $path);
        }

        // Fallback: generate URL even if file doesn't exist (for consistency)
        // This ensures API always returns a URL structure
        return asset('storage/' . $path);
    }

    /**
     * Get the full URL for the cover_photo attribute
     * Returns the full URL if cover_photo exists, otherwise returns null
     */
    public function getCoverPhotoAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // If it's already a full URL (starts with http:// or https://), return as is
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        // Generate full URL for storage path
        // For public disk, files are accessible via /storage/ path
        $path = ltrim($value, '/');

        // Check if file exists in storage
        if (Storage::disk('public')->exists($path)) {
            // Use asset() helper to generate full URL
            return asset('storage/' . $path);
        }

        // Fallback: generate URL even if file doesn't exist (for consistency)
        // This ensures API always returns a URL structure
        return asset('storage/' . $path);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
