<?php
namespace App\Models\Concerns;
use App\Models\TenantMembership;
use App\Models\PlatformRoleAssignment;
use Illuminate\Database\Eloquent\Relations\HasMany;
trait HasEmnexMemberships
{
    public function tenantMemberships(): HasMany
    {
        return $this->hasMany(TenantMembership::class, 'user_id');
    }
    public function platformRoleAssignments(): HasMany
    {
        return $this->hasMany(PlatformRoleAssignment::class, 'user_id');
    }
}
