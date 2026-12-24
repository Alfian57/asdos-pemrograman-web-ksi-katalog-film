<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()
            ->count(7)
            ->sequence(
                ['name' => 'Action'],
                ['name' => 'Adventure'],
                ['name' => 'Animation'],
                ['name' => 'Comedy'],
                ['name' => 'Drama'],
                ['name' => 'Horror'],
                ['name' => 'Science Fiction'],
            )
            ->create();
    }
}
