<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'name',
        'code',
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

    /**
     * Get active languages ordered by sort_order
     */
    public static function getActive()
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get language options for select dropdowns
     */
    public static function getOptions()
    {
        return static::getActive()->pluck('name', 'id')->toArray();
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'language_song')
            ->withTimestamps();
    }
}
