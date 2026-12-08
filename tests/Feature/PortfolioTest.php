<?php

use App\Models\Period;
use App\Models\Student;
use App\Models\User;
use App\Models\Work;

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
        ->assertSee('Karya Portofolio Saya')
        ->assertSee($student->nim);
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
        ->assertSee($student->user->name);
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
        ->assertSee('Karya Valid')
        ->assertDontSee('Karya Ditolak');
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
