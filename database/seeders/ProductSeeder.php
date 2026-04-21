<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id')->toArray();

        Product::factory()->count(45)->create([
            'category_id' => fn() => fake()->randomElement($categories),
        ]);
    }
}
