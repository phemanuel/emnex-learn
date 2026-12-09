<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeatureDependency extends Model
{
    protected $table = 'feature_dependencies';
    protected $guarded = ['*'];

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'feature_id');
    }

    public function requiredFeature(): BelongsTo
    {
        return $this->belongsTo(Feature::class, 'required_feature_id');
    }
}
