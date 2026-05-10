<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorBadge extends Model
{
    protected $fillable = [
        'user_id',
        'badge_id',
        'awarded_at',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'awarded_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }
}
