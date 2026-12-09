<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorefrontSetting extends TenantModel
{
    protected $table = 'storefront_settings';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'configuration' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class, 'theme_id');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'logo_id');
    }

    public function favicon(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'favicon_id');
    }
}
