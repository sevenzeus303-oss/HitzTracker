<?php

use App\Models\Period;
use App\Models\Student;
use App\Models\User;
use App\Models\Work;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->period = Period::factory()->active()->create();
});

it('lets a mahasiswa view their own portfolio', function () {
    $student = Student::factory()->create();
    Work::factory()->create([
        'student_id' => $student->id,
        'period_id' => $this->period->id,
        'title' => 'Karya Portofolio Saya',
    ]);

    $this->actingAs($student->user)
        ->get("/portofolio/{$student->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('portfolio/show')
            ->where('student.nim', $student->nim)
            ->where('works.0.title', 'Karya Portofolio Saya')
        );
});

it('prevents a mahasiswa from viewing another mahasiswa portfolio', function () {
    $owner = Student::factory()->create();
    $other = Student::factory()->create();

    $this->actingAs($other->user)
        ->get("/portofolio/{$owner->id}")
        ->assertForbidden();
});

it('lets a pengurus view any portfolio', function () {
    $pengurus = User::factory()->pengurus()->create();
    $student = Student::factory()->create();

    $this->actingAs($pengurus)
        ->get("/portofolio/{$student->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('portfolio/show')
            ->where('student.name', $student->user->name)
        );
});

it('only shows approved works on the portfolio', function () {
    $student = Student::factory()->create();
    Work::factory()->create([
        'student_id' => $student->id,
        'period_id' => $this->period->id,
        'title' => 'Karya Valid',
    ]);
    Work::factory()->rejected()->create([
        'student_id' => $student->id,
        'period_id' => $this->period->id,
        'title' => 'Karya Ditolak',
    ]);

    $this->actingAs($student->user)
        ->get("/portofolio/{$student->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('portfolio/show')
            ->has('works', 1)
            ->where('works.0.title', 'Karya Valid')
        );
});

it('permits a pengurus to activate a period', function () {
    $pengurus = User::factory()->pengurus()->create();
    $old = Period::factory()->active()->create();
    $new = Period::factory()->create();

    $this->actingAs($pengurus)
        ->patch("/periode/{$new->id}/aktifkan")
        ->assertRedirect();

    expect($new->fresh()->is_active)->toBeTrue()
        ->and($old->fresh()->is_active)->toBeFalse();
});
