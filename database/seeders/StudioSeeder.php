<?php

namespace Database\Seeders;

use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Studio::factory()
            ->count(6)
            ->sequence(
                ['name' => 'Marvel Studios'],
                ['name' => 'Walt Disney Pictures'],
                ['name' => 'Warner Bros. Pictures'],
                ['name' => 'Universal Pictures'],
                ['name' => 'Studio Ghibli'],
                ['name' => 'Falcon Pictures'],
            )
            ->create();
    }
}
