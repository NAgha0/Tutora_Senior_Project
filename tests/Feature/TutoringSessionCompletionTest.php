<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Models\TutorXpLog;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TutoringSessionCompletionTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourseWithTutor(): array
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

        return [$course->fresh(), $tutor->fresh(), $student->fresh()];
    }

    private function makeTutoringRequest(Course $course, User $tutor, User $student): TutoringRequest
    {
        /** @var TutoringRequest $request */
        $request = TutoringRequest::query()->create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'preferred_time' => Carbon::now('Asia/Beirut'),
            'session_mode' => 'online',
            'message' => null,
            'status' => TutoringRequest::STATUS_SCHEDULED,
        ]);

        return $request;
    }

    public function test_past_scheduled_session_becomes_completed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-04-08 07:00:00', 'Asia/Beirut'));

        [$course, $tutor, $student] = $this->makeCourseWithTutor();
        $request = $this->makeTutoringRequest($course, $tutor, $student);

        $session = TutoringSession::query()->create([
            'tutoring_request_id' => $request->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'session_mode' => 'online',
            'status' => TutoringSession::STATUS_SCHEDULED,
            'starts_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(60),
            'ends_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(30),
            'meeting_link' => null,
            'location' => null,
            'description' => null,
        ]);

        $processed = app(GamificationService::class)->processDueCompletedSessions();
        $this->assertSame(1, $processed);

        $session->refresh();
        $this->assertSame(TutoringSession::STATUS_COMPLETED, $session->status);
        $this->assertNotNull($session->completed_at);
    }

    public function test_future_scheduled_session_remains_scheduled(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-04-08 07:00:00', 'Asia/Beirut'));

        [$course, $tutor, $student] = $this->makeCourseWithTutor();
        $request = $this->makeTutoringRequest($course, $tutor, $student);

        $session = TutoringSession::query()->create([
            'tutoring_request_id' => $request->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'session_mode' => 'online',
            'status' => TutoringSession::STATUS_SCHEDULED,
            'starts_at' => Carbon::now('Asia/Beirut')->copy()->addMinutes(30),
            'ends_at' => Carbon::now('Asia/Beirut')->copy()->addMinutes(60),
            'meeting_link' => null,
            'location' => null,
            'description' => null,
        ]);

        $processed = app(GamificationService::class)->processDueCompletedSessions();
        $this->assertSame(0, $processed);

        $session->refresh();
        $this->assertSame(TutoringSession::STATUS_SCHEDULED, $session->status);
        $this->assertNull($session->completed_at);
    }

    public function test_cancelled_session_does_not_become_completed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-04-08 07:00:00', 'Asia/Beirut'));

        [$course, $tutor, $student] = $this->makeCourseWithTutor();
        $request = $this->makeTutoringRequest($course, $tutor, $student);

        $session = TutoringSession::query()->create([
            'tutoring_request_id' => $request->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'session_mode' => 'online',
            'status' => TutoringSession::STATUS_CANCELLED,
            'starts_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(60),
            'ends_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(30),
            'meeting_link' => null,
            'location' => null,
            'description' => null,
        ]);

        $processed = app(GamificationService::class)->processDueCompletedSessions();
        $this->assertSame(0, $processed);

        $session->refresh();
        $this->assertSame(TutoringSession::STATUS_CANCELLED, $session->status);
        $this->assertNull($session->completed_at);
    }

    public function test_rewards_are_processed_only_once(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-04-08 07:00:00', 'Asia/Beirut'));

        [$course, $tutor, $student] = $this->makeCourseWithTutor();
        $request = $this->makeTutoringRequest($course, $tutor, $student);

        $session = TutoringSession::query()->create([
            'tutoring_request_id' => $request->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'session_mode' => 'online',
            'status' => TutoringSession::STATUS_SCHEDULED,
            'starts_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(60),
            'ends_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(30),
            'meeting_link' => null,
            'location' => null,
            'description' => null,
        ]);

        app(GamificationService::class)->processDueCompletedSessions();
        app(GamificationService::class)->processDueCompletedSessions();

        $this->assertSame(1, TutorXpLog::query()
            ->where('user_id', $tutor->id)
            ->where('action', GamificationService::ACTION_SESSION_COMPLETED)
            ->where('source_type', TutoringSession::class)
            ->where('source_id', $session->id)
            ->count());
    }

    public function test_evaluations_become_available_only_after_completion(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-04-08 07:00:00', 'Asia/Beirut'));

        [$course, $tutor, $student] = $this->makeCourseWithTutor();
        $request = $this->makeTutoringRequest($course, $tutor, $student);

        TutoringSession::query()->create([
            'tutoring_request_id' => $request->id,
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'session_mode' => 'online',
            'status' => TutoringSession::STATUS_SCHEDULED,
            'starts_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(60),
            'ends_at' => Carbon::now('Asia/Beirut')->copy()->subMinutes(30),
            'meeting_link' => null,
            'location' => null,
            'description' => null,
        ]);

        $respBefore = $this->actingAs($student)->get(route('student.tutor-evaluations.index'));
        $respBefore->assertOk();
        $respBefore->assertDontSee($course->code);

        app(GamificationService::class)->processDueCompletedSessions();

        $respAfter = $this->actingAs($student)->get(route('student.tutor-evaluations.index'));
        $respAfter->assertOk();
        $respAfter->assertSee($course->code);
    }
}

