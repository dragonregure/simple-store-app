<?php

namespace Database\Factories;

use App\Models\SaleSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SaleSchedule>
 */
class SaleScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sale_schedule_name' => fake()->words(3, true),
            'discount_in_percent' => fake()->numberBetween(5, 50),
            'start_at' => now()->subDay(),
            'end_at' => now()->addDay(),
        ];
    }
}
