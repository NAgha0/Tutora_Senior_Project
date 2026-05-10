<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'xp',
        'level',
        'completed_sessions_count',
        'quick_response_count',
        'cancelled_sessions_count',
        'daily_streak',
        'last_opened_at',
        'equipped_profile_frame_id',
    ];

    protected function casts(): array
    {
        return [
            'last_opened_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function equippedProfileFrame(): BelongsTo
    {
        return $this->belongsTo(ProfileFrame::class, 'equipped_profile_frame_id');
    }
}
