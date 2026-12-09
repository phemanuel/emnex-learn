<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlatformRole extends Model
{
    protected $table = 'platform_roles';
    protected $guarded = ['*'];

    public function platformRolePermissions(): HasMany
    {
        return $this->hasMany(PlatformRolePermission::class, 'platform_role_id');
    }

    public function platformRoleAssignments(): HasMany
    {
        return $this->hasMany(PlatformRoleAssignment::class, 'platform_role_id');
    }
}
