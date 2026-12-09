<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends TenantModel
{
    protected $table = 'enrollments';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(TenantMembership::class, 'membership_id');
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class, 'enrollment_id');
    }

    public function lessonNotes(): HasMany
    {
        return $this->hasMany(LessonNote::class, 'enrollment_id');
    }

    public function lessonBookmarks(): HasMany
    {
        return $this->hasMany(LessonBookmark::class, 'enrollment_id');
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'enrollment_id');
    }

    public function cohortMembers(): HasMany
    {
        return $this->hasMany(CohortMember::class, 'enrollment_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'enrollment_id');
    }
}
