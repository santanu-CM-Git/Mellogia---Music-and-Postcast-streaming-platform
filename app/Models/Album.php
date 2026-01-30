<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Album extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'release_date',
        'artist_id',
        'user_id',
        'is_public',
        'approval_status',
        'artist',
        'copyright_info',
        'release_time',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'is_public' => 'boolean',
            'approval_status' => 'string',
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(ArtistProfile::class, 'artist_id');
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'album_user')
            ->withTimestamps();
    }

    public function likesCount(): int
    {
        return $this->likedBy()->count();
    }

    /**
     * Get the route key for the model.
     * Use ID for admin/Filament routes, slug for frontend routes
     */
    public function getRouteKeyName()
    {
        // Check if we're in admin/Filament context
        if (request()->is('admin/*') || request()->is('filament/*')) {
            return 'id';
        }
        return 'slug';
    }

    /**
     * Generate slug from title
     */
    public function getSlugAttribute(): string
    {
        return Str::slug($this->title);
    }

    /**
     * Resolve route binding using ID first, then slug
     */
    public function resolveRouteBinding($value, $field = null)
    {
        // If field is explicitly set, use it
        if ($field) {
            return $this->where($field, $value)->first();
        }

        // Try to find by ID first (for admin/Filament and numeric values)
        if (is_numeric($value)) {
            $album = $this->where('id', $value)->first();
            if ($album) {
                return $album;
            }
        }

        // Try to find by ID even if value is not numeric (in case it's a string ID)
        $album = $this->where('id', $value)->first();
        if ($album) {
            return $album;
        }

        // Find by slug generated from title (for frontend routes)
        $slugValue = str_replace('-', ' ', $value);
        $album = $this->where('title', 'like', $slugValue)
            ->orWhereRaw('LOWER(REPLACE(REPLACE(REPLACE(title, " ", "-"), "_", "-"), ".", "-")) = ?', [strtolower($value)])
            ->first();

        return $album;
    }

    /**
     * Get the full URL for the cover_image attribute
     * Returns the full URL if cover_image exists, otherwise returns null
     */
    public function getCoverImageAttribute($value): ?string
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
}
