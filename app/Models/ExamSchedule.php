<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSchedule extends TenantModel
{
    protected $table = 'exam_schedules';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class, 'examination_id');
    }

    public function examBatches(): HasMany
    {
        return $this->hasMany(ExamBatch::class, 'exam_schedule_id');
    }

    public function examAssignments(): HasMany
    {
        return $this->hasMany(ExamAssignment::class, 'exam_schedule_id');
    }

    public function invigilatorAssignments(): HasMany
    {
        return $this->hasMany(InvigilatorAssignment::class, 'exam_schedule_id');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'exam_schedule_id');
    }
}
