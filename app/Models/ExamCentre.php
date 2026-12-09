<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamCentre extends TenantModel
{
    protected $table = 'exam_centres';
    protected $guarded = ['*'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function examHalls(): HasMany
    {
        return $this->hasMany(ExamHall::class, 'exam_centre_id');
    }
}
