<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('lets a pengurus create a mahasiswa account', function () {
    $pengurus = User::factory()->pengurus()->create();

    $this->actingAs($pengurus)
        ->post('/mahasiswa', [
            'name' => 'Aulia Rahma',
            'email' => 'aulia@pontianakhitz.test',
            'nim' => 'H10712301',
            'prodi' => 'Ilmu Komunikasi',
            'angkatan' => '2024',
            'phone' => '081234567890',
            'password' => 'rahasia123',
        ])
        ->assertRedirect();

    $student = Student::query()->where('nim', 'H10712301')->firstOrFail();

    expect($student->user->name)->toBe('Aulia Rahma')
        ->and($student->user->isMahasiswa())->toBeTrue()
        ->and($student->is_active)->toBeTrue();
});

it('rejects duplicate nim and email', function () {
    $pengurus = User::factory()->pengurus()->create();
    $existing = Student::factory()->create(['nim' => 'H10712301']);

    $this->actingAs($pengurus)
        ->post('/mahasiswa', [
            'name' => 'Mahasiswa Baru',
            'email' => $existing->user->email,
            'nim' => 'H10712301',
            'password' => 'rahasia123',
        ])
        ->assertSessionHasErrors(['email', 'nim']);
});

it('lets a pengurus deactivate a mahasiswa', function () {
    $pengurus = User::factory()->pengurus()->create();
    $student = Student::factory()->create();

    $this->actingAs($pengurus)
        ->patch("/mahasiswa/{$student->id}", ['is_active' => false])
        ->assertRedirect();

    expect($student->fresh()->is_active)->toBeFalse();
});

it('lets a pengurus reset a mahasiswa password', function () {
    $pengurus = User::factory()->pengurus()->create();
    $student = Student::factory()->create();

    $this->actingAs($pengurus)
        ->patch("/mahasiswa/{$student->id}", ['password' => 'passwordbaru'])
        ->assertRedirect();

    expect(Hash::check('passwordbaru', $student->user->fresh()->password))->toBeTrue();
});
