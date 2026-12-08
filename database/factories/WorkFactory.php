<?php

namespace Database\Factories;

use App\Enums\WorkStatus;
use App\Enums\WorkType;
use App\Models\Period;
use App\Models\Student;
use App\Models\Work;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Work>
 */
class WorkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'period_id' => Period::factory(),
            'title' => fake()->sentence(6),
            'type' => fake()->randomElement(WorkType::cases()),
            'platform' => fake()->randomElement(['Instagram', 'TikTok', 'YouTube', 'Website', 'Facebook']),
            'url' => fake()->unique()->url(),
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'notes' => null,
            'status' => WorkStatus::Approved,
            'review_note' => null,
        ];
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => WorkStatus::Rejected,
            'review_note' => 'Link tidak dapat diakses.',
        ]);
    }
}
