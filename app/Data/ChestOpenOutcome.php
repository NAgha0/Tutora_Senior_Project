<?php

namespace App\Data;

use App\Models\CollectibleCard;
use App\Models\ProfileFrame;
use App\Models\TutorChest;

final class ChestOpenOutcome
{
    public function __construct(
        public readonly TutorChest $chest,
        public readonly string $rewardKind,
        public readonly ?int $xpAmount = null,
        public readonly ?CollectibleCard $card = null,
        public readonly ?ProfileFrame $frame = null,
        public readonly bool $alreadyOpen = false,
    ) {}
}
