<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\TutorBadge;
use App\Models\TutorEvaluation;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BadgeService
{
    public const SLUG_FIRST_SESSION = 'first-session';

    public const SLUG_CONSISTENT_TUTOR = 'consistent-tutor';

    public const SLUG_SESSION_EXPERT = 'session-expert';

    public const SLUG_FAST_RESPONDER = 'fast-responder';

    public const SLUG_RELIABLE_TUTOR = 'reliable-tutor';

    public const SLUG_TOP_RATED = 'top-rated';

    public const SLUG_DEDICATED_TUTOR = 'dedicated-tutor';

    public const MAX_FEATURED = 3;

    /**
     * Evaluate and award any badges the tutor qualifies for. Idempotent per badge.
     */
    public function evaluateForTutor(User $tutor): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        $tutor->loadMissing('tutorProfile');

        $profile = $tutor->tutorProfile;
        if (! $profile instanceof TutorProfile) {
            return;
        }

        $badges = Badge::query()->active()->orderBy('sort_order')->get();

        foreach ($badges as $badge) {
            if ($this->tutorHasBadge($tutor->id, $badge->id)) {
                continue;
            }
            if ($this->meetsCriteria($tutor, $profile, $badge)) {
                $this->awardBadge($tutor->id, $badge);
            }
        }
    }

    /**
     * @return array{items: Collection<int, TutorBadge>, earned_count: int, catalog_count: int}
     */
    public function buildProfilePreview(User $tutor): array
    {
        if (! $tutor->isTutor()) {
            return [
                'items' => collect(),
                'earned_count' => 0,
                'catalog_count' => Badge::query()->active()->count(),
            ];
        }

        $earned = TutorBadge::query()
            ->where('user_id', $tutor->id)
            ->with('badge')
            ->get();

        $featured = $earned->where('is_featured', true)->sortByDesc(fn (TutorBadge $tb) => $tb->awarded_at?->timestamp ?? 0)->values();
        $rest = $earned->where('is_featured', false)->sortByDesc(fn (TutorBadge $tb) => $tb->awarded_at?->timestamp ?? 0)->values();

        $preview = $featured->concat($rest)->take(self::MAX_FEATURED);

        $catalog = Badge::query()->active()->count();

        return [
            'items' => $preview,
            'earned_count' => $earned->count(),
            'catalog_count' => $catalog,
        ];
    }

    public function tutorHasBadge(int $userId, int $badgeId): bool
    {
        return TutorBadge::query()
            ->where('user_id', $userId)
            ->where('badge_id', $badgeId)
            ->exists();
    }

    public function awardBadge(int $userId, Badge $badge): TutorBadge
    {
        $user = User::query()->find($userId);
        if (! $user || ! $user->isTutor()) {
            throw new \InvalidArgumentException('Badges may only be awarded to tutors.');
        }

        return DB::transaction(function () use ($userId, $badge) {
            /** @var TutorBadge $row */
            $row = TutorBadge::query()->firstOrCreate(
                [
                    'user_id' => $userId,
                    'badge_id' => $badge->id,
                ],
                [
                    'awarded_at' => now(),
                    'is_featured' => false,
                ]
            );

            return $row;
        });
    }

    public function setFeatured(TutorBadge $tutorBadge, User $owner, bool $featured): void
    {
        if ((int) $tutorBadge->user_id !== (int) $owner->id) {
            abort(403);
        }

        if (! $owner->isTutor()) {
            abort(403);
        }

        if ($featured) {
            $other = TutorBadge::query()
                ->where('user_id', $owner->id)
                ->where('is_featured', true)
                ->where('id', '!=', $tutorBadge->id)
                ->count();

            if ($other >= self::MAX_FEATURED) {
                throw ValidationException::withMessages([
                    'featured' => __('You can feature at most :max badges.', ['max' => self::MAX_FEATURED]),
                ]);
            }
        }

        $tutorBadge->is_featured = $featured;
        $tutorBadge->save();
    }

    protected function meetsCriteria(User $tutor, TutorProfile $profile, Badge $badge): bool
    {
        return match ($badge->slug) {
            self::SLUG_FIRST_SESSION => $profile->completed_sessions_count >= 1,
            self::SLUG_CONSISTENT_TUTOR => $profile->completed_sessions_count >= 10,
            self::SLUG_SESSION_EXPERT => $profile->completed_sessions_count >= 25,
            self::SLUG_FAST_RESPONDER => $profile->quick_response_count >= 10,
            self::SLUG_RELIABLE_TUTOR => $profile->completed_sessions_count >= 15
                && $profile->cancelled_sessions_count <= 2,
            self::SLUG_TOP_RATED => $this->meetsTopRated($tutor->id),
            self::SLUG_DEDICATED_TUTOR => $profile->daily_streak >= 7,
            default => false,
        };
    }

    protected function meetsTopRated(int $tutorUserId): bool
    {
        $evals = TutorEvaluation::query()
            ->where('tutor_user_id', $tutorUserId)
            ->get();

        if ($evals->count() < 5) {
            return false;
        }

        $avg = $evals->avg(fn (TutorEvaluation $e) => $e->averageRating());

        return $avg !== null && $avg >= 4.5;
    }
}
