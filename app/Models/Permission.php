<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $guarded = ['*'];

    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class, 'permission_id');
    }

    public function platformRolePermissions(): HasMany
    {
        return $this->hasMany(PlatformRolePermission::class, 'permission_id');
    }

    public function navigationItems(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'permission_id');
    }
}
