<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Playlist extends Model
{
    protected $fillable = [
        'name',
        'description',
        'cover_image',
        'is_public',
        'user_id',
        'share_token',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class)
            ->withPivot('order')
            ->withTimestamps()
            ->orderBy('playlist_song.order');
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_playlists')
            ->withTimestamps();
    }

    public function generateShareToken(): void
    {
        if (!$this->share_token) {
            $this->share_token = Str::random(32);
            $this->save();
        }
    }

    /**
     * Get the full URL for the cover_image attribute
     * Converts storage path to full URL
     */
    public function getCoverImageAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // If it's already a full URL, return as is
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        $path = ltrim($value, '/');
        // Return URL in format: https://{{url}}/storage/...
        return asset('storage/' . $path);
    }
}
