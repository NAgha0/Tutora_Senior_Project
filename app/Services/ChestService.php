<?php

namespace App\Services;

use App\Data\ChestOpenOutcome;
use App\Models\CollectibleCard;
use App\Models\ProfileFrame;
use App\Models\TutorChest;
use App\Models\TutorCollectibleCard;
use App\Models\TutorProfileFrame;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ChestService
{
    private const SESSIONS_PER_CHEST = 5;

    private const FRAME_REROLL_MAX = 3;

    private const REVEAL_CACHE_TTL_SECONDS = 604800; // 7 days

    /** @var array<int, int> amount => weight */
    private const XP_AMOUNT_WEIGHTS = [
        5 => 28,
        10 => 22,
        15 => 16,
        20 => 12,
        25 => 8,
        30 => 6,
        40 => 4,
        50 => 4,
    ];

    /** @var array<string, int> */
    private const REWARD_TYPE_WEIGHTS = [
        TutorChest::REWARD_XP => 60,
        TutorChest::REWARD_COLLECTIBLE_CARD => 30,
        TutorChest::REWARD_PROFILE_FRAME => 10,
    ];

    public function __construct(
        private GamificationService $gamification,
    ) {}

    public static function pendingRevealCacheKey(int $userId): string
    {
        return 'tutor_chest_reveal:'.$userId;
    }

    /**
     * After completed_sessions_count is incremented: create milestone chest if needed, open immediately, queue UI reveal.
     */
    public function processMilestoneChestIfEligible(User $tutor, int $completedSessionsCountAfterIncrement): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        if ($completedSessionsCountAfterIncrement < 1 || $completedSessionsCountAfterIncrement % self::SESSIONS_PER_CHEST !== 0) {
            return;
        }

        $milestone = intdiv($completedSessionsCountAfterIncrement, self::SESSIONS_PER_CHEST);

        $revealPayload = null;

        DB::transaction(function () use ($tutor, $milestone, &$revealPayload) {
            $chest = TutorChest::query()->firstOrCreate(
                [
                    'tutor_user_id' => $tutor->id,
                    'milestone_index' => $milestone,
                ],
                [
                    'opened_at' => null,
                    'reward_kind' => null,
                    'xp_reward_amount' => null,
                    'collectible_card_id' => null,
                    'profile_frame_id' => null,
                ]
            );

            $locked = TutorChest::query()->whereKey($chest->id)->lockForUpdate()->firstOrFail();

            if ($locked->opened_at !== null) {
                return;
            }

            $outcome = $this->applyRewardsToChest($tutor, $locked);
            $revealPayload = $this->buildRevealPayload($outcome);
        });

        if ($revealPayload !== null) {
            Cache::put(
                self::pendingRevealCacheKey((int) $tutor->id),
                $revealPayload,
                self::REVEAL_CACHE_TTL_SECONDS
            );
        }
    }

    /**
     * @return array{reward_kind: string, headline: string, subline: ?string}|null
     */
    public function pullPendingChestReveal(int $userId): ?array
    {
        /** @var array{reward_kind: string, headline: string, subline: ?string}|null $data */
        $data = Cache::pull(self::pendingRevealCacheKey($userId));

        return $data;
    }

    /**
     * Programmatic open (tests, legacy rows). Prefer processMilestoneChestIfEligible for normal flow.
     */
    public function openChest(User $tutor, TutorChest $chest): ChestOpenOutcome
    {
        if (! $tutor->isTutor()) {
            throw new \InvalidArgumentException('Only tutors may open chests.');
        }

        if ((int) $chest->tutor_user_id !== (int) $tutor->id) {
            abort(403);
        }

        return DB::transaction(function () use ($tutor, $chest) {
            $locked = TutorChest::query()->whereKey($chest->id)->lockForUpdate()->firstOrFail();

            if ($locked->opened_at !== null) {
                return $this->outcomeFromStoredChest($locked, alreadyOpen: true);
            }

            return $this->applyRewardsToChest($tutor, $locked);
        });
    }

    public function equipProfileFrame(User $tutor, ?int $profileFrameId): void
    {
        if (! $tutor->isTutor()) {
            throw new \InvalidArgumentException('Only tutors may equip frames.');
        }

        $profile = $this->gamification->ensureTutorProfile($tutor);
        if (! $profile) {
            return;
        }

        if ($profileFrameId === null) {
            $profile->equipped_profile_frame_id = null;
            $profile->save();

            return;
        }

        $owns = TutorProfileFrame::query()
            ->where('user_id', $tutor->id)
            ->where('profile_frame_id', $profileFrameId)
            ->exists();

        if (! $owns) {
            throw new \InvalidArgumentException('You do not own this frame.');
        }

        $profile->equipped_profile_frame_id = $profileFrameId;
        $profile->save();
    }

    /**
     * Assumes $locked->opened_at is null. Marks opened and applies rewards.
     */
    private function applyRewardsToChest(User $tutor, TutorChest $locked): ChestOpenOutcome
    {
        $initialKind = $this->weightedPick(self::REWARD_TYPE_WEIGHTS);

        $rewardKind = $initialKind;
        $xpAmount = null;
        $card = null;
        $frame = null;

        if ($initialKind === TutorChest::REWARD_XP) {
            $xpAmount = $this->rollXpAmount();
            $this->gamification->rewardChestXp($tutor, $locked, $xpAmount);
        } elseif ($initialKind === TutorChest::REWARD_COLLECTIBLE_CARD) {
            $card = $this->pickRandomActiveCard();
            if (! $card) {
                $rewardKind = TutorChest::REWARD_XP;
                $xpAmount = $this->rollXpAmount();
                $this->gamification->rewardChestXp($tutor, $locked, $xpAmount);
            } else {
                $this->addCardDuplicateAllowed($tutor->id, $card->id);
            }
        } else {
            $frame = $this->tryGrantNewFrame($tutor->id);
            if ($frame === null) {
                $rewardKind = TutorChest::REWARD_XP;
                $xpAmount = $this->rollXpAmount();
                $this->gamification->rewardChestXp($tutor, $locked, $xpAmount);
            }
        }

        $locked->opened_at = now();
        $locked->reward_kind = $rewardKind;
        $locked->xp_reward_amount = $xpAmount;
        $locked->collectible_card_id = $card?->id;
        $locked->profile_frame_id = $rewardKind === TutorChest::REWARD_PROFILE_FRAME ? $frame?->id : null;
        $locked->save();

        $locked->load(['collectibleCard', 'profileFrame']);

        return new ChestOpenOutcome(
            chest: $locked,
            rewardKind: $rewardKind,
            xpAmount: $xpAmount,
            card: $card,
            frame: $rewardKind === TutorChest::REWARD_PROFILE_FRAME ? $frame : null,
            alreadyOpen: false,
        );
    }

    /**
     * @return array{reward_kind: string, headline: string, subline: ?string}
     */
    private function buildRevealPayload(ChestOpenOutcome $outcome): array
    {
        if ($outcome->rewardKind === TutorChest::REWARD_XP && $outcome->xpAmount !== null) {
            return [
                'reward_kind' => TutorChest::REWARD_XP,
                'headline' => '+'.$outcome->xpAmount.' XP',
                'subline' => 'Session milestone reward',
            ];
        }

        if ($outcome->rewardKind === TutorChest::REWARD_COLLECTIBLE_CARD && $outcome->card) {
            return [
                'reward_kind' => TutorChest::REWARD_COLLECTIBLE_CARD,
                'headline' => 'New card unlocked',
                'subline' => $outcome->card->name,
            ];
        }

        if ($outcome->rewardKind === TutorChest::REWARD_PROFILE_FRAME && $outcome->frame) {
            return [
                'reward_kind' => TutorChest::REWARD_PROFILE_FRAME,
                'headline' => 'New frame unlocked',
                'subline' => $outcome->frame->name,
            ];
        }

        return [
            'reward_kind' => $outcome->rewardKind,
            'headline' => 'Reward earned',
            'subline' => null,
        ];
    }

    private function outcomeFromStoredChest(TutorChest $chest, bool $alreadyOpen): ChestOpenOutcome
    {
        $chest->loadMissing(['collectibleCard', 'profileFrame']);

        $kind = (string) $chest->reward_kind;

        return new ChestOpenOutcome(
            chest: $chest,
            rewardKind: $kind,
            xpAmount: $chest->xp_reward_amount,
            card: $kind === TutorChest::REWARD_COLLECTIBLE_CARD ? $chest->collectibleCard : null,
            frame: $kind === TutorChest::REWARD_PROFILE_FRAME ? $chest->profileFrame : null,
            alreadyOpen: $alreadyOpen,
        );
    }

    /**
     * @param  array<string|int, int>  $weights
     */
    private function weightedPick(array $weights): string|int
    {
        $total = array_sum($weights);
        if ($total <= 0) {
            throw new \RuntimeException('Invalid weight configuration.');
        }

        $r = random_int(1, $total);
        $acc = 0;

        foreach ($weights as $key => $w) {
            $acc += $w;
            if ($r <= $acc) {
                return $key;
            }
        }

        return array_key_first($weights);
    }

    private function rollXpAmount(): int
    {
        return (int) $this->weightedPick(self::XP_AMOUNT_WEIGHTS);
    }

    private function pickRandomActiveCard(): ?CollectibleCard
    {
        $ids = CollectibleCard::query()->active()->pluck('id');
        if ($ids->isEmpty()) {
            return null;
        }

        $pick = $ids->get(random_int(0, $ids->count() - 1));

        return CollectibleCard::query()->find($pick);
    }

    private function tryGrantNewFrame(int $userId): ?ProfileFrame
    {
        $activeIds = ProfileFrame::query()->active()->pluck('id')->all();
        if ($activeIds === []) {
            return null;
        }

        $ownedSet = TutorProfileFrame::query()
            ->where('user_id', $userId)
            ->pluck('profile_frame_id')
            ->flip()
            ->all();

        for ($i = 0; $i < self::FRAME_REROLL_MAX; $i++) {
            $candidateId = $activeIds[random_int(0, count($activeIds) - 1)];
            if (isset($ownedSet[$candidateId])) {
                continue;
            }

            TutorProfileFrame::query()->create([
                'user_id' => $userId,
                'profile_frame_id' => $candidateId,
            ]);

            return ProfileFrame::query()->find($candidateId);
        }

        return null;
    }

    private function addCardDuplicateAllowed(int $userId, int $cardId): void
    {
        $row = TutorCollectibleCard::query()
            ->where('user_id', $userId)
            ->where('collectible_card_id', $cardId)
            ->lockForUpdate()
            ->first();

        if ($row) {
            $row->increment('quantity');

            return;
        }

        TutorCollectibleCard::query()->create([
            'user_id' => $userId,
            'collectible_card_id' => $cardId,
            'quantity' => 1,
        ]);
    }
}
