<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CandidateGroup extends TenantModel
{
    protected $table = 'candidate_groups';
    protected $guarded = ['*'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function candidateGroupMembers(): HasMany
    {
        return $this->hasMany(CandidateGroupMember::class, 'candidate_group_id');
    }

    public function examAssignments(): HasMany
    {
        return $this->hasMany(ExamAssignment::class, 'candidate_group_id');
    }
}
