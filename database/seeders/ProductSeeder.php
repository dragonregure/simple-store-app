<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed a practical demo catalog for local testing.
     */
    public function run(): void
    {
        $targetProductCount = 75;
        $existingProductCount = Product::query()->count();

        if ($existingProductCount >= $targetProductCount) {
            return;
        }

        Product::factory()
            ->count($targetProductCount - $existingProductCount)
            ->create();
    }
}
