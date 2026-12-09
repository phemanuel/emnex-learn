<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlatformSetting extends Model
{
    protected $table = 'platform_settings';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

}
