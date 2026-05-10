<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\TutorBadge;
use App\Models\TutorEvaluation;
use App\Models\User;
use App\Services\BadgeService;
use App\Services\GamificationService;
use Database\Seeders\BadgeSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TutorBadgeTest extends TestCase
{
    use RefreshDatabase;

    private function makeTutorUser(): User
    {
        $suffix = substr(str_replace('-', '', uniqid('', true)), -8);

        $faculty = Faculty::query()->create([
            'code' => 'F'.$suffix,
            'name' => 'Faculty '.$suffix,
        ]);

        $department = Department::query()->create([
            'faculty_id' => $faculty->id,
            'chair_user_id' => null,
            'name' => 'Dept '.$suffix,
        ]);

        $course = Course::query()->create([
            'department_id' => $department->id,
            'code' => 'CS'.$suffix,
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

    private function makeStudent(): User
    {
        return User::query()->create([
            'ndu_no' => 'NDU-S-'.uniqid(),
            'name' => 'Student',
            'father_name' => 'F',
            'last_name' => 'S',
            'username' => 'st'.uniqid(),
            'email' => 'student'.uniqid().'@test.local',
            'role' => User::ROLE_STUDENT,
            'password' => bcrypt('password'),
        ]);
    }

    public function test_badge_awarded_when_criteria_met(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->ensureTutorProfile($tutor);

        $profile = $tutor->tutorProfile;
        $this->assertNotNull($profile);
        $profile->completed_sessions_count = 1;
        $profile->save();

        app(BadgeService::class)->evaluateForTutor($tutor->fresh());

        $badge = Badge::query()->where('slug', BadgeService::SLUG_FIRST_SESSION)->first();
        $this->assertNotNull($badge);
        $this->assertDatabaseHas('tutor_badges', [
            'user_id' => $tutor->id,
            'badge_id' => $badge->id,
        ]);
    }

    public function test_badge_not_awarded_twice(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->ensureTutorProfile($tutor);

        $profile = $tutor->tutorProfile;
        $profile->completed_sessions_count = 1;
        $profile->save();

        $svc = app(BadgeService::class);
        $svc->evaluateForTutor($tutor->fresh());
        $svc->evaluateForTutor($tutor->fresh());

        $this->assertSame(1, TutorBadge::query()->where('user_id', $tutor->id)->count());
    }

    public function test_featured_badge_limit_three(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();
        $badges = Badge::query()->active()->orderBy('id')->take(4)->get();
        $this->assertGreaterThanOrEqual(4, $badges->count());

        foreach ($badges as $badge) {
            TutorBadge::query()->create([
                'user_id' => $tutor->id,
                'badge_id' => $badge->id,
                'awarded_at' => now(),
                'is_featured' => false,
            ]);
        }

        $rows = TutorBadge::query()->where('user_id', $tutor->id)->orderBy('id')->get();
        $svc = app(BadgeService::class);

        $svc->setFeatured($rows[0], $tutor, true);
        $svc->setFeatured($rows[1], $tutor, true);
        $svc->setFeatured($rows[2], $tutor, true);

        $this->expectException(ValidationException::class);
        $svc->setFeatured($rows[3], $tutor, true);
    }

    public function test_top_rated_requires_five_evaluations_and_average(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();
        $course = Course::query()->first();

        app(GamificationService::class)->ensureTutorProfile($tutor);

        $svc = app(BadgeService::class);

        for ($i = 0; $i < 4; $i++) {
            $student = $this->makeStudent();
            TutorEvaluation::query()->create([
                'student_user_id' => $student->id,
                'tutor_user_id' => $tutor->id,
                'course_id' => $course->id,
                'knowledge_rating' => 5,
                'clarity_rating' => 5,
                'helpfulness_rating' => 5,
                'communication_rating' => 5,
                'punctuality_rating' => 5,
                'method_rating' => 5,
                'professionalism_rating' => 5,
                'preparedness_rating' => 5,
                'satisfaction_rating' => 5,
                'comment' => null,
            ]);
        }

        $svc->evaluateForTutor($tutor->fresh());
        $this->assertDatabaseMissing('tutor_badges', [
            'user_id' => $tutor->id,
            'badge_id' => Badge::query()->where('slug', BadgeService::SLUG_TOP_RATED)->value('id'),
        ]);

        $student = $this->makeStudent();
        TutorEvaluation::query()->create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'knowledge_rating' => 5,
            'clarity_rating' => 5,
            'helpfulness_rating' => 5,
            'communication_rating' => 5,
            'punctuality_rating' => 5,
            'method_rating' => 5,
            'professionalism_rating' => 5,
            'preparedness_rating' => 5,
            'satisfaction_rating' => 5,
            'comment' => null,
        ]);

        $svc->evaluateForTutor($tutor->fresh());
        $this->assertDatabaseHas('tutor_badges', [
            'user_id' => $tutor->id,
            'badge_id' => Badge::query()->where('slug', BadgeService::SLUG_TOP_RATED)->value('id'),
        ]);
    }

    public function test_reliable_tutor_requires_sessions_and_low_cancellations(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();
        app(GamificationService::class)->ensureTutorProfile($tutor);

        $profile = $tutor->tutorProfile;
        $profile->completed_sessions_count = 15;
        $profile->cancelled_sessions_count = 3;
        $profile->save();

        app(BadgeService::class)->evaluateForTutor($tutor->fresh());

        $this->assertDatabaseMissing('tutor_badges', [
            'user_id' => $tutor->id,
            'badge_id' => Badge::query()->where('slug', BadgeService::SLUG_RELIABLE_TUTOR)->value('id'),
        ]);

        $profile->cancelled_sessions_count = 2;
        $profile->save();

        app(BadgeService::class)->evaluateForTutor($tutor->fresh());

        $this->assertDatabaseHas('tutor_badges', [
            'user_id' => $tutor->id,
            'badge_id' => Badge::query()->where('slug', BadgeService::SLUG_RELIABLE_TUTOR)->value('id'),
        ]);
    }

    public function test_build_profile_preview_empty_for_non_tutor(): void
    {
        $this->seed(BadgeSeeder::class);
        $student = $this->makeStudent();

        $preview = app(BadgeService::class)->buildProfilePreview($student);

        $this->assertTrue($preview['items']->isEmpty());
        $this->assertSame(0, $preview['earned_count']);
        $this->assertGreaterThan(0, $preview['catalog_count']);
    }

    public function test_non_tutor_cannot_access_awards_management(): void
    {
        $student = $this->makeStudent();

        $response = $this->actingAs($student)->get(route('profile.awards'));

        $response->assertRedirect(route('profile.show'));
    }

    public function test_tutor_can_access_awards_page(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();

        $response = $this->actingAs($tutor)->get(route('profile.awards'));

        $response->assertOk();
    }

    public function test_tutor_cannot_toggle_another_users_badge(): void
    {
        $this->seed(BadgeSeeder::class);
        $tutor = $this->makeTutorUser();
        $other = $this->makeTutorUser();

        $badge = Badge::query()->first();
        $tb = TutorBadge::query()->create([
            'user_id' => $other->id,
            'badge_id' => $badge->id,
            'awarded_at' => now(),
            'is_featured' => false,
        ]);

        $this->withoutMiddleware(ValidateCsrfToken::class);

        $response = $this->actingAs($tutor)->post(route('profile.awards.feature', $tb), [
            'featured' => '1',
        ]);

        $response->assertForbidden();
    }
}
