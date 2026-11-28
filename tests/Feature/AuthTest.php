<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_user_role(): void
    {
        $this->post('/register', [
            'name' => 'Тестовий Курсант',
            'email' => 'cadet@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect('/cabinet');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'cadet@example.com', 'role' => 'user']);
        $this->assertNotSame('secret123', User::first()->password);
    }

    public function test_registration_validates_input(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '123',
            'password_confirmation' => '321',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_user_can_login_and_open_cabinet(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/cabinet');

        $this->get('/cabinet')->assertOk()->assertSee($user->email);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_cabinet_to_login(): void
    {
        $this->get('/cabinet')->assertRedirect('/login');
    }
}
