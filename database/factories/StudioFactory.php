<?php

namespace Database\Factories;

use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Studio>
 */
class StudioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Marvel Studios',
                'Walt Disney Pictures',
                'Warner Bros. Pictures',
                'Universal Pictures',
                'Studio Ghibli',
                'Falcon Pictures',
            ]),
        ];
    }
}
