<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicSession extends TenantModel
{
    protected $table = 'academic_sessions';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function academicPeriods(): HasMany
    {
        return $this->hasMany(AcademicPeriod::class, 'academic_session_id');
    }
}
