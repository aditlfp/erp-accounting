<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\UserLoginSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => \Database\Factories\UserFactory::testPassword(),
            'device_key' => 'device-alpha',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('user_login_sessions', [
            'user_id' => $user->id,
            'device_key' => 'device-alpha',
            'is_active' => true,
        ]);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => \Database\Factories\UserFactory::testPassword('invalid'),
            'device_key' => 'device-alpha',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_not_login_from_another_device_when_an_active_session_exists(): void
    {
        $user = User::factory()->create();

        UserLoginSession::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'session_id' => 'existing-session',
            'device_key' => 'device-alpha',
            'login_at' => now(),
            'last_seen_at' => now(),
            'user_agent' => 'Browser A',
            'is_active' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => \Database\Factories\UserFactory::testPassword(),
            'device_key' => 'device-beta',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Akun ini sedang aktif di device lain. Logout terlebih dahulu dari device sebelumnya.',
        ]);
        $this->assertGuest();
    }

    public function test_users_can_login_again_from_the_same_device_key(): void
    {
        $user = User::factory()->create();

        UserLoginSession::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'session_id' => 'existing-session',
            'device_key' => 'device-alpha',
            'login_at' => now(),
            'last_seen_at' => now(),
            'user_agent' => 'Browser A',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => \Database\Factories\UserFactory::testPassword(),
            'device_key' => 'device-alpha',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('user_login_sessions', [
            'session_id' => 'existing-session',
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('user_login_sessions', [
            'user_id' => $user->id,
            'device_key' => 'device-alpha',
            'is_active' => true,
        ]);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        session(['device_key' => 'device-alpha']);

        UserLoginSession::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'session_id' => session()->getId(),
            'device_key' => 'device-alpha',
            'login_at' => now(),
            'last_seen_at' => now(),
            'user_agent' => 'Browser A',
            'is_active' => true,
        ]);

        $response = $this->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
        $this->assertDatabaseHas('user_login_sessions', [
            'user_id' => $user->id,
            'device_key' => 'device-alpha',
            'is_active' => false,
        ]);
    }
}
