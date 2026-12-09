<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionItem extends TenantModel
{
    protected $table = 'subscription_items';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'recurring_minor' => 'integer',
            'setup_minor' => 'integer',
            'quantity' => 'integer',
            'limits' => 'array',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'feature_id');
    }

    public function featurePrice(): BelongsTo
    {
        return $this->belongsTo(FeaturePrice::class, 'feature_price_id');
    }

    public function tenantFeatures(): HasMany
    {
        return $this->hasMany(TenantFeature::class, 'subscription_item_id');
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'subscription_item_id');
    }
}
