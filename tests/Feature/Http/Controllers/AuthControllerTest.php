<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_open_login_and_registration_forms(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Login')
            ->assertSee('name="remember"', false)
            ->assertSeeText('Remember me')
            ->assertSee('href="'.route('register').'"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSeeText('Create account')
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_guest_is_redirected_to_login_from_tasks(): void
    {
        $this->get(route('tasks.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_registration_creates_a_hashed_password_and_logs_user_in(): void
    {
        $this->post(route('register'), [
            'name' => 'Ada Student',
            'email' => 'ada@example.com',
            'password' => 'safe-password',
            'password_confirmation' => 'safe-password',
        ])->assertRedirect(route('tasks.index'));

        $user = User::where('email', 'ada@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('safe-password', $user->password);
        $this->assertTrue(Hash::check('safe-password', $user->password));
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->from(route('register'))
            ->post(route('register'), [
                'name' => 'Another Ada',
                'email' => 'ada@example.com',
                'password' => 'safe-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_user_can_log_in_with_the_correct_password(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com']);

        $this->post(route('login'), [
            'email' => 'login@example.com',
            'password' => 'password',
        ])->assertRedirect(route('tasks.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_be_remembered_when_logging_in(): void
    {
        $user = User::factory()->create([
            'email' => 'remember@example.com',
            'remember_token' => null,
        ]);

        $this->post(route('login'), [
            'email' => 'remember@example.com',
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect(route('tasks.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_wrong_password_returns_login_error_without_authenticating(): void
    {
        User::factory()->create(['email' => 'login@example.com']);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'login@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Wrong email or password.']);

        $this->assertGuest();
    }

    public function test_logout_ends_session_and_protected_tasks_require_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('Hi, '.$user->name)
            ->assertSeeText('Logout')
            ->assertSee('action="'.route('logout').'"', false);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('tasks.index'))
            ->assertRedirect(route('login'));
    }
}
