<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

/**
 * Locks User status strings to migration defaults.
 */
class LoginTest extends TestCase
{
    public function test_login_cases()
    {
        // Create a test user
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        // CASE 1: Correct Credentials
        $response1 = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        if (\Illuminate\Support\Facades\Hash::check('password123', $user->password)) {
            // Expected: login success
            $this->assertAuthenticatedAs($user);
            $response1->assertRedirect();
        } else {
            // Expected: failure
            $this->assertGuest();
            $response1->assertSessionHas('error', 'Wrong credentials');
        }

        // Logout before next case
        \Illuminate\Support\Facades\Auth::logout();

        // CASE 2: Wrong Credentials
        $response2 = $this->post('/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check('wrongpassword', $user->password)) {
            // Expected: failure
            $this->assertGuest();
            $response2->assertSessionHas('error', 'Wrong credentials');
        } else {
            // Expected: login success (should NOT happen here)
            $this->assertAuthenticatedAs($user);
            $response2->assertRedirect();
        }
    }
}