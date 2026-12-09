<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamResult extends TenantModel
{
    protected $table = 'exam_results';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:4',
            'max_score' => 'decimal:4',
            'percentage' => 'decimal:4',
            'passed' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function examAttempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function examResultAdjustments(): HasMany
    {
        return $this->hasMany(ExamResultAdjustment::class, 'exam_result_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'exam_result_id');
    }
}
