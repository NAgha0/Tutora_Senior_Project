<?php

namespace Tests\Feature;

use App\Models\CourseTutor;
use App\Models\TutorAvailability;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\AcademicFixtures;
use Tests\TestCase;

class TutorAvailabilityConflictTest extends TestCase
{
    use AcademicFixtures;
    use RefreshDatabase;

    public function test_non_overlapping_specific_availability_can_be_created(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 08:00:00', config('app.timezone')));

        [, , $chair, $course] = $this->makeFacultyDepartmentChairAndCourse();
        $tutor = $this->makeStudentUser();

        CourseTutor::query()->create([
            'course_id' => $course->id,
            'tutor_user_id' => $tutor->id,
            'approved_by_user_id' => $chair->id,
            'approved_at' => now(),
            'teaching_mode' => CourseTutor::TEACHING_HYBRID,
        ]);

        $response = $this->actingAs($tutor)
            ->from(route('tutor.availability.index'))
            ->post(route('tutor.availability.store'), [
                'type' => 'specific',
                'available_date' => '2026-06-15',
                'start_time' => '10:00',
                'end_time' => '11:00',
            ]);

        $response->assertRedirect(route('tutor.availability.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('tutor_availabilities', [
            'tutor_user_id' => $tutor->id,
            'type' => 'specific',
            'available_date' => '2026-06-15',
            'start_time' => '10:00',
        ]);

        Carbon::setTestNow();
    }

    public function test_overlapping_specific_availability_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 08:00:00', config('app.timezone')));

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
            'available_date' => '2026-06-15',
            'day_of_week' => null,
            'start_time' => '10:00',
            'end_time' => '12:00',
        ]);

        $response = $this->actingAs($tutor)
            ->from(route('tutor.availability.index'))
            ->post(route('tutor.availability.store'), [
                'type' => 'specific',
                'available_date' => '2026-06-15',
                'start_time' => '11:00',
                'end_time' => '13:00',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('start_time');
        $this->assertSame(1, TutorAvailability::query()->where('tutor_user_id', $tutor->id)->count());

        Carbon::setTestNow();
    }
}
