<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Competition>
 */
class CompetitionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'competition_type' => fake()->randomElement(['E-Sports', 'Non-E-Sports']),
            'slug' => fake()->slug(),
            'competition_name' => fake()->company(),
            'competition_logo' => fake()->imageUrl(),
            'competition_guide_book' => fake()->imageUrl(),
            'competition_description' => fake()->sentence(),
            'competition_information' => fake()->sentence(),
            'competition_fee' => 50000,
            'event_id' => null,
        ];
    }
}
