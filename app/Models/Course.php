<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends TenantModel
{
    protected $table = 'courses';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'access_days' => 'integer',
            'published_at' => 'datetime',
            'settings' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function courseCategory(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    public function thumbnail(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'thumbnail_id');
    }

    public function courseInstructors(): HasMany
    {
        return $this->hasMany(CourseInstructor::class, 'course_id');
    }

    public function courseSections(): HasMany
    {
        return $this->hasMany(CourseSection::class, 'course_id');
    }

    public function coursePrerequisitesByCourse(): HasMany
    {
        return $this->hasMany(CoursePrerequisite::class, 'course_id');
    }

    public function coursePrerequisitesByRequiredcourse(): HasMany
    {
        return $this->hasMany(CoursePrerequisite::class, 'required_course_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }

    public function courseAssessments(): HasMany
    {
        return $this->hasMany(CourseAssessment::class, 'course_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'course_id');
    }

    public function courseReviews(): HasMany
    {
        return $this->hasMany(CourseReview::class, 'course_id');
    }

    public function courseAnnouncements(): HasMany
    {
        return $this->hasMany(CourseAnnouncement::class, 'course_id');
    }

    public function cohorts(): HasMany
    {
        return $this->hasMany(Cohort::class, 'course_id');
    }

    public function learningPathCourses(): HasMany
    {
        return $this->hasMany(LearningPathCourse::class, 'course_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'course_id');
    }

    public function certificateRules(): HasMany
    {
        return $this->hasMany(CertificateRule::class, 'course_id');
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class, 'course_id');
    }
}
