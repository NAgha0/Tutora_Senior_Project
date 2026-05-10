<?php

namespace Tests\Feature;

use App\Models\CourseAssignment;
use App\Models\CourseAssignmentSubmission;
use App\Models\CourseTutor;
use App\Models\Course;
use App\Models\TutoringRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class AssignmentGradingWorkflowTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    /**
     * @return array{tutor: \App\Models\User, student: \App\Models\User, course: \App\Models\Course, assignment: CourseAssignment, submission: CourseAssignmentSubmission}
     */
    private function makeSubmittedAssignment(): array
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

        Storage::fake('public');

        $this->actingAs($tutor)
            ->post(route('tutor.workspace.courses.assignments.store', $course), [
                'title' => 'Gradable Task',
                'instructions' => 'Complete all parts.',
                'due_date' => null,
                'marks' => 10,
                'attachment' => $this->fakeUploadedFile('task.pdf'),
            ]);

        $assignment = CourseAssignment::query()->firstOrFail();

        $this->actingAs($student)
            ->post(route('student.workspace.assignments.submit', $assignment), [
                'submission_text' => 'My answer for grading.',
            ]);

        $submission = CourseAssignmentSubmission::query()
            ->where('course_assignment_id', $assignment->id)
            ->where('student_user_id', $student->id)
            ->firstOrFail();

        return [
            'tutor' => $tutor->fresh(),
            'student' => $student->fresh(),
            'course' => $course->fresh(),
            'assignment' => $assignment->fresh(),
            'submission' => $submission->fresh(),
        ];
    }

    private function gradeSubmissionRoute(User $student, Course $course, CourseAssignmentSubmission $submission): string
    {
        return route('tutor.workspace.students.courses.submissions.update', [$student, $course, $submission]);
    }

    public function test_tutor_can_grade_submission_and_student_sees_score_and_feedback(): void
    {
        $ctx = $this->makeSubmittedAssignment();

        $response = $this->actingAs($ctx['tutor'])
            ->from($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']))
            ->patch($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']), [
                'feedback' => 'Strong work on section A.',
                'score' => 8,
            ]);

        $response->assertRedirect(route('tutor.workspace.students.show', [$ctx['student'], $ctx['course']]));
        $response->assertSessionHas('success');

        $ctx['submission']->refresh();
        $this->assertSame(CourseAssignmentSubmission::STATUS_GRADED, $ctx['submission']->status);
        $this->assertEquals(8.0, (float) $ctx['submission']->score);
        $this->assertSame('Strong work on section A.', $ctx['submission']->feedback);
        $this->assertNotNull($ctx['submission']->reviewed_at);
        $this->assertSame($ctx['tutor']->id, (int) $ctx['submission']->reviewed_by_user_id);

        $page = $this->actingAs($ctx['student'])
            ->get(route('student.workspace.courses.show', $ctx['course']));

        $page->assertOk();
        $page->assertSee('Score:', false);
        $page->assertSee('Strong work on section A.', false);
    }

    public function test_student_cannot_grade_submission_via_tutor_route(): void
    {
        $ctx = $this->makeSubmittedAssignment();

        $this->actingAs($ctx['student'])
            ->patch($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']), [
                'feedback' => 'Hacked',
                'score' => 10,
            ])
            ->assertForbidden();

        $ctx['submission']->refresh();
        $this->assertNotSame(CourseAssignmentSubmission::STATUS_GRADED, $ctx['submission']->status);
    }

    public function test_other_tutor_without_student_link_cannot_grade(): void
    {
        $ctx = $this->makeSubmittedAssignment();

        $chairUserId = $ctx['course']->department()->value('chair_user_id');
        $this->assertNotNull($chairUserId);

        $otherTutor = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $ctx['course']->id,
            'tutor_user_id' => $otherTutor->id,
            'approved_by_user_id' => $chairUserId,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        $this->actingAs($otherTutor)
            ->patch($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']), [
                'feedback' => 'Wrong tutor',
                'score' => 10,
            ])
            ->assertForbidden();

        $ctx['submission']->refresh();
        $this->assertNull($ctx['submission']->score);
    }

    public function test_other_tutor_linked_to_student_cannot_grade_assignment_they_did_not_create(): void
    {
        $ctx = $this->makeSubmittedAssignment();

        $chairUserId = $ctx['course']->department()->value('chair_user_id');
        $this->assertNotNull($chairUserId);

        $otherTutor = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $ctx['course']->id,
            'tutor_user_id' => $otherTutor->id,
            'approved_by_user_id' => $chairUserId,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        TutoringRequest::query()->create([
            'student_user_id' => $ctx['student']->id,
            'tutor_user_id' => $otherTutor->id,
            'course_id' => $ctx['course']->id,
            'preferred_time' => now()->addDays(2),
            'session_mode' => TutoringRequest::SESSION_ONLINE,
            'message' => null,
            'status' => TutoringRequest::STATUS_ACCEPTED,
        ]);

        $this->actingAs($otherTutor)
            ->patch($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']), [
                'feedback' => 'Not my assignment',
                'score' => 10,
            ])
            ->assertForbidden();

        $ctx['submission']->refresh();
        $this->assertNull($ctx['submission']->score);
    }

    public function test_tutor_can_update_grade_after_initial_review(): void
    {
        $ctx = $this->makeSubmittedAssignment();

        $this->actingAs($ctx['tutor'])
            ->patch($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']), [
                'feedback' => 'First pass.',
                'score' => 6,
            ]);

        $response = $this->actingAs($ctx['tutor'])
            ->patch($this->gradeSubmissionRoute($ctx['student'], $ctx['course'], $ctx['submission']), [
                'feedback' => 'Adjusted after re-read.',
                'score' => 9.5,
            ]);

        $response->assertRedirect(route('tutor.workspace.students.show', [$ctx['student'], $ctx['course']]));

        $ctx['submission']->refresh();
        $this->assertEquals(9.5, (float) $ctx['submission']->score);
        $this->assertSame('Adjusted after re-read.', $ctx['submission']->feedback);
        $this->assertSame(CourseAssignmentSubmission::STATUS_GRADED, $ctx['submission']->status);

        $page = $this->actingAs($ctx['student'])
            ->get(route('student.workspace.courses.show', $ctx['course']));

        $page->assertOk();
        $page->assertSee('Adjusted after re-read.', false);
    }
}
