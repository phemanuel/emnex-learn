<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportCategory extends Model
{
    protected $table = 'support_categories';
    protected $guarded = ['*'];

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'support_category_id');
    }
}
