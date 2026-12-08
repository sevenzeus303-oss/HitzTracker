<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->mahasiswa(),
            'nim' => fake()->unique()->numerify('H1#######'),
            'prodi' => fake()->randomElement([
                'Ilmu Komunikasi',
                'Administrasi Publik',
                'Manajemen',
                'Akuntansi',
                'Pendidikan Bahasa Indonesia',
            ]),
            'angkatan' => (string) fake()->numberBetween(2022, 2026),
            'phone' => fake()->numerify('08##########'),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
