<?php

namespace Tests\Feature\SaleSchedules;

use App\Models\Product;
use App\Models\SaleSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleScheduleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_schedules_require_authentication(): void
    {
        $this->getJson('/api/sale-schedules')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_sale_schedules_can_be_paginated_with_products(): void
    {
        $product = Product::factory()->create([
            'product_name' => 'Wireless Mouse Pro',
        ]);
        SaleSchedule::factory()->count(2)->create();
        $saleSchedule = SaleSchedule::factory()->create([
            'sale_schedule_name' => 'Newest Sale',
        ]);
        $saleSchedule->products()->attach($product);

        $this->withToken($this->createToken())
            ->getJson('/api/sale-schedules?limit=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('data.0.sale_schedule_name', 'Newest Sale')
            ->assertJsonPath('data.0.products.0.id', $product->id)
            ->assertJsonPath('data.0.products.0.product_name', 'Wireless Mouse Pro')
            ->assertJsonMissingPath('data.0.products.0.product_code');
    }

    public function test_sale_schedule_can_be_created_with_products(): void
    {
        $keyboard = Product::factory()->create([
            'product_name' => 'Mechanical Keyboard',
        ]);
        $mouse = Product::factory()->create([
            'product_name' => 'Wireless Mouse',
        ]);

        $response = $this->withToken($this->createToken())
            ->postJson('/api/sale-schedules', [
                'sale_schedule_name' => 'Launch Sale',
                'discount_in_percent' => 20,
                'start_at' => '2026-07-07T00:00:00Z',
                'end_at' => '2026-07-14T23:59:59Z',
                'products' => [$keyboard->id, $mouse->id],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.sale_schedule_name', 'Launch Sale')
            ->assertJsonPath('data.discount_in_percent', 20)
            ->assertJsonPath('data.products.0.id', $keyboard->id)
            ->assertJsonPath('data.products.0.product_name', 'Mechanical Keyboard')
            ->assertJsonMissingPath('data.products.0.product_code');

        $this->assertSame(
            $response->json('data.created_at'),
            $response->json('data.updated_at'),
        );

        $saleScheduleId = $response->json('data.id');

        $this->assertDatabaseHas('sale_schedules', [
            'id' => $saleScheduleId,
            'sale_schedule_name' => 'Launch Sale',
            'discount_in_percent' => 20,
        ]);
        $this->assertDatabaseHas('sale_schedule_products', [
            'sale_schedule_id' => $saleScheduleId,
            'product_id' => $keyboard->id,
        ]);
        $this->assertDatabaseHas('sale_schedule_products', [
            'sale_schedule_id' => $saleScheduleId,
            'product_id' => $mouse->id,
        ]);
    }

    public function test_sale_schedule_can_be_shown(): void
    {
        $product = Product::factory()->create([
            'product_name' => 'Portable SSD',
        ]);
        $saleSchedule = SaleSchedule::factory()->create([
            'sale_schedule_name' => 'Storage Sale',
            'discount_in_percent' => 15,
        ]);
        $saleSchedule->products()->attach($product);

        $this->withToken($this->createToken())
            ->getJson('/api/sale-schedules/'.$saleSchedule->id)
            ->assertOk()
            ->assertJsonPath('data.id', $saleSchedule->id)
            ->assertJsonPath('data.sale_schedule_name', 'Storage Sale')
            ->assertJsonPath('data.discount_in_percent', 15)
            ->assertJsonPath('data.products.0.id', $product->id)
            ->assertJsonPath('data.products.0.product_name', 'Portable SSD')
            ->assertJsonMissingPath('data.products.0.product_code');
    }

    public function test_missing_sale_schedule_returns_clean_not_found_message(): void
    {
        $this->withToken($this->createToken())
            ->getJson('/api/sale-schedules/999999')
            ->assertNotFound()
            ->assertExactJson([
                'message' => 'Sale schedule not found.',
            ]);
    }

    public function test_sale_schedule_products_must_exist(): void
    {
        $this->withToken($this->createToken())
            ->postJson('/api/sale-schedules', [
                'sale_schedule_name' => null,
                'discount_in_percent' => 20,
                'start_at' => '2026-07-07T00:00:00Z',
                'end_at' => '2026-07-14T23:59:59Z',
                'products' => [999999],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['products.0']);
    }

    private function createToken(): string
    {
        $plainToken = 'test-token-'.str()->random(16);
        $user = User::factory()->create();

        $user->apiTokens()->create([
            'token' => hash('sha256', $plainToken),
        ]);

        return $plainToken;
    }
}
