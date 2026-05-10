<?php

namespace Tests\Feature;

use App\Models\CourseTutor;
use App\Models\TutorAvailability;
use App\Models\TutoringRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class TutoringRequestWorkflowTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    /**
     * @return array{tutor: User, student: User, course: \App\Models\Course, slot: string}
     */
    private function makeApprovedTutorStudentCourseAndFutureSlot(): array
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();

        $tutor = $this->makeStudentUser();
        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        $slotDate = '2026-05-10';
        TutorAvailability::query()->create([
            'tutor_user_id' => $tutor->id,
            'type' => 'specific',
            'available_date' => $slotDate,
            'day_of_week' => null,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        $slot = $slotDate.' 10:00:00';

        $student = $this->makeStudentUser();

        return [
            'tutor' => $tutor->fresh(),
            'student' => $student,
            'course' => $course->fresh(),
            'slot' => $slot,
        ];
    }

    public function test_student_can_submit_request_for_valid_slot_and_tutor_can_accept(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        $data = $this->makeApprovedTutorStudentCourseAndFutureSlot();

        $store = $this->actingAs($data['student'])
            ->from(route('student.courses.tutorSchedule', [$data['course'], $data['tutor']]))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $data['course']->id,
                'tutor_user_id' => $data['tutor']->id,
                'preferred_time' => $data['slot'],
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => 'Need help',
            ]);

        $store->assertRedirect(route('student.tutoringRequests.index'));

        $request = TutoringRequest::query()->firstOrFail();
        $this->assertSame(TutoringRequest::STATUS_PENDING, $request->status);

        $accept = $this->actingAs($data['tutor'])
            ->from(route('tutor.requests.index'))
            ->post(route('tutor.requests.accept', $request));

        $accept->assertRedirect();
        $request->refresh();
        $this->assertSame(TutoringRequest::STATUS_ACCEPTED, $request->status);
        $this->assertTrue($request->tutoringSession()->exists());

        Carbon::setTestNow();
    }

    public function test_tutor_can_reject_pending_request(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        $data = $this->makeApprovedTutorStudentCourseAndFutureSlot();

        $this->actingAs($data['student'])
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $data['course']->id,
                'tutor_user_id' => $data['tutor']->id,
                'preferred_time' => $data['slot'],
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $request = TutoringRequest::query()->firstOrFail();

        $reject = $this->actingAs($data['tutor'])
            ->from(route('tutor.requests.index'))
            ->post(route('tutor.requests.reject', $request));

        $reject->assertRedirect();
        $request->refresh();
        $this->assertSame(TutoringRequest::STATUS_REJECTED, $request->status);

        Carbon::setTestNow();
    }

    public function test_student_cannot_request_tutoring_from_themselves(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $tutor = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        TutorAvailability::query()->create([
            'tutor_user_id' => $tutor->id,
            'type' => 'specific',
            'available_date' => '2026-05-10',
            'day_of_week' => null,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        $response = $this->actingAs($tutor)
            ->from(route('student.courses.tutorSchedule', [$course, $tutor]))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $course->id,
                'tutor_user_id' => $tutor->id,
                'preferred_time' => '2026-05-10 10:00:00',
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $response->assertRedirect();
        // Validated before the generic self-tutor check: approved tutors cannot request tutoring
        // for a course they already tutor.
        $response->assertSessionHasErrors('course_id');

        Carbon::setTestNow();
    }

    public function test_student_cannot_target_themselves_as_tutor_when_not_assigned(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        [, , , $course] = $this->makeFacultyDepartmentChairAndCourse();
        $student = $this->makeStudentUser();

        $response = $this->actingAs($student)
            ->from(route('student.courses.index'))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $course->id,
                'tutor_user_id' => $student->id,
                'preferred_time' => '2026-05-10 10:00:00',
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('tutor_user_id');

        Carbon::setTestNow();
    }

    public function test_request_fails_when_tutor_not_approved_for_course(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        [, , , $course] = $this->makeFacultyDepartmentChairAndCourse();
        $notTutor = $this->makeStudentUser();
        $student = $this->makeStudentUser();

        TutorAvailability::query()->create([
            'tutor_user_id' => $notTutor->id,
            'type' => 'specific',
            'available_date' => '2026-05-10',
            'day_of_week' => null,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        $response = $this->actingAs($student)
            ->from(route('student.courses.index'))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $course->id,
                'tutor_user_id' => $notTutor->id,
                'preferred_time' => '2026-05-10 10:00:00',
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('tutor_user_id');

        Carbon::setTestNow();
    }

    public function test_third_pending_request_same_tutor_course_is_blocked(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        $data = $this->makeApprovedTutorStudentCourseAndFutureSlot();

        $this->actingAs($data['student'])
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $data['course']->id,
                'tutor_user_id' => $data['tutor']->id,
                'preferred_time' => $data['slot'],
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $second = $this->actingAs($data['student'])
            ->from(route('student.tutoringRequests.index'))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $data['course']->id,
                'tutor_user_id' => $data['tutor']->id,
                'preferred_time' => '2026-05-10 11:00:00',
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $second->assertRedirect(route('student.tutoringRequests.index'));
        $second->assertSessionHasNoErrors();

        $third = $this->actingAs($data['student'])
            ->from(route('student.tutoringRequests.index'))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $data['course']->id,
                'tutor_user_id' => $data['tutor']->id,
                'preferred_time' => '2026-05-10 11:30:00',
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $this->assertSame(2, TutoringRequest::query()->count());

        $third->assertRedirect();
        $third->assertSessionHasErrors('tutor_user_id');

        Carbon::setTestNow();
    }

    public function test_session_mode_must_match_tutor_teaching_mode(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $tutor = $this->makeStudentUser();
        $student = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_ONLINE_ONLY,
        ]);

        TutorAvailability::query()->create([
            'tutor_user_id' => $tutor->id,
            'type' => 'specific',
            'available_date' => '2026-05-10',
            'day_of_week' => null,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        $response = $this->actingAs($student)
            ->from(route('student.courses.tutorSchedule', [$course, $tutor]))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $course->id,
                'tutor_user_id' => $tutor->id,
                'preferred_time' => '2026-05-10 10:00:00',
                'session_mode' => TutoringRequest::SESSION_IN_PERSON,
                'message' => null,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('session_mode');

        Carbon::setTestNow();
    }

    public function test_accepted_booking_at_slot_prevents_another_request_at_that_time(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-01 09:00:00', config('app.timezone')));

        $data = $this->makeApprovedTutorStudentCourseAndFutureSlot();
        $otherStudent = $this->makeStudentUser();

        TutoringRequest::query()->create([
            'student_user_id' => $data['student']->id,
            'tutor_user_id' => $data['tutor']->id,
            'course_id' => $data['course']->id,
            'preferred_time' => $data['slot'],
            'session_mode' => TutoringRequest::SESSION_ONLINE,
            'message' => null,
            'status' => TutoringRequest::STATUS_ACCEPTED,
        ]);

        $response = $this->actingAs($otherStudent)
            ->from(route('student.courses.tutorSchedule', [$data['course'], $data['tutor']]))
            ->post(route('student.tutoringRequests.store'), [
                'course_id' => $data['course']->id,
                'tutor_user_id' => $data['tutor']->id,
                'preferred_time' => $data['slot'],
                'session_mode' => TutoringRequest::SESSION_ONLINE,
                'message' => null,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('preferred_time');

        Carbon::setTestNow();
    }
}
