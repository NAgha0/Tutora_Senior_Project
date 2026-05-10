<?php

namespace Tests\Feature;

use App\Models\CourseTutor;
use App\Models\TutorApplication;
use App\Models\TutorRequest;
use App\Models\Transcript;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class TutorApplicationWorkflowTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    public function test_student_with_transcript_can_submit_application_when_tutor_request_is_active(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($applicant)
            ->from(route('student.tutorOpenings.index'))
            ->post(route('student.tutorOpenings.apply', $tutorRequest), [
                'message' => 'I would like to tutor this course.',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tutor_applications', [
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
            'status' => TutorApplication::STATUS_PENDING,
        ]);
    }

    public function test_inactive_tutor_request_blocks_new_application(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'B',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => false,
        ]);

        $response = $this->actingAs($applicant)
            ->from(route('student.tutorOpenings.index'))
            ->post(route('student.tutorOpenings.apply', $tutorRequest), []);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('tutor_applications', [
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
        ]);
    }

    public function test_duplicate_pending_application_is_blocked(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => true,
        ]);

        TutorApplication::query()->create([
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
            'message' => null,
            'status' => TutorApplication::STATUS_PENDING,
        ]);

        $response = $this->actingAs($applicant)
            ->from(route('student.tutorOpenings.index'))
            ->post(route('student.tutorOpenings.apply', $tutorRequest), []);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertSame(1, TutorApplication::query()
            ->where('tutor_request_id', $tutorRequest->id)
            ->where('student_user_id', $applicant->id)
            ->count());
    }

    public function test_student_already_approved_as_tutor_cannot_apply_again(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $applicant->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($applicant)
            ->from(route('student.tutorOpenings.index'))
            ->post(route('student.tutorOpenings.apply', $tutorRequest), []);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('tutor_applications', [
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
        ]);
    }

    public function test_chair_can_approve_application_and_student_becomes_course_tutor(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => true,
        ]);

        $application = TutorApplication::query()->create([
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
            'message' => null,
            'status' => TutorApplication::STATUS_PENDING,
        ]);

        $response = $this->actingAs($chair)
            ->from(route('chair.tutorApplications.departmentIndex'))
            ->post(route('chair.tutorApplications.approve', $application));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $application->refresh();
        $this->assertSame(TutorApplication::STATUS_APPROVED, $application->status);

        $this->assertDatabaseHas('course_tutors', [
            'course_id' => $course->id,
            'tutor_user_id' => $applicant->id,
        ]);

        $this->assertTrue($applicant->fresh()->isTutor());
    }

    public function test_chair_can_reject_pending_application(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => true,
        ]);

        $application = TutorApplication::query()->create([
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
            'message' => null,
            'status' => TutorApplication::STATUS_PENDING,
        ]);

        $response = $this->actingAs($chair)
            ->from(route('chair.tutorApplications.departmentIndex'))
            ->post(route('chair.tutorApplications.reject', $application));

        $response->assertRedirect();
        $application->refresh();
        $this->assertSame(TutorApplication::STATUS_REJECTED, $application->status);
    }

    public function test_chair_cannot_approve_application_for_course_outside_their_department(): void
    {
        [, , $chairA, $courseA] = $this->makeFacultyDepartmentChairAndCourse();
        [, , $chairB, $courseB] = $this->makeFacultyDepartmentChairAndCourse();

        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $courseB->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $courseB->id,
            'requested_by_user_id' => $chairB->id,
            'is_active' => true,
        ]);

        $application = TutorApplication::query()->create([
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
            'message' => null,
            'status' => TutorApplication::STATUS_PENDING,
        ]);

        $response = $this->actingAs($chairA)
            ->post(route('chair.tutorApplications.approve', $application));

        $response->assertForbidden();
        $application->refresh();
        $this->assertSame(TutorApplication::STATUS_PENDING, $application->status);
    }

    public function test_after_approval_course_with_tutor_is_visible_on_student_course_catalog(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $applicant = $this->makeStudentUser();

        Transcript::query()->create([
            'student_user_id' => $applicant->id,
            'course_id' => $course->id,
            'sem' => 'Fall',
            'course_credits' => 3,
            'course_grade' => 'A',
            'year' => 2025,
        ]);

        $tutorRequest = TutorRequest::query()->create([
            'course_id' => $course->id,
            'requested_by_user_id' => $chair->id,
            'is_active' => true,
        ]);

        $application = TutorApplication::query()->create([
            'tutor_request_id' => $tutorRequest->id,
            'student_user_id' => $applicant->id,
            'message' => null,
            'status' => TutorApplication::STATUS_PENDING,
        ]);

        $this->actingAs($chair)
            ->post(route('chair.tutorApplications.approve', $application));

        $browser = $this->makeStudentUser();
        $resp = $this->actingAs($browser)->get(route('student.courses.index'));
        $resp->assertOk();
        $resp->assertSee($course->code);
    }
}
