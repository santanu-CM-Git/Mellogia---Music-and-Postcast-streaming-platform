<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Genre extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($genre) {
            if (empty($genre->slug)) {
                $genre->slug = Str::slug($genre->name);
            }
        });

        static::updating(function ($genre) {
            if ($genre->isDirty('name') && empty($genre->slug)) {
                $genre->slug = Str::slug($genre->name);
            }
        });
    }

    /**
     * Get active genres ordered by sort_order
     */
    public static function getActive()
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get genre options for select dropdowns
     */
    public static function getOptions()
    {
        return static::getActive()->pluck('name', 'id')->toArray();
    }

    /**
     * Get users who liked this genre
     */
    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'genre_user')
            ->withTimestamps();
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'genre_id');
    }

    /**
     * Get the full URL for the image attribute
     * Returns the full URL if image exists, otherwise returns null
     * Note: Filament forms use getRawOriginal() automatically, so this accessor is mainly for API responses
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
}

