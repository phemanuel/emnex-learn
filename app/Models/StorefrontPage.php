<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorefrontPage extends TenantModel
{
    protected $table = 'storefront_pages';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'seo' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function storefrontSections(): HasMany
    {
        return $this->hasMany(StorefrontSection::class, 'storefront_page_id');
    }
}
