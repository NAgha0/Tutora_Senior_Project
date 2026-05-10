<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\StudentCourseGrade;
use App\Models\TutoringRequest;
use App\Models\TutorProfile;
use App\Models\TutorXpLog;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StudentCourseGradeGamificationTest extends TestCase
{
    use RefreshDatabase;

    private function seedCourseWithTutorAndStudent(): array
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

        TutoringRequest::query()->create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'preferred_time' => Carbon::now('Asia/Beirut'),
            'session_mode' => 'online',
            'message' => null,
            'status' => TutoringRequest::STATUS_ACCEPTED,
        ]);

        return [$course->fresh(), $student->fresh()];
    }

    public function test_student_grade_update_does_not_create_gamification_rows(): void
    {
        [$course, $student] = $this->seedCourseWithTutorAndStudent();

        $this->withoutMiddleware(ValidateCsrfToken::class);

        $response = $this->actingAs($student)->put(
            route('student.workspace.courses.grades.update', $course),
            [
                'exam_1_score' => '72',
                'exam_2_score' => null,
                'midterm_score' => null,
                'final_letter_grade' => 'B+',
            ]
        );

        $response->assertRedirect(route('student.workspace.courses.show', $course));

        $this->assertDatabaseHas('student_course_grades', [
            'student_user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        $this->assertDatabaseMissing('tutor_profiles', ['user_id' => $student->id]);
        $this->assertSame(0, TutorXpLog::query()->where('user_id', $student->id)->count());
        $this->assertSame(0, TutorProfile::query()->where('user_id', $student->id)->count());
    }
}
