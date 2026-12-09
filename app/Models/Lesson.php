<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends TenantModel
{
    protected $table = 'lessons';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'duration_seconds' => 'integer',
            'is_preview' => 'boolean',
            'drip_days' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function courseSection(): BelongsTo
    {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }

    public function videoAsset(): BelongsTo
    {
        return $this->belongsTo(VideoAsset::class, 'video_asset_id');
    }

    public function lessonResources(): HasMany
    {
        return $this->hasMany(LessonResource::class, 'lesson_id');
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class, 'lesson_id');
    }

    public function lessonNotes(): HasMany
    {
        return $this->hasMany(LessonNote::class, 'lesson_id');
    }

    public function lessonBookmarks(): HasMany
    {
        return $this->hasMany(LessonBookmark::class, 'lesson_id');
    }

    public function courseAssessments(): HasMany
    {
        return $this->hasMany(CourseAssessment::class, 'lesson_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'lesson_id');
    }
}
