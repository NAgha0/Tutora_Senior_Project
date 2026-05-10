<?php

namespace Tests\Unit;

use App\Models\TutoringRequest;
use Tests\TestCase;

class TutoringRequestAcceptance extends TestCase
{
    public function test_tutoring_request_cases()
    {
        $request = TutoringRequest::factory()->create([
            'status' => 'pending',
        ]);

        $this->actingAs($request->tutor);

        // CASE 1: Valid (Pending Request)
        $response1 = $this->post(route('tutor.requests.accept', $request));

        if ($request->status === 'pending') {
            $this->assertDatabaseHas('tutoring_requests', [
                'id' => $request->id,
                'status' => 'accepted',
            ]);

            $this->assertDatabaseHas('tutoring_sessions', [
                'student_user_id' => $request->student_user_id,
                'tutor_user_id' => $request->tutor_user_id,
            ]);

            $response1->assertRedirect();
        } else {
            $response1->assertSessionHas('error');
        }

        // CASE 2: Invalid (Already Accepted)
        $request->update(['status' => 'accepted']);

        $response2 = $this->post(route('tutor.requests.accept', $request));

        if ($request->status !== 'pending') {
            $response2->assertSessionHas('error');
        } else {
            $this->assertDatabaseHas('tutoring_requests', [
                'id' => $request->id,
                'status' => 'accepted',
            ]);
        }
    }
}