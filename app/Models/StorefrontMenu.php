<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorefrontMenu extends TenantModel
{
    protected $table = 'storefront_menus';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(StorefrontMenu::class, 'parent_id');
    }

    public function storefrontMenus(): HasMany
    {
        return $this->hasMany(StorefrontMenu::class, 'parent_id');
    }
}
