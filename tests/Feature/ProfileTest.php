<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

it('redirects guests from the profile page', function () {
    $this->get('/profil')->assertRedirect('/login');
});

it('shows the profile page to authenticated users', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->get('/profil')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('profile/edit'));
});

it('lets mahasiswa update their profile', function () {
    $student = Student::factory()->create([
        'phone' => '081200000001',
        'prodi' => 'Redaksi',
    ]);

    $this->actingAs($student->user)
        ->patch('/profil', [
            'name' => 'Imam Buchari',
            'email' => 'imam@pontianakhitz.test',
            'phone' => '081299998888',
        ])
        ->assertRedirect()
        ->assertSessionHas('status', 'Profil berhasil diperbarui.');

    expect($student->user->fresh()->name)->toBe('Imam Buchari');
    expect($student->user->fresh()->email)->toBe('imam@pontianakhitz.test');
    expect($student->fresh()->phone)->toBe('081299998888');
});

it('rejects an email that is already used by another account', function () {
    $student = Student::factory()->create();
    User::factory()->create(['email' => 'dipakai@pontianakhitz.test']);

    $this->actingAs($student->user)
        ->patch('/profil', [
            'name' => $student->user->name,
            'email' => 'dipakai@pontianakhitz.test',
            'phone' => null,
        ])
        ->assertSessionHasErrors('email');
});

it('lets mahasiswa change their password with the correct current password', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->put('/profil/password', [
            'current_password' => 'password',
            'password' => 'password-baru-2026',
            'password_confirmation' => 'password-baru-2026',
        ])
        ->assertRedirect()
        ->assertSessionHas('status', 'Password berhasil diperbarui.');

    expect(Hash::check('password-baru-2026', $student->user->fresh()->password))
        ->toBeTrue();
});

it('rejects a password change when the current password is wrong', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->put('/profil/password', [
            'current_password' => 'password-salah',
            'password' => 'password-baru-2026',
            'password_confirmation' => 'password-baru-2026',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('password', $student->user->fresh()->password))->toBeTrue();
});
