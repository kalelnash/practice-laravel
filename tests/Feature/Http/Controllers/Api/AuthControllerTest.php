<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_credentials_return_a_sanctum_token(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com']);

        $response = $this->postJson(route('api.login'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', $user->email);

        $this->assertIsString($response->json('token'));
        $this->assertNotSame('', $response->json('token'));
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_invalid_credentials_return_422_without_issuing_a_token(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com']);

        $this->postJson(route('api.login'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_token_can_read_current_user_and_logout_revokes_it(): void
    {
        $user = User::factory()->create();
        $newToken = $user->createToken('auth-controller-test');
        $tokenId = $newToken->accessToken->getKey();

        $this->withToken($newToken->plainTextToken)
            ->getJson(route('api.me'))
            ->assertOk()
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('email', $user->email);

        $this->withToken($newToken->plainTextToken)
            ->postJson(route('api.logout'))
            ->assertNoContent();

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);

        $this->app['auth']->forgetGuards();

        $this->withToken($newToken->plainTextToken)
            ->getJson(route('api.me'))
            ->assertUnauthorized();
    }

    public function test_sixth_login_attempt_within_a_minute_returns_429(): void
    {
        $credentials = [
            'email' => 'missing@example.com',
            'password' => 'wrong-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('api.login'), $credentials)->assertUnprocessable();
        }

        $this->postJson(route('api.login'), $credentials)->assertTooManyRequests();
    }
}
