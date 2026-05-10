<?php

namespace Tests\Support;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\TutoringRequest;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Minimal faculty / department / course / user setup for feature tests.
 * Matches patterns used in existing tests (manual User::query()->create).
 */
trait AcademicFixtures
{
    protected function uniqueSuffix(): string
    {
        return substr(str_replace('-', '', uniqid('', true)), -8);
    }

    /**
     * @return array{0: Faculty, 1: Department, 2: User, 3: Course}
     */
    protected function makeFacultyDepartmentChairAndCourse(): array
    {
        $suffix = $this->uniqueSuffix();

        $chair = User::query()->create([
            'ndu_no' => 'NDU-CH-'.$suffix,
            'name' => 'Chair',
            'father_name' => 'F',
            'last_name' => 'C',
            'username' => 'ch'.$suffix,
            'email' => 'chair'.$suffix.'@test.local',
            'role' => User::ROLE_CHAIR,
            'password' => bcrypt('password'),
        ]);

        $faculty = Faculty::query()->create([
            'code' => 'F'.$suffix,
            'name' => 'Faculty '.$suffix,
        ]);

        $department = Department::query()->create([
            'faculty_id' => $faculty->id,
            'chair_user_id' => $chair->id,
            'name' => 'Dept '.$suffix,
        ]);

        $course = Course::query()->create([
            'department_id' => $department->id,
            'code' => 'CS'.$suffix,
            'title' => 'Course '.$suffix,
            'credits' => 3,
        ]);

        return [$faculty->fresh(), $department->fresh(), $chair->fresh(), $course->fresh()];
    }

    /**
     * Department chair, course, approved tutor, and student with accepted tutoring (workspace) access.
     *
     * @return array{chair: User, course: Course, tutor: User, student: User}
     */
    protected function makeChairCourseWithTutorStudentWorkspace(): array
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
            'chair' => $chair->fresh(),
            'course' => $course->fresh(),
            'tutor' => $tutor->fresh(),
            'student' => $student->fresh(),
        ];
    }

    protected function makeStudentUser(array $overrides = []): User
    {
        $suffix = $this->uniqueSuffix();

        return User::query()->create(array_merge([
            'ndu_no' => 'NDU-ST-'.$suffix,
            'name' => 'Student',
            'father_name' => 'F',
            'last_name' => 'S',
            'username' => 'st'.$suffix,
            'email' => 'student'.$suffix.'@test.local',
            'role' => User::ROLE_STUDENT,
            'password' => bcrypt('password'),
        ], $overrides));
    }

    protected function makeChairUser(array $overrides = []): User
    {
        $suffix = $this->uniqueSuffix();

        return User::query()->create(array_merge([
            'ndu_no' => 'NDU-CH-'.$suffix,
            'name' => 'Chair',
            'father_name' => 'F',
            'last_name' => 'C',
            'username' => 'ch'.$suffix,
            'email' => 'chair'.$suffix.'@test.local',
            'role' => User::ROLE_CHAIR,
            'password' => bcrypt('password'),
        ], $overrides));
    }

    protected function fakeUploadedFile(string $name = 'doc.pdf'): \Illuminate\Http\UploadedFile
    {
        return \Illuminate\Http\UploadedFile::fake()->createWithContent(
            $name,
            Str::random(32)
        );
    }
}
