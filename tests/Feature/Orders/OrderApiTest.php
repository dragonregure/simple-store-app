<?php

namespace Tests\Feature\Orders;

use App\Models\Order;
use App\Models\Product;
use App\Models\SaleSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_require_authentication(): void
    {
        $this->getJson('/api/orders')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_orders_can_be_paginated_for_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->createOrderFor($user, 'order-key-1', 'ORD-TEST-001');
        $this->createOrderFor($user, 'order-key-2', 'ORD-TEST-002');
        $this->createOrderFor($user, 'order-key-3', 'ORD-TEST-003');
        $this->createOrderFor($otherUser, 'order-key-4', 'ORD-TEST-004');

        $this->withToken($this->createToken($user))
            ->getJson('/api/orders?limit=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('data.0.user_id', $user->id)
            ->assertJsonPath('data.0.order_number', 'ORD-TEST-003');
    }

    public function test_order_can_be_created_and_reduces_product_quantity(): void
    {
        $user = User::factory()->create();
        $keyboard = Product::factory()->create([
            'product_code' => 'PRD-KEYBOARD',
            'price' => 150000,
            'quantity' => 10,
        ]);
        $mouse = Product::factory()->create([
            'product_code' => 'PRD-MOUSE',
            'price' => 75000,
            'quantity' => 5,
        ]);

        $response = $this->withToken($this->createToken($user))
            ->postJson('/api/orders', [
                'idempotency_key' => 'checkout-create-order-1',
                'products' => [
                    ['product_id' => $keyboard->id, 'quantity' => 2],
                    ['product_id' => $mouse->id, 'quantity' => 3],
                ],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.idempotency_key', 'checkout-create-order-1')
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.total', 525000)
            ->assertJsonPath('data.products.0.applied_price', 150000)
            ->assertJsonPath('data.products.0.quantity', 2)
            ->assertJsonPath('data.products.1.applied_price', 75000)
            ->assertJsonPath('data.products.1.quantity', 3);

        $orderId = $response->json('data.id');

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'idempotency_key' => 'checkout-create-order-1',
            'user_id' => $user->id,
            'total' => 525000,
        ]);
        $this->assertDatabaseHas('order_products', [
            'order_id' => $orderId,
            'product_id' => $keyboard->id,
            'applied_price' => 150000,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('order_products', [
            'order_id' => $orderId,
            'product_id' => $mouse->id,
            'applied_price' => 75000,
            'quantity' => 3,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $keyboard->id,
            'quantity' => 8,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $mouse->id,
            'quantity' => 2,
        ]);
        $this->assertNotEmpty($response->json('data.order_number'));
    }

    public function test_idempotent_order_request_returns_existing_order_without_reducing_stock_twice(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => 100000,
            'quantity' => 4,
        ]);
        $token = $this->createToken($user);
        $payload = [
            'idempotency_key' => 'checkout-idempotent-1',
            'products' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ];

        $firstResponse = $this->withToken($token)->postJson('/api/orders', $payload);
        $secondResponse = $this->withToken($token)->postJson('/api/orders', $payload);

        $firstResponse->assertCreated();
        $secondResponse
            ->assertOk()
            ->assertJsonPath('data.id', $firstResponse->json('data.id'))
            ->assertJsonPath('data.total', 200000);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_order_creation_fails_when_stock_is_insufficient_without_reducing_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'quantity' => 1,
        ]);

        $this->withToken($this->createToken($user))
            ->postJson('/api/orders', [
                'idempotency_key' => 'checkout-insufficient-stock-1',
                'products' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['products']);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_order_details_include_products_with_applied_prices(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'product_code' => 'PRD-PRICE-SNAP',
            'product_name' => 'Price Snapshot Product',
            'price' => 125000,
            'quantity' => 5,
        ]);
        $token = $this->createToken($user);

        $createResponse = $this->withToken($token)
            ->postJson('/api/orders', [
                'idempotency_key' => 'checkout-show-order-1',
                'products' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ]);

        $product->forceFill(['price' => 200000])->save();

        $this->withToken($token)
            ->getJson('/api/orders/'.$createResponse->json('data.id'))
            ->assertOk()
            ->assertJsonPath('data.products.0.product_code', 'PRD-PRICE-SNAP')
            ->assertJsonPath('data.products.0.product_name', 'Price Snapshot Product')
            ->assertJsonPath('data.products.0.applied_price', 125000)
            ->assertJsonPath('data.products.0.quantity', 1);
    }

    public function test_order_creation_applies_latest_updated_active_sale_schedule_discount(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price' => 100000,
            'quantity' => 5,
        ]);

        $expiredSchedule = SaleSchedule::factory()->create([
            'discount_in_percent' => 90,
            'start_at' => now()->subDays(10),
            'end_at' => now()->subDays(9),
        ]);
        $latestUpdatedActiveSchedule = SaleSchedule::factory()->create([
            'discount_in_percent' => 10,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
        ]);
        $olderUpdatedActiveSchedule = SaleSchedule::factory()->create([
            'discount_in_percent' => 25,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
        ]);

        $product->saleSchedules()->attach([
            $expiredSchedule->id,
            $latestUpdatedActiveSchedule->id,
            $olderUpdatedActiveSchedule->id,
        ]);

        DB::table('sale_schedules')
            ->where('id', $expiredSchedule->id)
            ->update(['updated_at' => now()->addHour()]);
        DB::table('sale_schedules')
            ->where('id', $latestUpdatedActiveSchedule->id)
            ->update(['updated_at' => now()]);
        DB::table('sale_schedules')
            ->where('id', $olderUpdatedActiveSchedule->id)
            ->update(['updated_at' => now()->subHour()]);

        $response = $this->withToken($this->createToken($user))
            ->postJson('/api/orders', [
                'idempotency_key' => 'checkout-sale-schedule-1',
                'products' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.total', 180000)
            ->assertJsonPath('data.products.0.applied_price', 90000)
            ->assertJsonPath('data.products.0.quantity', 2);

        $this->assertDatabaseHas('order_products', [
            'order_id' => $response->json('data.id'),
            'product_id' => $product->id,
            'applied_price' => 90000,
            'quantity' => 2,
        ]);
    }

    public function test_order_details_are_scoped_to_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $order = $this->createOrderFor($otherUser, 'order-key-other-user', 'ORD-OTHER-001');

        $this->withToken($this->createToken($user))
            ->getJson('/api/orders/'.$order->id)
            ->assertNotFound()
            ->assertExactJson([
                'message' => 'Order not found.',
            ]);
    }

    private function createToken(User $user): string
    {
        $plainToken = 'test-token-'.str()->random(16);

        $user->apiTokens()->create([
            'token' => hash('sha256', $plainToken),
        ]);

        return $plainToken;
    }

    private function createOrderFor(User $user, string $idempotencyKey, string $orderNumber): Order
    {
        $order = new Order([
            'idempotency_key' => $idempotencyKey,
        ]);
        $order->forceFill([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'total' => 100000,
        ])->save();

        return $order;
    }
}
