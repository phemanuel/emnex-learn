<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends Model
{
    protected $table = 'features';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_required' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function featurePrices(): HasMany
    {
        return $this->hasMany(FeaturePrice::class, 'feature_id');
    }

    public function featureDependenciesByFeature(): HasMany
    {
        return $this->hasMany(FeatureDependency::class, 'feature_id');
    }

    public function featureDependenciesByRequiredfeature(): HasMany
    {
        return $this->hasMany(FeatureDependency::class, 'required_feature_id');
    }

    public function subscriptionItems(): HasMany
    {
        return $this->hasMany(SubscriptionItem::class, 'feature_id');
    }

    public function tenantFeatures(): HasMany
    {
        return $this->hasMany(TenantFeature::class, 'feature_id');
    }

    public function navigationItems(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'feature_id');
    }

    public function usageRecords(): HasMany
    {
        return $this->hasMany(UsageRecord::class, 'feature_id');
    }
}
