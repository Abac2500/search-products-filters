<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-180 days');
        $updatedAt = fake()->dateTimeBetween($createdAt);

        return [
            'name' => str(
                fake()->company() . ' ' . fake()->jobTitle() . ' ' . fake()->words(3, true)
            )->trim(),
            'price' => fake()->randomFloat(2, 50, 50000),
            'in_stock' => fake()->boolean(),
            'rating' => fake()->randomFloat(2, 0, 5),
            'created_at' => $createdAt,
            'updated_at' => $updatedAt,
        ];
    }
}
