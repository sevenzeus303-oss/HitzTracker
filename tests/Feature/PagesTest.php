<?php

use App\Models\Period;
use App\Models\Student;
use App\Models\User;
use App\Models\Work;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->period = Period::factory()->active()->create([
        'starts_on' => now()->subMonth(),
        'ends_on' => now()->addMonth(),
    ]);
});

it('shows the login page to guests', function () {
    $this->get('/login')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/login')
            ->has('isLocal')
        );
});

it('shows all pengurus pages', function () {
    $pengurus = User::factory()->pengurus()->create();
    $student = Student::factory()->create();
    Work::factory()->create([
        'student_id' => $student->id,
        'period_id' => $this->period->id,
    ]);

    $this->actingAs($pengurus);

    $this->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/pengurus')
            ->where('activePeriod.name', $this->period->name)
        );

    $this->get('/karya')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('works/index')
            ->has('works.data', 1)
        );

    $this->get('/mahasiswa')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('students/index')
            ->has('students.data', 1)
        );

    $this->get('/periode')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('periods/index')
            ->where('periods.0.name', $this->period->name)
        );

    $this->get("/portofolio/{$student->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('portfolio/show')
            ->where('student.id', $student->id)
        );
});

it('shows all mahasiswa pages', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user);

    $this->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/mahasiswa')
            ->where('student.name', $student->user->name)
        );

    $this->get('/karya')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('works/index'));

    $this->get('/karya/tambah')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('works/create'));

    $this->get("/portofolio/{$student->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('portfolio/show'));
});

it('does not let a pengurus open the work submission form', function () {
    $pengurus = User::factory()->pengurus()->create();

    $this->actingAs($pengurus)
        ->get('/karya/tambah')
        ->assertForbidden();
});
