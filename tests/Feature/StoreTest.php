<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Support\Str;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_fetch_their_paginated_stores(): void
    {
        $user = User::factory()->create();
        Store::factory()->count(3)->for($user)->sequence(
            ['store_name' => 'First Store'],
            ['store_name' => 'Second Store'],
            ['store_name' => 'Third Store'],
        )->create();

        Store::factory()->create();

        $this->withToken($this->tokenFor($user))
            ->getJson('/api/stores?limit=2&page=1')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 3);
    }

    public function test_store_index_validates_pagination_query_parameters(): void
    {
        $user = User::factory()->create();

        $this->withToken($this->tokenFor($user))
            ->getJson('/api/stores?limit=101&page=0')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['limit', 'page']);
    }

    public function test_user_can_fetch_a_store_they_own(): void
    {
        $user = User::factory()->create();
        $store = Store::factory()->for($user)->create([
            'store_name' => 'Owned Store',
        ]);

        $this->withToken($this->tokenFor($user))
            ->getJson("/api/stores/{$store->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $store->id)
            ->assertJsonPath('data.store_name', 'Owned Store');
    }

    public function test_user_cannot_fetch_another_users_store(): void
    {
        $user = User::factory()->create();
        $store = Store::factory()->create();

        $this->withToken($this->tokenFor($user))
            ->getJson("/api/stores/{$store->id}")
            ->assertNotFound()
            ->assertJson(function (AssertableJson $json): void {
                $json
                    ->where('message', 'Store not found.')
                    ->missing('exception')
                    ->missing('file')
                    ->missing('line');
            });
    }

    public function test_stores_require_authentication(): void
    {
        $this->getJson('/api/stores')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    private function tokenFor(User $user): string
    {
        $plainToken = Str::random(64);

        ApiToken::query()->create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plainToken),
        ]);

        return $plainToken;
    }
}
