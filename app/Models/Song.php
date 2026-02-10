<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Song extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'file_path',
        'cover_image',
        'duration',
        'plays_count',
        'artist_id',
        'album_id',
        'user_id',
        'is_public',
        'approval_status',
        'lyrics',
        'details',
        'language_id',
        'category',
        'tags',
        'genre_id',
        'is_explicit',
        'has_collaborator',
        'contributors',
        'song_writers',
        'musicians',
        'copyright_info',
        'release_date',
        'release_time',
    ];

    protected function casts(): array
    {
        return [
            // 'duration' => 'integer',
            'plays_count' => 'integer',
            'is_public' => 'boolean',
            'approval_status' => 'string',
            'tags' => 'array',
            'is_explicit' => 'boolean',
            'has_collaborator' => 'boolean',
            'release_date' => 'date',
            // Note: contributors, song_writers, and musicians are handled by accessors
            // to properly decode JSON strings and handle various formats
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(ArtistProfile::class, 'artist_id');
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)
            ->withPivot('order')
            ->withTimestamps()
            ->orderBy('playlist_song.order');
    }

    public function incrementPlays(): void
    {
        $this->increment('plays_count');
    }

    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'song_user')
            ->withTimestamps();
    }

    public function likesCount(): int
    {
        return $this->likedBy()->count();
    }

    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(Language::class, 'language_song')
            ->withTimestamps();
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    /**
     * Get the full URL for the file_path attribute
     * Returns the full URL if file_path exists, otherwise returns null
     */
    public function getFilePathAttribute($value): ?string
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

    /**
     * Get contributors as an array
     * Handles JSON strings, comma-separated strings, or plain strings
     */
    public function getContributorsAttribute($value)
    {
        return $this->parseArrayField($value);
    }

    /**
     * Get song_writers as an array
     * Handles JSON strings, comma-separated strings, or plain strings
     */
    public function getSongWritersAttribute($value)
    {
        return $this->parseArrayField($value);
    }

    /**
     * Get musicians as an array
     * Handles JSON strings, comma-separated strings, or plain strings
     */
    public function getMusiciansAttribute($value)
    {
        return $this->parseArrayField($value);
    }

    /**
     * Helper method to parse array fields from various formats
     */
    private function parseArrayField($value)
    {
        if (empty($value)) {
            return [];
        }

        // If already an array (from JSON cast), return as is
        if (is_array($value)) {
            return array_filter($value, fn($item) => !empty(trim($item))); // Remove empty values
        }

        // If it's a string, try to decode as JSON first
        if (is_string($value)) {
            $originalValue = $value;

            // Try to decode directly first
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_filter($decoded, fn($item) => !empty(trim($item)));
            }

            // If that failed, try removing outer quotes and unescaping
            $value = trim($value, '"');
            $value = str_replace(['\"', '\\'], ['"', ''], $value);

            // Try decoding again
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_filter($decoded, fn($item) => !empty(trim($item)));
            }

            // If it looks like a JSON array string, try one more time with proper handling
            if (preg_match('/^\[.*\]$/', $value)) {
                // Clean up any remaining escape sequences
                $value = preg_replace('/\\\\+/', '', $value);
                $decoded = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return array_filter($decoded, fn($item) => !empty(trim($item)));
                }
            }

            // If JSON decoding failed, try comma-separated string
            // But only if it doesn't look like malformed JSON
            if (!preg_match('/^\[.*\]$/', $originalValue) && str_contains($originalValue, ',')) {
                $items = array_map('trim', explode(',', $originalValue));
                $items = array_filter($items, fn($item) => !empty($item) && !preg_match('/^["\[\]\\\]+$/', $item));
                if (!empty($items)) {
                    return array_values($items);
                }
            }

            // Return as single-item array if not empty and doesn't look like malformed data
            $cleanValue = trim($originalValue);
            if (!empty($cleanValue) && !preg_match('/^["\[\]\\\]+$/', $cleanValue)) {
                return [$cleanValue];
            }
        }

        return [];
    }

    /**
     * Get the route key for the model.
     * Use 'id' for admin and artist-dashboard routes, slug for public frontend
     */
    public function getRouteKeyName()
    {
        // Use ID for admin, Filament, and artist-dashboard routes
        if (request()->is('admin/*') || request()->is('filament/*') || request()->is('artist-dashboard/*')) {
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
            $song = $this->where('id', $value)->first();
            if ($song) {
                return $song;
            }
        }

        // Try to find by ID even if value is not numeric (in case it's a string ID)
        $song = $this->where('id', $value)->first();
        if ($song) {
            return $song;
        }

        // Find by slug generated from title (for frontend routes)
        $slugValue = str_replace('-', ' ', $value);
        $song = $this->where('title', 'like', $slugValue)
            ->orWhereRaw('LOWER(REPLACE(REPLACE(REPLACE(title, " ", "-"), "_", "-"), ".", "-")) = ?', [strtolower($value)])
            ->first();

        return $song;
    }

}
