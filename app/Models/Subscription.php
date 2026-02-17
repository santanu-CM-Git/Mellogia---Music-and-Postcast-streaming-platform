<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'trial_days',
        'features',
        'songs_limit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'trial_days' => 'integer',
            'features' => 'array',
            // songs_limit intentionally NOT cast to integer — null means unlimited
            'is_active' => 'boolean',
        ];
    }

    /**
     * Whether this plan allows unlimited song listens.
     */
    public function isUnlimitedListens(): bool
    {
        return $this->songs_limit === null;
    }

    /**
     * Display label for listen limit (e.g. "25 songs", "100 songs", "Unlimited").
     */
    public function getListenLimitLabelAttribute(): string
    {
        if ($this->songs_limit === null) {
            return 'Unlimited';
        }
        $n = (int) $this->songs_limit;
        return $n . ' song' . ($n === 1 ? '' : 's');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the free plan (price = 0, is_active). Used as default for new users.
     */
    public static function getFreePlan(): ?self
    {
        return static::where('is_active', true)
            ->where(function ($q) {
                $q->where('price', 0)->orWhere('name', 'Free');
            })
            ->orderByRaw('price ASC')
            ->first();
    }
}
