<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examination extends TenantModel
{
    protected $table = 'examinations';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'max_attempts' => 'integer',
            'pass_mark' => 'decimal:4',
            'settings' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function gradingScale(): BelongsTo
    {
        return $this->belongsTo(GradingScale::class, 'grading_scale_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(TenantMembership::class, 'created_by_id');
    }

    public function examSections(): HasMany
    {
        return $this->hasMany(ExamSection::class, 'examination_id');
    }

    public function examSchedules(): HasMany
    {
        return $this->hasMany(ExamSchedule::class, 'examination_id');
    }

    public function examAssignments(): HasMany
    {
        return $this->hasMany(ExamAssignment::class, 'examination_id');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'examination_id');
    }

    public function courseAssessments(): HasMany
    {
        return $this->hasMany(CourseAssessment::class, 'examination_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'examination_id');
    }

    public function certificateRules(): HasMany
    {
        return $this->hasMany(CertificateRule::class, 'examination_id');
    }
}
