<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Period;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'deni@pontianakhitz.test'],
            [
                'name' => 'Pak Deni',
                'password' => 'password',
                'role' => UserRole::Pengurus,
                'email_verified_at' => now(),
            ]
        );

        if (! Period::query()->exists()) {
            Period::query()->create([
                'name' => 'Ganjil 2026/2027',
                'starts_on' => '2026-09-01',
                'ends_on' => '2027-02-28',
                'is_active' => true,
            ]);
        }

        if (app()->environment('local') && ! Student::query()->exists()) {
            $this->call(DemoSeeder::class);
        }
    }
}
