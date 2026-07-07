<?php

namespace Tests\Feature\Products;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_require_authentication(): void
    {
        $this->getJson('/api/products')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_products_can_be_paginated_and_filtered(): void
    {
        Product::factory()->count(5)->create();
        Product::factory()->create([
            'product_code' => 'PRD-MSE-001',
            'product_name' => 'Wireless Mouse Basic',
        ]);
        Product::factory()->create([
            'product_code' => 'PRD-MSE-002',
            'product_name' => 'Wireless Mouse Pro',
        ]);
        Product::factory()->create([
            'product_code' => 'PRD-KBD-001',
            'product_name' => 'Mechanical Keyboard',
        ]);

        $this->withToken($this->createToken())
            ->getJson('/api/products?product_name=Mouse&product_code=PRD-MSE&limit=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('data.0.product_code', 'PRD-MSE-002');
    }

    public function test_product_can_be_created(): void
    {
        $response = $this->withToken($this->createToken())
            ->postJson('/api/products', [
                'product_code' => 'PRD-NEW-001',
                'product_name' => 'Portable SSD 1TB',
                'status' => 1,
                'quantity' => 25,
                'price' => 1250000,
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.product_code', 'PRD-NEW-001')
            ->assertJsonPath('data.status', 1)
            ->assertJsonPath('data.quantity', 25)
            ->assertJsonPath('data.price', 1250000);

        $this->assertDatabaseHas('products', [
            'product_code' => 'PRD-NEW-001',
            'product_name' => 'Portable SSD 1TB',
        ]);
    }

    public function test_product_can_be_shown(): void
    {
        $product = Product::factory()->create([
            'product_code' => 'PRD-SHOW-001',
        ]);

        $this->withToken($this->createToken())
            ->getJson('/api/products/'.$product->id)
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.product_code', 'PRD-SHOW-001');
    }

    public function test_missing_product_returns_clean_not_found_message(): void
    {
        $this->withToken($this->createToken())
            ->getJson('/api/products/999999')
            ->assertNotFound()
            ->assertExactJson([
                'message' => 'Product not found.',
            ]);
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::factory()->create([
            'product_code' => 'PRD-OLD-001',
            'quantity' => 10,
        ]);

        $this->withToken($this->createToken())
            ->putJson('/api/products/'.$product->id, [
                'product_code' => 'PRD-UPD-001',
                'product_name' => 'Updated Product',
                'status' => 0,
                'quantity' => 3,
                'price' => 99000,
            ])
            ->assertOk()
            ->assertJsonPath('data.product_code', 'PRD-UPD-001')
            ->assertJsonPath('data.status', 0)
            ->assertJsonPath('data.quantity', 3);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'product_code' => 'PRD-UPD-001',
            'status' => '0',
            'quantity' => 3,
        ]);
    }

    public function test_product_code_must_be_unique(): void
    {
        Product::factory()->create([
            'product_code' => 'PRD-DUP-001',
        ]);

        $this->withToken($this->createToken())
            ->postJson('/api/products', [
                'product_code' => 'PRD-DUP-001',
                'product_name' => 'Duplicate Product',
                'status' => 1,
                'quantity' => 1,
                'price' => 10000,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['product_code'])
            ->assertJsonMissingPath('exception');
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::factory()->create();

        $this->withToken($this->createToken())
            ->deleteJson('/api/products/'.$product->id)
            ->assertNoContent();

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
        ]);
    }

    public function test_missing_api_route_returns_clean_not_found_message(): void
    {
        $this->getJson('/api/missing-product-route')
            ->assertNotFound()
            ->assertExactJson([
                'message' => 'Not found.',
            ]);
    }

    public function test_unsupported_api_method_returns_clean_method_not_allowed_message(): void
    {
        $this->postJson('/api/health')
            ->assertStatus(405)
            ->assertExactJson([
                'message' => 'Method Not Allowed.',
            ]);
    }

    public function test_unexpected_api_exception_returns_clean_server_error_message(): void
    {
        Route::middleware('auth.token')->get('/api/unexpected-product-error-test', function (): void {
            throw new RuntimeException('Sensitive internal failure.');
        });

        $this->withToken($this->createToken())
            ->getJson('/api/unexpected-product-error-test')
            ->assertStatus(500)
            ->assertExactJson([
                'message' => 'Server Error.',
            ]);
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
