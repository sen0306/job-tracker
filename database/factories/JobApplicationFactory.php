<?php

namespace Database\Factories;

use App\Models\JobApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company' => fake()->company(),
            'role' => fake()->jobTitle(),
            'status' => fake()->randomElement(JobApplication::STATUSES),
            'location' => fake()->city(),
            'job_url' => fake()->url(),
            'applied_at' => fake()->dateTimeBetween('-3 months'),
            'notes' => fake()->paragraph(),
        ];
    }
}
