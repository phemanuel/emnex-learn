<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttemptAnswer extends TenantModel
{
    protected $table = 'attempt_answers';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'response' => 'array',
            'revision' => 'integer',
            'saved_at' => 'datetime',
            'score' => 'decimal:4',
            'graded_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function attemptQuestion(): BelongsTo
    {
        return $this->belongsTo(AttemptQuestion::class, 'attempt_question_id');
    }

    public function gradedBy(): BelongsTo
    {
        return $this->belongsTo(TenantMembership::class, 'graded_by_id');
    }
}
