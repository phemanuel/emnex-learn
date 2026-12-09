<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamResultAdjustment extends TenantModel
{
    protected $table = 'exam_result_adjustments';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'previous_score' => 'decimal:4',
            'new_score' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function examResult(): BelongsTo
    {
        return $this->belongsTo(ExamResult::class, 'exam_result_id');
    }

    public function adjustedBy(): BelongsTo
    {
        return $this->belongsTo(TenantMembership::class, 'adjusted_by_id');
    }
}
