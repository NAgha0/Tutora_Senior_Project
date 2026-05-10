<?php

namespace Tests\Feature;

use App\Models\CourseAssignment;
use App\Models\CourseAssignmentSubmission;
use App\Models\CourseMaterial;
use App\Models\CourseTutor;
use App\Models\TutoringRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class TutorCourseContentWorkflowTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    /**
     * @return array{tutor: \App\Models\User, student: \App\Models\User, course: \App\Models\Course}
     */
    private function makeLinkedTutorStudentAndCourse(): array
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

        return [
            'tutor' => $tutor->fresh(),
            'student' => $student->fresh(),
            'course' => $course->fresh(),
        ];
    }

    public function test_tutor_can_publish_material_and_student_sees_it_in_workspace(): void
    {
        Storage::fake('public');

        $ctx = $this->makeLinkedTutorStudentAndCourse();
        $file = $this->fakeUploadedFile('notes.pdf');

        $response = $this->actingAs($ctx['tutor'])
            ->from(route('tutor.workspace.courses.materials.index', $ctx['course']))
            ->post(route('tutor.workspace.courses.materials.store', $ctx['course']), [
                'title' => 'Week 1 Notes',
                'description' => 'Summary',
                'attachment' => $file,
            ]);

        $response->assertRedirect(route('tutor.workspace.courses.materials.index', $ctx['course']));

        $material = CourseMaterial::query()->firstOrFail();
        $this->assertSame('Week 1 Notes', $material->title);
        $this->assertNotNull($material->attachment_path);

        $page = $this->actingAs($ctx['student'])
            ->get(route('student.workspace.courses.show', $ctx['course']));

        $page->assertOk();
        $page->assertSee('Week 1 Notes');
    }

    public function test_tutor_can_create_assignment_and_student_can_submit_text_answer(): void
    {
        Storage::fake('public');

        $ctx = $this->makeLinkedTutorStudentAndCourse();
        $file = $this->fakeUploadedFile('worksheet.pdf');

        $create = $this->actingAs($ctx['tutor'])
            ->from(route('tutor.workspace.courses.assignments.index', $ctx['course']))
            ->post(route('tutor.workspace.courses.assignments.store', $ctx['course']), [
                'title' => 'Problem Set 1',
                'instructions' => 'Solve all problems.',
                'due_date' => null,
                'marks' => 10,
                'attachment' => $file,
            ]);

        $create->assertRedirect(route('tutor.workspace.courses.assignments.index', $ctx['course']));

        $assignment = CourseAssignment::query()->firstOrFail();

        $submit = $this->actingAs($ctx['student'])
            ->from(route('student.workspace.courses.show', $ctx['course']))
            ->post(route('student.workspace.assignments.submit', $assignment), [
                'submission_text' => 'Here is my complete solution.',
            ]);

        $submit->assertRedirect(route('student.workspace.courses.show', $ctx['course']));
        $submit->assertSessionHas('success');

        $this->assertDatabaseHas('course_assignment_submissions', [
            'course_assignment_id' => $assignment->id,
            'student_user_id' => $ctx['student']->id,
        ]);
    }

    public function test_unrelated_student_cannot_submit_assignment(): void
    {
        Storage::fake('public');

        $ctx = $this->makeLinkedTutorStudentAndCourse();
        $intruder = $this->makeStudentUser();

        $this->actingAs($ctx['tutor'])
            ->post(route('tutor.workspace.courses.assignments.store', $ctx['course']), [
                'title' => 'Private Task',
                'instructions' => 'Do work',
                'attachment' => $this->fakeUploadedFile('a.pdf'),
            ]);

        $assignment = CourseAssignment::query()->firstOrFail();

        $this->actingAs($intruder)
            ->post(route('student.workspace.assignments.submit', $assignment), [
                'submission_text' => 'Trying to submit',
            ])
            ->assertForbidden();
    }

    public function test_student_cannot_submit_same_assignment_twice(): void
    {
        Storage::fake('public');

        $ctx = $this->makeLinkedTutorStudentAndCourse();

        $this->actingAs($ctx['tutor'])
            ->post(route('tutor.workspace.courses.assignments.store', $ctx['course']), [
                'title' => 'Single Submit Task',
                'instructions' => 'Submit once.',
                'due_date' => null,
                'marks' => 10,
                'attachment' => $this->fakeUploadedFile('spec.pdf'),
            ]);

        $assignment = CourseAssignment::query()->firstOrFail();

        $first = $this->actingAs($ctx['student'])
            ->from(route('student.workspace.courses.show', $ctx['course']))
            ->post(route('student.workspace.assignments.submit', $assignment), [
                'submission_text' => 'First and only.',
            ]);

        $first->assertRedirect(route('student.workspace.courses.show', $ctx['course']));
        $first->assertSessionHas('success');

        $second = $this->actingAs($ctx['student'])
            ->from(route('student.workspace.courses.show', $ctx['course']))
            ->post(route('student.workspace.assignments.submit', $assignment), [
                'submission_text' => 'Trying again.',
            ]);

        $second->assertRedirect(route('student.workspace.courses.show', $ctx['course']));
        $second->assertSessionHasErrors('assignment');

        $this->assertSame(1, CourseAssignmentSubmission::query()
            ->where('course_assignment_id', $assignment->id)
            ->where('student_user_id', $ctx['student']->id)
            ->count());
    }

    public function test_chair_cannot_create_course_materials_via_tutor_routes(): void
    {
        Storage::fake('public');

        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();

        $this->actingAs($chair)
            ->post(route('tutor.workspace.courses.materials.store', $course), [
                'title' => 'X',
                'attachment' => $this->fakeUploadedFile('x.pdf'),
            ])
            ->assertForbidden();
    }
}
