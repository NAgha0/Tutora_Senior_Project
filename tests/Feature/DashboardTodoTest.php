<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\DashboardTodo;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTodoTest extends TestCase
{
    use RefreshDatabase;

    private function makeTutorUser(): User
    {
        $suffix = uniqid();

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
            'title' => 'Intro '.$suffix,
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

    public function test_tutor_can_create_and_update_dashboard_todo(): void
    {
        $tutor = $this->makeTutorUser();

        $this->actingAs($tutor);

        $response = $this->post(route('dashboard.todos.store'), [
            'title' => 'Grade lab reports',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('dashboard_todos', [
            'user_id' => $tutor->id,
            'title' => 'Grade lab reports',
            'status' => DashboardTodo::STATUS_TODO,
        ]);

        $todo = DashboardTodo::query()->where('user_id', $tutor->id)->firstOrFail();

        $patch = $this->patch(route('dashboard.todos.update', $todo), [
            'status' => DashboardTodo::STATUS_IN_PROGRESS,
        ]);

        $patch->assertRedirect();
        $this->assertDatabaseHas('dashboard_todos', [
            'id' => $todo->id,
            'status' => DashboardTodo::STATUS_IN_PROGRESS,
        ]);

        $this->patch(route('dashboard.todos.update', $todo), [
            'title' => 'Grade lab reports (updated)',
        ])->assertRedirect();

        $this->assertDatabaseHas('dashboard_todos', [
            'id' => $todo->id,
            'title' => 'Grade lab reports (updated)',
        ]);
    }

    public function test_plain_student_can_create_dashboard_todo(): void
    {
        $student = User::query()->create([
            'ndu_no' => 'NDU-S-'.uniqid(),
            'name' => 'Student',
            'father_name' => 'F',
            'last_name' => 'S',
            'username' => 'st'.uniqid(),
            'email' => 'stu'.uniqid().'@test.local',
            'role' => User::ROLE_STUDENT,
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($student);

        $this->post(route('dashboard.todos.store'), [
            'title' => 'Nope',
        ])->assertRedirect();

        $this->assertDatabaseHas('dashboard_todos', [
            'user_id' => $student->id,
            'title' => 'Nope',
            'status' => DashboardTodo::STATUS_TODO,
        ]);
    }

    public function test_user_cannot_update_another_users_todo(): void
    {
        $tutorA = $this->makeTutorUser();
        $tutorB = $this->makeTutorUser();

        $todo = DashboardTodo::query()->create([
            'user_id' => $tutorA->id,
            'title' => 'Private',
            'status' => DashboardTodo::STATUS_TODO,
            'sort_order' => 0,
        ]);

        $this->actingAs($tutorB);

        $this->patch(route('dashboard.todos.update', $todo), [
            'status' => DashboardTodo::STATUS_COMPLETED,
        ])->assertForbidden();
    }
}
