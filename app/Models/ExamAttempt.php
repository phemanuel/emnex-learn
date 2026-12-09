<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends TenantModel
{
    protected $table = 'exam_attempts';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'submitted_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'settings_snapshot' => 'array',
            'total_marks' => 'decimal:4',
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

    public function membership(): BelongsTo
    {
        return $this->belongsTo(TenantMembership::class, 'membership_id');
    }

    public function examSchedule(): BelongsTo
    {
        return $this->belongsTo(ExamSchedule::class, 'exam_schedule_id');
    }

    public function examAssignment(): BelongsTo
    {
        return $this->belongsTo(ExamAssignment::class, 'exam_assignment_id');
    }

    public function attemptQuestions(): HasMany
    {
        return $this->hasMany(AttemptQuestion::class, 'exam_attempt_id');
    }

    public function attemptEvents(): HasMany
    {
        return $this->hasMany(AttemptEvent::class, 'exam_attempt_id');
    }

    public function examResults(): HasMany
    {
        return $this->hasMany(ExamResult::class, 'exam_attempt_id');
    }

    public function examIncidents(): HasMany
    {
        return $this->hasMany(ExamIncident::class, 'exam_attempt_id');
    }
}
