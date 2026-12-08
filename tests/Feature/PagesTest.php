<?php

use App\Models\Period;
use App\Models\Student;
use App\Models\User;
use App\Models\Work;

beforeEach(function () {
    $this->period = Period::factory()->active()->create([
        'starts_on' => now()->subMonth(),
        'ends_on' => now()->addMonth(),
    ]);
});

it('shows the login page to guests', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('PH Karya')
        ->assertSee('Email / NIM');
});

it('shows all pengurus pages', function () {
    $pengurus = User::factory()->pengurus()->create();
    $student = Student::factory()->create();
    Work::factory()->create([
        'student_id' => $student->id,
        'period_id' => $this->period->id,
    ]);

    $this->actingAs($pengurus);

    $this->get('/dashboard')->assertOk()->assertSee('Dashboard Pengurus');
    $this->get('/karya')->assertOk()->assertSee('Daftar Karya');
    $this->get('/mahasiswa')->assertOk()->assertSee('Mahasiswa');
    $this->get('/periode')->assertOk()->assertSee($this->period->name);
    $this->get("/portofolio/{$student->id}")->assertOk()->assertSee('Portofolio Karya');
});

it('shows all mahasiswa pages', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user);

    $this->get('/dashboard')->assertOk()->assertSee('Halo, '.$student->user->name);
    $this->get('/karya')->assertOk();
    $this->get('/karya/tambah')->assertOk()->assertSee('Tambah Karya');
    $this->get("/portofolio/{$student->id}")->assertOk();
});

it('does not let a pengurus open the work submission form', function () {
    $pengurus = User::factory()->pengurus()->create();

    $this->actingAs($pengurus)
        ->get('/karya/tambah')
        ->assertForbidden();
});
