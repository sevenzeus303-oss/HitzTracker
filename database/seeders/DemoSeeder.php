<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\WorkType;
use App\Models\Period;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Seed contoh mahasiswa dan karya untuk keperluan demo.
     */
    public function run(): void
    {
        $period = Period::active() ?? Period::factory()->active()->create();

        $students = [
            ['name' => 'Aulia Rahma', 'nim' => 'H10712301', 'prodi' => 'Ilmu Komunikasi', 'angkatan' => '2023'],
            ['name' => 'Bagas Pratama', 'nim' => 'H10712302', 'prodi' => 'Ilmu Komunikasi', 'angkatan' => '2023'],
            ['name' => 'Citra Lestari', 'nim' => 'H10612303', 'prodi' => 'Administrasi Publik', 'angkatan' => '2022'],
            ['name' => 'Dimas Saputra', 'nim' => 'H10512304', 'prodi' => 'Manajemen', 'angkatan' => '2024'],
            ['name' => 'Eka Novianti', 'nim' => 'H10712305', 'prodi' => 'Ilmu Komunikasi', 'angkatan' => '2024'],
        ];

        $works = [
            ['title' => 'Semangat Mahasiswa BJU Ikuti Pelatihan Jurnalistik', 'type' => WorkType::ArtikelBerita, 'platform' => 'Website', 'url' => 'https://www.pontianakpost.co.id/?demo=pelatihan-jurnalistik'],
            ['title' => 'Liputan Kegiatan Bakti Sosial PontianakHitz', 'type' => WorkType::KontenBerita, 'platform' => 'Instagram', 'url' => 'https://www.instagram.com/?demo=baksos'],
            ['title' => 'Infografis Program Beasiswa Unggulan', 'type' => WorkType::DesainPoster, 'platform' => 'Instagram', 'url' => 'https://www.instagram.com/?demo=infografis-beasiswa'],
            ['title' => 'Video Profil Anggota Baru PontianakHitz', 'type' => WorkType::KontenBerita, 'platform' => 'TikTok', 'url' => 'https://www.tiktok.com/?demo=profil-anggota'],
            ['title' => 'Dokumentasi Seminar Motivasi Beasiswa', 'type' => WorkType::Dokumentasi, 'platform' => 'Facebook', 'url' => 'https://www.facebook.com/?demo=seminar'],
        ];

        foreach ($students as $index => $data) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => 'mahasiswa'.($index + 1).'@pontianakhitz.test',
                'password' => 'password',
                'role' => UserRole::Mahasiswa,
                'email_verified_at' => now(),
            ]);

            $student = $user->student()->create([
                'nim' => $data['nim'],
                'prodi' => $data['prodi'],
                'angkatan' => $data['angkatan'],
                'phone' => '0812'.str_pad((string) ($index + 1), 8, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]);

            $studentWorks = array_slice($works, $index % 3, 3);

            foreach ($studentWorks as $work) {
                $student->works()->create([
                    'period_id' => $period->id,
                    'title' => $work['title'],
                    'type' => $work['type'],
                    'platform' => $work['platform'],
                    'url' => $work['url'].'-'.$student->id,
                    'published_at' => now()->subDays(fake()->numberBetween(3, 60)),
                    'notes' => null,
                    'status' => 'approved',
                ]);
            }
        }
    }
}
