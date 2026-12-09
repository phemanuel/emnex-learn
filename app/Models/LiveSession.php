<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiveSession extends TenantModel
{
    protected $table = 'live_sessions';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class, 'cohort_id');
    }

    public function sessionAttendance(): HasMany
    {
        return $this->hasMany(SessionAttendance::class, 'live_session_id');
    }

    public function sessionRecordings(): HasMany
    {
        return $this->hasMany(SessionRecording::class, 'live_session_id');
    }
}
