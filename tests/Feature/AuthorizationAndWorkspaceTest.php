<?php

namespace Tests\Feature;

use App\Models\CourseTutor;
use App\Models\TutoringRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class AuthorizationAndWorkspaceTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    public function test_student_cannot_access_chair_dashboard(): void
    {
        $student = $this->makeStudentUser();

        $this->actingAs($student)
            ->get(route('chair.dashboard'))
            ->assertForbidden();
    }

    public function test_chair_cannot_open_course_outside_their_department(): void
    {
        [, , $chairA, $courseA] = $this->makeFacultyDepartmentChairAndCourse();
        [, , , $courseB] = $this->makeFacultyDepartmentChairAndCourse();

        $this->actingAs($chairA)
            ->get(route('chair.courses.show', $courseB))
            ->assertForbidden();

        $this->actingAs($chairA)
            ->get(route('chair.courses.index'))
            ->assertOk();
        $this->actingAs($chairA)
            ->get(route('chair.courses.show', $courseA))
            ->assertOk();
    }

    public function test_non_tutor_student_cannot_access_tutor_dashboard(): void
    {
        $student = $this->makeStudentUser();

        $this->actingAs($student)
            ->get(route('tutor.dashboard'))
            ->assertForbidden();
    }

    public function test_student_workspace_course_requires_active_tutoring_relationship(): void
    {
        [, , , $course] = $this->makeFacultyDepartmentChairAndCourse();
        $student = $this->makeStudentUser();

        $this->actingAs($student)
            ->get(route('student.workspace.courses.show', $course))
            ->assertForbidden();
    }

    public function test_chat_is_blocked_when_tutoring_request_is_only_pending(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $tutor = $this->makeStudentUser();
        $student = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        TutoringRequest::query()->create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'preferred_time' => now()->addDay(),
            'session_mode' => TutoringRequest::SESSION_ONLINE,
            'message' => null,
            'status' => TutoringRequest::STATUS_PENDING,
        ]);

        $this->actingAs($student)
            ->get(route('student.workspace.tutors.chat.show', $tutor))
            ->assertForbidden();
    }

    public function test_chat_is_available_for_accepted_tutoring_request(): void
    {
        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $tutor = $this->makeStudentUser();
        $student = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        TutoringRequest::query()->create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'preferred_time' => now()->addDay(),
            'session_mode' => TutoringRequest::SESSION_ONLINE,
            'message' => null,
            'status' => TutoringRequest::STATUS_ACCEPTED,
        ]);

        $this->actingAs($student)
            ->get(route('student.workspace.tutors.chat.show', $tutor))
            ->assertOk();
    }
}
