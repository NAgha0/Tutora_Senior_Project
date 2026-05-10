<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\TutoringRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class DashboardMessageActivityTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    public function test_tutor_dashboard_activity_includes_incoming_student_message(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();
        $course = $ctx['course'];
        $tutor = $ctx['tutor'];
        $student = $ctx['student'];

        Message::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'student_user_id' => $student->id,
            'sender_user_id' => $student->id,
            'body' => 'Hello from student',
            'message_type' => 'text',
        ]);

        $this->actingAs($tutor)
            ->get(route('tutor.dashboard'))
            ->assertOk()
            ->assertViewHas('data', function (array $data): bool {
                return collect($data['activityFeed'] ?? [])
                    ->contains(fn (array $row): bool => ($row['type'] ?? '') === 'message'
                        && str_contains((string) ($row['title'] ?? ''), 'sent you a message'));
            });
    }

    public function test_student_dashboard_activity_includes_incoming_tutor_message(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();
        $course = $ctx['course'];
        $tutor = $ctx['tutor'];
        $student = $ctx['student'];

        Message::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'student_user_id' => $student->id,
            'sender_user_id' => $tutor->id,
            'body' => 'Hello from tutor',
            'message_type' => 'text',
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertViewHas('data', function (array $data): bool {
                return collect($data['activityFeed'] ?? [])
                    ->contains(fn (array $row): bool => ($row['type'] ?? '') === 'message'
                        && str_contains((string) ($row['title'] ?? ''), 'sent you a message'));
            });
    }

    public function test_student_dashboard_activity_includes_accepted_tutoring_request(): void
    {
        $ctx = $this->makeChairCourseWithTutorStudentWorkspace();
        $course = $ctx['course'];
        $tutor = $ctx['tutor'];
        $student = $ctx['student'];

        TutoringRequest::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'student_user_id' => $student->id,
            'preferred_time' => now()->addDay()->toDateTimeString(),
            'session_mode' => TutoringRequest::SESSION_ONLINE,
            'status' => TutoringRequest::STATUS_ACCEPTED,
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertViewHas('data', function (array $data): bool {
                return collect($data['activityFeed'] ?? [])
                    ->contains(fn (array $row): bool => ($row['type'] ?? '') === 'request'
                        && str_contains((string) ($row['title'] ?? ''), 'accepted your tutoring request'));
            });
    }
}
