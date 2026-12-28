<?php

namespace Tests\Feature\Auth;

use App\Models\UserLoginSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => \Database\Factories\UserFactory::testPassword(),
            'password_confirmation' => \Database\Factories\UserFactory::testPassword(),
            'device_key' => 'device-alpha',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('user_login_sessions', [
            'device_key' => 'device-alpha',
            'is_active' => true,
        ]);
    }
}
