<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateTemplate extends TenantModel
{
    protected $table = 'certificate_templates';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'layout' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function background(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'background_id');
    }

    public function certificateRules(): HasMany
    {
        return $this->hasMany(CertificateRule::class, 'certificate_template_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'certificate_template_id');
    }
}
