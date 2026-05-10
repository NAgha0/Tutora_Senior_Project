<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\StudentCourseGrade;
use App\Models\TutoringRequest;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class StudentCourseGradeSubmissionAndVisibilityTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    private function putGrades(User $student, Course $course, array $payload): \Illuminate\Testing\TestResponse
    {
        return $this->actingAs($student)->put(
            route('student.workspace.courses.grades.update', $course),
            $payload
        );
    }

    public function test_student_with_workspace_access_can_save_and_update_own_exam_grades(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $response = $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => '55',
            'exam_2_score' => '70',
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $response->assertRedirect(route('student.workspace.courses.show', $ctx['course']));

        $this->assertDatabaseHas('student_course_grades', [
            'student_user_id' => $ctx['student']->id,
            'course_id' => $ctx['course']->id,
        ]);

        $grade = StudentCourseGrade::query()
            ->where('student_user_id', $ctx['student']->id)
            ->where('course_id', $ctx['course']->id)
            ->firstOrFail();

        $this->assertEquals(55.0, (float) $grade->exam_1_score);
        $this->assertEquals(70.0, (float) $grade->exam_2_score);
        $this->assertEquals(15.0, (float) $grade->progression_percentage);
        $this->assertSame(StudentCourseGrade::PROGRESSION_EXAM_PAIR, $grade->progression_source);

        $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => '55',
            'exam_2_score' => '80',
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $grade->refresh();
        $this->assertEquals(80.0, (float) $grade->exam_2_score);
        $this->assertEquals(25.0, (float) $grade->progression_percentage);
    }

    public function test_student_without_workspace_access_cannot_save_grades(): void
    {
        [, , , $course] = $this->makeFacultyDepartmentChairAndCourse();
        $stranger = $this->makeStudentUser();

        $this->putGrades($stranger, $course, [
            'exam_1_score' => '90',
            'exam_2_score' => null,
            'midterm_score' => null,
            'final_letter_grade' => 'A',
        ])->assertForbidden();

        $this->assertDatabaseMissing('student_course_grades', [
            'student_user_id' => $stranger->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_chair_cannot_save_grades_via_student_route(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $this->actingAs($ctx['chair'])
            ->put(route('student.workspace.courses.grades.update', $ctx['course']), [
                'exam_1_score' => '99',
                'exam_2_score' => null,
                'midterm_score' => null,
                'final_letter_grade' => 'A',
            ])
            ->assertForbidden();
    }

    public function test_validation_rejects_exam_track_and_midterm_together(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $response = $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => '60',
            'exam_2_score' => null,
            'midterm_score' => '50',
            'final_letter_grade' => null,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('grade');
    }

    public function test_validation_requires_at_least_one_grade_field(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $response = $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => null,
            'exam_2_score' => null,
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('grade');
    }

    public function test_validation_rejects_invalid_final_letter(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $response = $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => null,
            'exam_2_score' => null,
            'midterm_score' => null,
            'final_letter_grade' => 'A++',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('final_letter_grade');
    }

    public function test_second_student_on_same_course_only_updates_own_grade_row(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $studentB = $this->makeStudentUser();
        TutoringRequest::query()->create([
            'student_user_id' => $studentB->id,
            'tutor_user_id' => $ctx['tutor']->id,
            'course_id' => $ctx['course']->id,
            'preferred_time' => now()->addDays(2),
            'session_mode' => TutoringRequest::SESSION_ONLINE,
            'message' => null,
            'status' => TutoringRequest::STATUS_ACCEPTED,
        ]);

        $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => '41.50',
            'exam_2_score' => '55',
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $this->putGrades($studentB, $ctx['course'], [
            'exam_1_score' => '88',
            'exam_2_score' => '90',
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $rowA = StudentCourseGrade::query()
            ->where('student_user_id', $ctx['student']->id)
            ->where('course_id', $ctx['course']->id)
            ->firstOrFail();

        $this->assertEquals(41.5, (float) $rowA->exam_1_score);

        $this->assertDatabaseHas('student_course_grades', [
            'student_user_id' => $studentB->id,
            'course_id' => $ctx['course']->id,
        ]);

        $pageB = $this->actingAs($studentB)
            ->get(route('student.workspace.courses.show', $ctx['course']));

        $pageB->assertOk();
        $pageB->assertDontSee('41.50');
    }

    public function test_tutor_with_assigned_relationship_sees_student_grades_and_progression(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => '55',
            'exam_2_score' => '70',
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $response = $this->actingAs($ctx['tutor'])
            ->get(route('tutor.workspace.students.show', [$ctx['student'], $ctx['course']]));

        $response->assertOk();
        $response->assertSee('55', false);
        $response->assertSee('70', false);
        $response->assertSee('Progression', false);
        $response->assertSee('based on exams', false);
    }

    public function test_tutor_without_relationship_to_student_cannot_access_student_workspace(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $otherTutor = $this->makeStudentUser();
        CourseTutor::query()->create([
            'course_id' => $ctx['course']->id,
            'tutor_user_id' => $otherTutor->id,
            'approved_by_user_id' => $ctx['chair']->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        $this->actingAs($otherTutor)
            ->get(route('tutor.workspace.students.show', [$ctx['student'], $ctx['course']]))
            ->assertForbidden();
    }

    public function test_chair_sees_course_progression_and_analytics_aggregate_but_not_raw_exam_scores(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $secretExam = '88.901';

        $this->putGrades($ctx['student'], $ctx['course'], [
            'exam_1_score' => $secretExam,
            'exam_2_score' => '90',
            'midterm_score' => null,
            'final_letter_grade' => null,
        ]);

        $coursePage = $this->actingAs($ctx['chair'])
            ->get(route('chair.gradeAnalytics.course', $ctx['course']));

        $coursePage->assertOk();
        $coursePage->assertSee('Average progression', false);
        $coursePage->assertSee('Aggregated analytics only', false);
        $coursePage->assertDontSee($secretExam);

        $indexPage = $this->actingAs($ctx['chair'])
            ->get(route('chair.gradeAnalytics.index'));

        $indexPage->assertOk();
        $indexPage->assertSee('Average progression', false);
        $indexPage->assertSee('Individual numeric scores are not shown', false);
        $indexPage->assertDontSee($secretExam);
    }

    public function test_chair_from_other_department_cannot_view_course_grade_analytics(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();
        [, , $otherChair] = $this->makeFacultyDepartmentChairAndCourse();

        $this->actingAs($otherChair)
            ->get(route('chair.gradeAnalytics.course', $ctx['course']))
            ->assertForbidden();
    }

    public function test_plain_student_cannot_access_chair_grade_analytics(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();

        $this->actingAs($ctx['student'])
            ->get(route('chair.gradeAnalytics.index'))
            ->assertForbidden();
    }
}
