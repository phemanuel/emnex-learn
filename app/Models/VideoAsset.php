<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoAsset extends TenantModel
{
    protected $table = 'video_assets';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'video_asset_id');
    }

    public function sessionRecordings(): HasMany
    {
        return $this->hasMany(SessionRecording::class, 'video_asset_id');
    }
}
