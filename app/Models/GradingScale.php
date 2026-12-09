<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradingScale extends TenantModel
{
    protected $table = 'grading_scales';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'bands' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class, 'grading_scale_id');
    }
}
