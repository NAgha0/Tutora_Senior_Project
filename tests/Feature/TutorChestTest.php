<?php

namespace Tests\Feature;

use App\Models\CollectibleCard;
use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\TutorChest;
use App\Models\TutorCollectibleCard;
use App\Models\TutorXpLog;
use App\Models\User;
use App\Services\ChestService;
use App\Services\GamificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorChestTest extends TestCase
{
    use RefreshDatabase;

    private function makeTutorUser(): User
    {
        $faculty = Faculty::query()->create([
            'code' => 'F1',
            'name' => 'Faculty One',
        ]);

        $department = Department::query()->create([
            'faculty_id' => $faculty->id,
            'chair_user_id' => null,
            'name' => 'Dept One',
        ]);

        $course = Course::query()->create([
            'department_id' => $department->id,
            'code' => 'CS100',
            'title' => 'Intro',
            'credits' => 3,
        ]);

        $tutor = User::query()->create([
            'ndu_no' => 'NDU-T-'.uniqid(),
            'name' => 'Tutor',
            'father_name' => 'F',
            'last_name' => 'T',
            'username' => 'tu'.uniqid(),
            'email' => 'tutor'.uniqid().'@test.local',
            'role' => User::ROLE_STUDENT,
            'password' => bcrypt('password'),
        ]);

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => null,
            'approved_at' => now(),
            'teaching_mode' => 'hybrid',
        ]);

        return $tutor->fresh();
    }

    public function test_milestone_chest_is_auto_opened_and_idempotent(): void
    {
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->rewardAvailabilitySlots($tutor, 1);

        $chests = app(ChestService::class);
        $chests->processMilestoneChestIfEligible($tutor, 4);
        $this->assertSame(0, TutorChest::query()->where('tutor_user_id', $tutor->id)->count());

        $chests->processMilestoneChestIfEligible($tutor, 5);
        $this->assertSame(1, TutorChest::query()->where('tutor_user_id', $tutor->id)->count());
        $this->assertDatabaseHas('tutor_chests', [
            'tutor_user_id' => $tutor->id,
            'milestone_index' => 1,
        ]);
        $row = TutorChest::query()->where('tutor_user_id', $tutor->id)->first();
        $this->assertNotNull($row);
        $this->assertNotNull($row->opened_at);
        $this->assertNotNull($row->reward_kind);

        $xpBefore = TutorXpLog::query()
            ->where('user_id', $tutor->id)
            ->where('action', GamificationService::ACTION_CHEST_OPEN)
            ->count();

        $chests->processMilestoneChestIfEligible($tutor, 5);
        $this->assertSame(1, TutorChest::query()->where('tutor_user_id', $tutor->id)->count());

        $xpAfter = TutorXpLog::query()
            ->where('user_id', $tutor->id)
            ->where('action', GamificationService::ACTION_CHEST_OPEN)
            ->count();

        $this->assertSame($xpBefore, $xpAfter);
    }

    public function test_pending_reveal_cached_after_milestone_process(): void
    {
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->rewardAvailabilitySlots($tutor, 1);

        app(ChestService::class)->processMilestoneChestIfEligible($tutor, 5);

        $svc = app(ChestService::class);
        $payload = $svc->pullPendingChestReveal((int) $tutor->id);
        $this->assertNotNull($payload);
        $this->assertArrayHasKey('headline', $payload);
        $this->assertNull($svc->pullPendingChestReveal((int) $tutor->id));
    }

    public function test_opening_same_chest_twice_is_idempotent_for_xp_logs(): void
    {
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->rewardAvailabilitySlots($tutor, 1);

        $chest = TutorChest::query()->create([
            'tutor_user_id' => $tutor->id,
            'milestone_index' => 42,
            'opened_at' => null,
            'reward_kind' => null,
            'xp_reward_amount' => null,
            'collectible_card_id' => null,
            'profile_frame_id' => null,
        ]);

        $svc = app(ChestService::class);
        $svc->openChest($tutor, $chest);
        $chest->refresh();

        $logsAfterFirst = TutorXpLog::query()
            ->where('user_id', $tutor->id)
            ->where('action', GamificationService::ACTION_CHEST_OPEN)
            ->where('source_id', $chest->id)
            ->count();

        $svc->openChest($tutor->fresh(), $chest);

        $logsAfterSecond = TutorXpLog::query()
            ->where('user_id', $tutor->id)
            ->where('action', GamificationService::ACTION_CHEST_OPEN)
            ->where('source_id', $chest->id)
            ->count();

        $this->assertSame($logsAfterFirst, $logsAfterSecond);
        $this->assertNotNull($chest->fresh()->opened_at);
    }

    public function test_collectible_card_increments_quantity_on_duplicate(): void
    {
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->rewardAvailabilitySlots($tutor, 1);

        $cardId = (int) CollectibleCard::query()->where('slug', 'session-spark')->value('id');
        $this->assertGreaterThan(0, $cardId);

        TutorCollectibleCard::query()->create([
            'user_id' => $tutor->id,
            'collectible_card_id' => $cardId,
            'quantity' => 2,
        ]);

        $chest = TutorChest::query()->create([
            'tutor_user_id' => $tutor->id,
            'milestone_index' => 77,
            'opened_at' => null,
        ]);

        for ($i = 0; $i < 80; $i++) {
            $chest->refresh();
            $chest->opened_at = null;
            $chest->reward_kind = null;
            $chest->xp_reward_amount = null;
            $chest->collectible_card_id = null;
            $chest->profile_frame_id = null;
            $chest->save();

            app(ChestService::class)->openChest($tutor->fresh(), $chest->fresh());
            $chest->refresh();
            if ($chest->reward_kind === TutorChest::REWARD_COLLECTIBLE_CARD && (int) $chest->collectible_card_id === $cardId) {
                $stack = TutorCollectibleCard::query()
                    ->where('user_id', $tutor->id)
                    ->where('collectible_card_id', $cardId)
                    ->first();
                $this->assertNotNull($stack);
                $this->assertSame(3, (int) $stack->quantity);

                return;
            }
        }

        $this->fail('Expected collectible card reward hitting duplicate stack');
    }

    public function test_non_tutor_cannot_equip_frame_via_profile_route(): void
    {
        $student = User::query()->create([
            'ndu_no' => 'NDU-S-'.uniqid(),
            'name' => 'Student',
            'father_name' => 'F',
            'last_name' => 'S',
            'username' => 'st'.uniqid(),
            'email' => 'student'.uniqid().'@test.local',
            'role' => User::ROLE_STUDENT,
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($student)->post(route('profile.equipFrame'), [
            'profile_frame_id' => null,
        ])->assertForbidden();
    }
}
