<?php

namespace Tests\Feature\Auth;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_a_bearer_token(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secret-password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'customer@example.com',
            'password' => 'secret-password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'token_type',
                    'user' => ['id', 'name', 'email'],
                ],
            ]);

        $plainToken = $response->json('data.access_token');

        $this->assertIsString($plainToken);
        $this->assertDatabaseHas('api_tokens', [
            'user_id' => $user->id,
            'token' => hash('sha256', $plainToken),
        ]);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secret-password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'customer@example.com',
            'password' => 'wrong-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('api_tokens', 0);
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_bearer_token_authenticates_api_requests(): void
    {
        Route::middleware('auth.token')->get(
            '/api/authenticated-user-test',
            fn (Request $request) => ['id' => $request->user()?->getKey()],
        );

        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secret-password',
        ]);

        $token = $this->postJson('/api/login', [
            'email' => 'customer@example.com',
            'password' => 'secret-password',
        ])->json('data.access_token');

        $this->withToken($token)
            ->getJson('/api/authenticated-user-test')
            ->assertOk()
            ->assertJson(['id' => $user->id]);

        $this->assertNotNull(ApiToken::query()->first()?->last_used_at);
    }

    public function test_bearer_token_is_required_for_protected_api_requests(): void
    {
        Route::middleware('auth.token')->get(
            '/api/protected-user-test',
            fn (Request $request) => ['id' => $request->user()?->getKey()],
        );

        $this->getJson('/api/protected-user-test')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    }
}
