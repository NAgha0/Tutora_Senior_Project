<?php

namespace Tests\Unit;
use Tests\TestCase;
use App\Models\TutorProfile;
use App\Models\User;
use App\Models\TutoringSession;

class NoShowTest extends TestCase
{
    public function test_no_show_cases()
    {
        $tutor = User::factory()->create();
        $profile = TutorProfile::factory()->create([
            'user_id' => $tutor->id,
            'xp' => 100,
        ]);

        $session = TutoringSession::factory()->create([
            'tutor_user_id' => $tutor->id,
            'starts_at' => now()->subMinutes(10),
            'status' => 'scheduled',
        ]);

        $student = User::factory()->create();

        $this->actingAs($student);

        // CASE 1: Valid No-Show
        $response1 = $this->post(route('sessions.no-show', $session), [
            'reported_user_id' => $tutor->id,
        ]);

        if (now()->gt($session->starts_at->addMinutes(5))) {
            $this->assertDatabaseHas('tutor_profiles', [
                'user_id' => $tutor->id,
                'xp' => 80,
            ]);

            $this->assertDatabaseHas('tutoring_sessions', [
                'id' => $session->id,
                'status' => 'no_show',
            ]);

            $response1->assertRedirect();
        } else {
            $response1->assertSessionHas('error');
        }

        // CASE 2: Too Early
        $session->update([
            'starts_at' => now()->addMinutes(10),
        ]);

        $response2 = $this->post(route('sessions.no-show', $session), [
            'reported_user_id' => $tutor->id,
        ]);

        if (now()->lt($session->starts_at->addMinutes(5))) {
            $response2->assertSessionHas('error');
        } else {
            $this->assertDatabaseHas('tutoring_sessions', [
                'id' => $session->id,
                'status' => 'no_show',
            ]);
        }
    }
}