<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamHall extends TenantModel
{
    protected $table = 'exam_halls';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function examCentre(): BelongsTo
    {
        return $this->belongsTo(ExamCentre::class, 'exam_centre_id');
    }

    public function examBatches(): HasMany
    {
        return $this->hasMany(ExamBatch::class, 'exam_hall_id');
    }

    public function invigilatorAssignments(): HasMany
    {
        return $this->hasMany(InvigilatorAssignment::class, 'exam_hall_id');
    }
}
