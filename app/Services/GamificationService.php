<?php

namespace App\Services;

use App\Models\CourseAssignment;
use App\Models\CourseMaterial;
use App\Models\TutorChest;
use App\Models\TutorEvaluation;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Models\TutorProfile;
use App\Models\TutorXpLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function __construct(
        private BadgeService $badges,
    ) {}

    public const ACTION_SESSION_COMPLETED = 'session_completed';

    public const ACTION_AVAILABILITY_SLOTS = 'availability_slots';

    public const ACTION_ASSIGNMENT_UPLOAD = 'assignment_upload';

    public const ACTION_MATERIAL_UPLOAD = 'material_upload';

    public const ACTION_EVALUATION = 'evaluation';

    public const ACTION_QUICK_RESPONSE = 'quick_response';

    public const ACTION_DAILY_OPEN = 'daily_open';

    public const ACTION_CANCELLATION_PENALTY = 'cancellation_penalty';

    public const ACTION_NO_SHOW_PENALTY = 'no_show_penalty';

    public const ACTION_CHEST_OPEN = 'chest_open';

    /**
     * Cumulative XP required to reach level L (XP at the start of level L).
     * xp_required_for_level(L) = 25 * (L - 1) * L
     */
    public function xpRequiredForLevel(int $level): int
    {
        if ($level < 1) {
            return 0;
        }

        return 25 * ($level - 1) * $level;
    }

    public function calculateLevelFromXp(int $xp): int
    {
        $level = 1;
        while ($this->xpRequiredForLevel($level + 1) <= $xp) {
            $level++;
        }

        return $level;
    }

    /**
     * XP earned within the current level (from level start toward next level).
     */
    public function xpIntoCurrentLevel(int $totalXp): int
    {
        $level = $this->calculateLevelFromXp($totalXp);

        return $totalXp - $this->xpRequiredForLevel($level);
    }

    public function xpNeededForNextLevel(int $totalXp): int
    {
        $level = $this->calculateLevelFromXp($totalXp);
        $nextStart = $this->xpRequiredForLevel($level + 1);

        return max(0, $nextStart - $totalXp);
    }

    public function progressPercentage(int $totalXp): float
    {
        $level = $this->calculateLevelFromXp($totalXp);
        $start = $this->xpRequiredForLevel($level);
        $next = $this->xpRequiredForLevel($level + 1);
        $span = $next - $start;
        if ($span <= 0) {
            return 100.0;
        }

        $within = $totalXp - $start;

        return min(100.0, max(0.0, ($within / $span) * 100.0));
    }

    public function rewardCompletedSession(User $tutor, TutoringSession $session): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        if ($this->xpLogExists($tutor->id, self::ACTION_SESSION_COMPLETED, $session)) {
            return;
        }

        $this->applyXp(
            $tutor,
            10,
            self::ACTION_SESSION_COMPLETED,
            'Tutoring session completed',
            $session
        );

        $profile = $this->ensureTutorProfile($tutor);
        if (! $profile) {
            return;
        }
        $profile->increment('completed_sessions_count');

        $newCount = (int) $profile->fresh()->completed_sessions_count;
        app(ChestService::class)->processMilestoneChestIfEligible($tutor->fresh(), $newCount);

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    /**
     * Apply XP from a tutor chest open. Idempotent per chest (morph source = TutorChest).
     */
    public function rewardChestXp(User $tutor, TutorChest $chest, int $amount): void
    {
        if (! $tutor->isTutor() || $amount <= 0) {
            return;
        }

        if ($this->xpLogExists($tutor->id, self::ACTION_CHEST_OPEN, $chest)) {
            return;
        }

        $this->applyXp(
            $tutor,
            $amount,
            self::ACTION_CHEST_OPEN,
            'Mystery chest reward',
            $chest
        );

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    /**
     * @param  int  $thirtyMinuteSlotCount  Number of discrete 30-minute slots added.
     */
    public function rewardAvailabilitySlots(User $tutor, int $thirtyMinuteSlotCount): void
    {
        if (! $tutor->isTutor() || $thirtyMinuteSlotCount <= 0) {
            return;
        }

        $xp = 2 * $thirtyMinuteSlotCount;

        $this->applyXp(
            $tutor,
            $xp,
            self::ACTION_AVAILABILITY_SLOTS,
            sprintf('Added %d × 30-minute availability slot(s)', $thirtyMinuteSlotCount),
            null
        );
    }

    public function rewardUpload(User $tutor, CourseAssignment|CourseMaterial $upload): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        $action = $upload instanceof CourseAssignment
            ? self::ACTION_ASSIGNMENT_UPLOAD
            : self::ACTION_MATERIAL_UPLOAD;

        if ($this->xpLogExists($tutor->id, $action, $upload)) {
            return;
        }

        $label = $upload instanceof CourseAssignment ? 'Assignment uploaded' : 'Study material uploaded';

        $this->applyXp($tutor, 5, $action, $label, $upload);
    }

    public function rewardEvaluation(TutorEvaluation $evaluation): void
    {
        $tutor = User::query()->find($evaluation->tutor_user_id);
        if (! $tutor || ! $tutor->isTutor()) {
            return;
        }

        if ($this->xpLogExists($tutor->id, self::ACTION_EVALUATION, $evaluation)) {
            return;
        }

        $avg = $evaluation->averageRating();
        $delta = 0;
        $desc = 'Tutor evaluation';

        if ($avg > 2.5) {
            $delta = (int) round($avg * 2);
            $desc = sprintf('Positive evaluation (average %.2f)', $avg);
        } elseif ($avg < 2.5) {
            $delta = (int) round(-((2.5 - $avg) * 2));
            $desc = sprintf('Below-expectations evaluation (average %.2f)', $avg);
        } else {
            $this->badges->evaluateForTutor($tutor->fresh());

            return;
        }

        $this->applyXp($tutor, $delta, self::ACTION_EVALUATION, $desc, $evaluation);

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    public function rewardQuickResponse(User $tutor, TutoringRequest $request): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        if ($this->xpLogExists($tutor->id, self::ACTION_QUICK_RESPONSE, $request)) {
            return;
        }

        $this->applyXp(
            $tutor,
            3,
            self::ACTION_QUICK_RESPONSE,
            'Responded to tutoring request within 1 hour',
            $request
        );

        $profile = $this->ensureTutorProfile($tutor);
        if (! $profile) {
            return;
        }
        $profile->increment('quick_response_count');

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    public function rewardDailyOpen(User $tutor, ?Carbon $now = null): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        $now = $now ?? Carbon::now();

        $profile = $this->ensureTutorProfile($tutor);
        if (! $profile) {
            return;
        }

        if ($profile->last_opened_at && $profile->last_opened_at->isSameDay($now)) {
            return;
        }

        $last = $profile->last_opened_at;

        if ($last === null) {
            $profile->daily_streak = 1;
        } elseif ($last->copy()->startOfDay()->diffInDays($now->copy()->startOfDay()) === 1) {
            $profile->daily_streak = ($profile->daily_streak ?? 0) + 1;
        } else {
            $profile->daily_streak = 1;
        }

        $profile->last_opened_at = $now;
        $profile->save();

        $this->applyXp(
            $tutor,
            5,
            self::ACTION_DAILY_OPEN,
            'First profile visit of the day',
            null
        );

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    public function penalizeCancellation(User $tutor, TutoringSession $session): void
    {
        if (! $tutor->isTutor()) {
            return;
        }

        if ($this->xpLogExists($tutor->id, self::ACTION_CANCELLATION_PENALTY, $session)) {
            return;
        }

        $this->applyXp(
            $tutor,
            -10,
            self::ACTION_CANCELLATION_PENALTY,
            'Tutor-initiated session cancellation confirmed',
            $session
        );

        $profile = $this->ensureTutorProfile($tutor);
        if (! $profile) {
            return;
        }
        $profile->increment('cancelled_sessions_count');

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    /**
     * TODO: Penalize tutors who ignore student messages for more than 24 hours — needs read receipts / last-reply timestamps in messaging.
     */
    public function penalizeIgnoredStudentMessages(User $tutor): void
    {
        if (! $tutor->isTutor()) {
            return;
        }
    }

    public function deductXp(int $tutorUserId, int $points, string $reason, ?int $sessionId = null): void
    {
        if ($points <= 0) {
            return;
        }

        $tutor = User::query()->find($tutorUserId);
        if (! $tutor || ! $tutor->isTutor()) {
            return;
        }

        $session = null;
        if ($sessionId !== null) {
            $session = TutoringSession::query()->find($sessionId);
        }

        if ($session && $this->xpLogExists($tutor->id, self::ACTION_NO_SHOW_PENALTY, $session)) {
            return;
        }

        $this->applyXp(
            $tutor,
            -1 * $points,
            self::ACTION_NO_SHOW_PENALTY,
            $reason,
            $session
        );

        $this->badges->evaluateForTutor($tutor->fresh());
    }

    /**
     * Marks past scheduled sessions as completed and awards tutor XP (idempotent per session).
     */
    public function processDueCompletedSessions(): int
    {
        $count = 0;

        $nowBeirut = now('Asia/Beirut');

        $baseQuery = TutoringSession::query()
            ->where('status', TutoringSession::STATUS_SCHEDULED)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', $nowBeirut);

        $baseQuery
            ->select(['id'])
            ->orderBy('id')
            ->chunkById(250, function ($rows) use (&$count, $nowBeirut) {
                foreach ($rows as $row) {
                    $processed = DB::transaction(function () use ($row, $nowBeirut) {
                        /** @var TutoringSession|null $session */
                        $session = TutoringSession::query()->lockForUpdate()->find($row->id);
                        if (! $session || $session->status !== TutoringSession::STATUS_SCHEDULED) {
                            return false;
                        }
                        if (! $session->ends_at) {
                            return false;
                        }

                        $endsAtBeirut = $session->ends_at->copy()->timezone('Asia/Beirut');
                        if ($endsAtBeirut->gt($nowBeirut)) {
                            return false;
                        }

                        $session->update([
                            'status' => TutoringSession::STATUS_COMPLETED,
                            'completed_at' => $session->completed_at ?? $nowBeirut,
                        ]);

                        $tutor = User::query()->find($session->tutor_user_id);
                        if ($tutor) {
                            $this->rewardCompletedSession($tutor, $session);
                        }

                        return true;
                    });

                    if ($processed) {
                        $count++;
                    }
                }
            });

        return $count;
    }

    public function ensureTutorProfile(User $user): ?TutorProfile
    {
        if (! $user->isTutor()) {
            return null;
        }

        /** @var TutorProfile $profile */
        $profile = TutorProfile::query()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'xp' => 0,
                'level' => 1,
                'completed_sessions_count' => 0,
                'quick_response_count' => 0,
                'cancelled_sessions_count' => 0,
                'daily_streak' => 0,
                'last_opened_at' => null,
            ]
        );

        return $profile;
    }

    private function applyXp(
        User $tutor,
        int $delta,
        string $action,
        ?string $description,
        ?object $source = null
    ): void {
        if (! $tutor->isTutor()) {
            return;
        }

        DB::transaction(function () use ($tutor, $delta, $action, $description, $source) {
            $profile = $this->ensureTutorProfile($tutor);
            if (! $profile) {
                return;
            }
            $profile->lockForUpdate();

            $newXp = max(0, $profile->xp + $delta);
            $profile->xp = $newXp;
            $profile->level = $this->calculateLevelFromXp($newXp);
            $profile->save();

            TutorXpLog::query()->create([
                'user_id' => $tutor->id,
                'action' => $action,
                'xp_change' => $delta,
                'source_type' => $source ? $source::class : null,
                'source_id' => $source?->getKey(),
                'description' => $description,
            ]);
        });
    }

    private function xpLogExists(int $userId, string $action, object $source): bool
    {
        return TutorXpLog::query()
            ->where('user_id', $userId)
            ->where('action', $action)
            ->where('source_type', $source::class)
            ->where('source_id', $source->getKey())
            ->exists();
    }
}
