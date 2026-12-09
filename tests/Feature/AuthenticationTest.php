<?php

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\User;

it('redirects guests to the login page', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('lets a pengurus log in with email', function () {
    $user = User::factory()->pengurus()->create(['email' => 'pontianakhitz.media@gmail.com']);

    $this->post('/login', [
        'login' => 'pontianakhitz.media@gmail.com',
        'password' => 'password',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('lets a mahasiswa log in with their nim', function () {
    $student = Student::factory()->create(['nim' => 'H10712301']);

    $this->post('/login', [
        'login' => 'H10712301',
        'password' => 'password',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($student->user);
});

it('rejects invalid credentials', function () {
    User::factory()->pengurus()->create(['email' => 'pontianakhitz.media@gmail.com']);

    $this->post('/login', [
        'login' => 'pontianakhitz.media@gmail.com',
        'password' => 'salah',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();
});

it('blocks inactive mahasiswa from logging in', function () {
    $student = Student::factory()->inactive()->create(['nim' => 'H10712301']);

    $this->post('/login', [
        'login' => 'H10712301',
        'password' => 'password',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();
});

it('logs the user out', function () {
    $user = User::factory()->pengurus()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
});

it('only allows pengurus to manage students', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->get('/mahasiswa')
        ->assertForbidden();
});

it('assigns the mahasiswa role to newly created users by default', function () {
    expect(User::factory()->create()->role)->toBe(UserRole::Mahasiswa);
});
