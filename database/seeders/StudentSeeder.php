<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Seed akun mahasiswa PontianakHitz.
     *
     * Login memakai NIM dengan password default "password".
     */
    public function run(): void
    {
        $students = [
            ['name' => 'Imam Buchari', 'nim' => '19250168', 'prodi' => 'Redaksi'],
            ['name' => 'Indari Krisnayanti', 'nim' => '63250294', 'prodi' => 'Redaksi'],
            ['name' => 'Stevannes', 'nim' => '19250478', 'prodi' => 'Redaksi'],
            ['name' => 'Vibriyanti', 'nim' => '19252145', 'prodi' => 'Redaksi'],
            ['name' => 'Tiara Sari', 'nim' => '15240163', 'prodi' => 'Redaksi'],
            ['name' => 'Weliam Yonatan', 'nim' => '15250136', 'prodi' => 'Redaksi'],
            ['name' => 'Kartika Mayasari', 'nim' => '19240179', 'prodi' => 'Konten'],
            ['name' => 'Dina Olivia', 'nim' => '15250124', 'prodi' => 'Redaksi'],
            ['name' => 'Siti Fadilah Nur Afni', 'nim' => '15250066', 'prodi' => 'Konten'],
            ['name' => 'Daisy Weku Riska', 'nim' => '63250396', 'prodi' => 'Konten'],
            ['name' => 'Ade Aulia Permata Sari', 'nim' => '63240316', 'prodi' => 'Konten'],
        ];

        foreach ($students as $data) {
            $user = User::query()->firstOrCreate(
                ['email' => $data['nim'].'@pontianakhitz.test'],
                [
                    'name' => $data['name'],
                    'password' => 'password',
                    'role' => UserRole::Mahasiswa,
                    'email_verified_at' => now(),
                ]
            );

            if ($user->name !== $data['name']) {
                $user->update(['name' => $data['name']]);
            }

            $user->student()->updateOrCreate(
                ['nim' => $data['nim']],
                [
                    'prodi' => $data['prodi'],
                    'angkatan' => null,
                    'phone' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
