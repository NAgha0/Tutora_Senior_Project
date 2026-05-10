<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\TutoringSession;
use App\Models\TutorXpLog;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorGamificationTest extends TestCase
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

    public function test_tutor_profile_auto_creates_on_first_xp_update(): void
    {
        $tutor = $this->makeTutorUser();
        $this->assertDatabaseMissing('tutor_profiles', ['user_id' => $tutor->id]);

        app(GamificationService::class)->rewardAvailabilitySlots($tutor, 1);

        $this->assertDatabaseHas('tutor_profiles', [
            'user_id' => $tutor->id,
            'xp' => 2,
            'level' => 1,
        ]);
    }

    public function test_ensure_tutor_profile_returns_null_for_plain_student(): void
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

        $this->assertNull(app(GamificationService::class)->ensureTutorProfile($student));
    }

    public function test_non_tutor_student_does_not_receive_xp_records(): void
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

        app(GamificationService::class)->rewardAvailabilitySlots($student, 5);

        $this->assertDatabaseMissing('tutor_profiles', ['user_id' => $student->id]);
        $this->assertSame(0, TutorXpLog::query()->where('user_id', $student->id)->count());
    }

    public function test_xp_penalty_never_reduces_total_below_zero(): void
    {
        $tutor = $this->makeTutorUser();
        $svc = app(GamificationService::class);

        $svc->rewardAvailabilitySlots($tutor, 1);
        $tutor->refresh();
        $this->assertSame(2, $tutor->tutorProfile->xp);

        $session = new TutoringSession;
        $session->id = 999001;
        $session->exists = true;

        $svc->penalizeCancellation($tutor, $session);
        $tutor->refresh();
        $this->assertSame(0, $tutor->tutorProfile->xp);

        $svc->penalizeCancellation($tutor, $session);
        $tutor->refresh();
        $this->assertSame(0, $tutor->tutorProfile->xp);
    }

    public function test_xp_log_entry_created_on_reward(): void
    {
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->rewardAvailabilitySlots($tutor, 2);

        $this->assertSame(1, TutorXpLog::query()->where('user_id', $tutor->id)->count());
        $this->assertDatabaseHas('tutor_xp_logs', [
            'user_id' => $tutor->id,
            'xp_change' => 4,
            'action' => GamificationService::ACTION_AVAILABILITY_SLOTS,
        ]);
    }
}
