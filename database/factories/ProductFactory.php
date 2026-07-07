<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $brands = [
            'Astra',
            'Nova',
            'Orbit',
            'Kinetic',
            'Vertex',
            'Pulse',
            'Summit',
            'Northline',
            'Core',
            'Luma',
        ];

        $productTypes = [
            'Wireless Mouse',
            'Mechanical Keyboard',
            'USB-C Hub',
            'Laptop Stand',
            'Noise Cancelling Headphones',
            'Desk Lamp',
            'Webcam',
            'Portable SSD',
            'Bluetooth Speaker',
            'Monitor Arm',
        ];

        $variants = [
            'Essential',
            'Plus',
            'Pro',
            'Max',
            'Mini',
            'Ultra',
            'Studio',
            'Travel',
        ];

        return [
            'product_code' => strtoupper(fake()->unique()->bothify('PRD-####??')),
            'product_name' => fake()->randomElement($brands).' '
                .fake()->randomElement($productTypes).' '
                .fake()->randomElement($variants),
            'status' => fake()->randomElement([1, 1, 1, 0]),
            'quantity' => fake()->numberBetween(0, 250),
            'price' => fake()->numberBetween(25_000, 5_000_000),
        ];
    }
}
