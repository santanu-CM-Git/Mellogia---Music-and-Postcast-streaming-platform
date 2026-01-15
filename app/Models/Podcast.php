<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Podcast extends Model
{
    protected $fillable = [
        'title',
        'artist_id',
        'video_file',
        'description',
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
