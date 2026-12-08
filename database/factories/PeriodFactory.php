<?php

namespace Database\Factories;

use App\Models\Period;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Period>
 */
class PeriodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = 2000 + fake()->unique()->numberBetween(1, 99);
        $startsOn = fake()->dateTimeBetween("{$year}-07-01", "{$year}-09-30");

        return [
            'name' => fake()->randomElement(['Ganjil', 'Genap']).' '.$year.'/'.($year + 1),
            'starts_on' => $startsOn,
            'ends_on' => (clone $startsOn)->modify('+5 months'),
            'is_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}
