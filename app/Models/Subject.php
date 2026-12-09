<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends TenantModel
{
    protected $table = 'subjects';
    protected $guarded = ['*'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class, 'subject_id');
    }

    public function questionBanks(): HasMany
    {
        return $this->hasMany(QuestionBank::class, 'subject_id');
    }

    public function examSections(): HasMany
    {
        return $this->hasMany(ExamSection::class, 'subject_id');
    }
}
