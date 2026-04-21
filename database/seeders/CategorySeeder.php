<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        if (!Category::exists()) {
            Category::factory()->count(7)->create();
        }
    }
}
