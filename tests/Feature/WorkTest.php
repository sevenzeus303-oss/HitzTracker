<?php

use App\Enums\WorkStatus;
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

it('lets a mahasiswa submit a work', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->post('/karya', [
            'title' => 'Liputan Kegiatan Bakti Sosial',
            'type' => 'artikel_berita',
            'platform' => 'Website',
            'url' => 'https://contoh.test/berita/baksos',
            'published_at' => now()->subDay()->toDateString(),
            'notes' => 'Penulis',
        ])
        ->assertRedirect('/karya');

    $this->assertDatabaseHas('works', [
        'student_id' => $student->id,
        'period_id' => $this->period->id,
        'title' => 'Liputan Kegiatan Bakti Sosial',
        'status' => WorkStatus::Approved->value,
    ]);
});

it('requires an active period before submitting a work', function () {
    $this->period->update(['is_active' => false]);
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->post('/karya', [
            'title' => 'Karya Tanpa Periode',
            'type' => 'konten_berita',
            'platform' => 'Instagram',
            'url' => 'https://contoh.test/konten/tanpa-periode',
            'published_at' => now()->subDay()->toDateString(),
        ])
        ->assertSessionHasErrors('period');

    $this->assertDatabaseCount('works', 0);
});

it('prevents the same mahasiswa from submitting the same link twice', function () {
    $student = Student::factory()->create();

    Work::factory()->create([
        'student_id' => $student->id,
        'period_id' => $this->period->id,
        'url' => 'https://contoh.test/konten/dobel',
    ]);

    $this->actingAs($student->user)
        ->post('/karya', [
            'title' => 'Karya Dobel',
            'type' => 'konten_berita',
            'platform' => 'Instagram',
            'url' => 'https://contoh.test/konten/dobel',
            'published_at' => now()->subDay()->toDateString(),
        ])
        ->assertSessionHasErrors('url');
});

it('does not let a pengurus submit a work on behalf of a mahasiswa', function () {
    $pengurus = User::factory()->pengurus()->create();

    $this->actingAs($pengurus)
        ->post('/karya', [
            'title' => 'Karya Pengurus',
            'type' => 'artikel_berita',
            'platform' => 'Website',
            'url' => 'https://contoh.test/berita/pengurus',
            'published_at' => now()->subDay()->toDateString(),
        ])
        ->assertForbidden();
});

it('lets a pengurus mark a work as invalid', function () {
    $pengurus = User::factory()->pengurus()->create();
    $work = Work::factory()->create(['period_id' => $this->period->id]);

    $this->actingAs($pengurus)
        ->patch("/karya/{$work->id}/status", [
            'status' => WorkStatus::Rejected->value,
            'review_note' => 'Link tidak dapat diakses.',
        ])
        ->assertRedirect();

    expect($work->fresh()->status)->toBe(WorkStatus::Rejected);
});

it('prevents a mahasiswa from deleting another mahasiswa work', function () {
    $owner = Student::factory()->create();
    $other = Student::factory()->create();
    $work = Work::factory()->create(['student_id' => $owner->id]);

    $this->actingAs($other->user)
        ->delete("/karya/{$work->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('works', ['id' => $work->id]);
});
