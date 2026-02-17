<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSubscription extends Model
{
    protected $table = 'user_subscriptions';

    protected $fillable = [
        'user_id',
        'subscription_id',
        'payment_id',
        'plan_name',
        'price',
        'currency',
        'duration_days',
        'songs_limit',
        'purchase_date',
        'expires_at',
        'listened_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_days' => 'integer',
            // songs_limit intentionally NOT cast to integer — null means unlimited
            'listened_count' => 'integer',
            'purchase_date' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function isActive(): bool
    {
        return $this->expires_at->isFuture();
    }

    public function isUnlimitedListens(): bool
    {
        return $this->songs_limit === null;
    }

    /**
     * Scope: current active period (now between purchase_date and expires_at).
     */
    public function scopeActive($query)
    {
        return $query->where('purchase_date', '<=', now())
            ->where('expires_at', '>', now());
    }
}
