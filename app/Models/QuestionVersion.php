<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionVersion extends TenantModel
{
    protected $table = 'question_versions';
    protected $guarded = ['*'];
    protected $hidden = ['answer_key', 'grading_config', 'explanation'];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'marks' => 'decimal:4',
            'answer_key' => 'array',
            'grading_config' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function questionOptions(): HasMany
    {
        return $this->hasMany(QuestionOption::class, 'question_version_id');
    }

    public function questionAttachments(): HasMany
    {
        return $this->hasMany(QuestionAttachment::class, 'question_version_id');
    }

    public function examQuestions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class, 'question_version_id');
    }

    public function attemptQuestions(): HasMany
    {
        return $this->hasMany(AttemptQuestion::class, 'question_version_id');
    }
}
