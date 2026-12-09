<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningPath extends TenantModel
{
    protected $table = 'learning_paths';
    protected $guarded = ['*'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function learningPathCourses(): HasMany
    {
        return $this->hasMany(LearningPathCourse::class, 'learning_path_id');
    }
}
