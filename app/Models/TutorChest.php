<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorChest extends Model
{
    public const REWARD_XP = 'xp';

    public const REWARD_COLLECTIBLE_CARD = 'collectible_card';

    public const REWARD_PROFILE_FRAME = 'profile_frame';

    protected $fillable = [
        'tutor_user_id',
        'milestone_index',
        'opened_at',
        'reward_kind',
        'xp_reward_amount',
        'collectible_card_id',
        'profile_frame_id',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
        ];
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_user_id');
    }

    public function collectibleCard(): BelongsTo
    {
        return $this->belongsTo(CollectibleCard::class);
    }

    public function profileFrame(): BelongsTo
    {
        return $this->belongsTo(ProfileFrame::class);
    }
}
