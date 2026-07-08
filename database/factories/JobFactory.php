<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle,
            'salary' => fake()->randomElement(['$30,000 USD', '$90,000 USD', '$150,000 USD', '$200,000 USD']),
            'location' => fake()->randomElement(['Remote', 'On-site', 'Hybrid']),
            'schedule' => fake()->randomElement(['Full Time', 'Part Time', 'Contract']),
            'url' => fake()->url,
            'featured' => fake()->boolean(20), // 20% chance of being featured
            'employer_id' => Employer::factory(),
        ];
    }
}
