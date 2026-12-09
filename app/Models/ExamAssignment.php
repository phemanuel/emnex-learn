<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAssignment extends TenantModel
{
    protected $table = 'exam_assignments';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'extra_seconds' => 'integer',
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

    public function candidateProfile(): BelongsTo
    {
        return $this->belongsTo(CandidateProfile::class, 'candidate_profile_id');
    }

    public function candidateGroup(): BelongsTo
    {
        return $this->belongsTo(CandidateGroup::class, 'candidate_group_id');
    }

    public function examSchedule(): BelongsTo
    {
        return $this->belongsTo(ExamSchedule::class, 'exam_schedule_id');
    }

    public function examBatch(): BelongsTo
    {
        return $this->belongsTo(ExamBatch::class, 'exam_batch_id');
    }

    public function examAccessCodes(): HasMany
    {
        return $this->hasMany(ExamAccessCode::class, 'exam_assignment_id');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'exam_assignment_id');
    }
}
