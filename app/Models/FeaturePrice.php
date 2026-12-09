<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeaturePrice extends Model
{
    protected $table = 'feature_prices';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'recurring_minor' => 'integer',
            'setup_minor' => 'integer',
            'effective_at' => 'datetime',
            'retired_at' => 'datetime',
        ];
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'feature_id');
    }

    public function subscriptionItems(): HasMany
    {
        return $this->hasMany(SubscriptionItem::class, 'feature_price_id');
    }
}
