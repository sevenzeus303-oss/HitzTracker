<?php

use App\Models\Period;
use App\Models\Student;
use App\Models\User;
use App\Models\Work;

it('lets a pengurus download the works recap as csv', function () {
    $pengurus = User::factory()->pengurus()->create();
    $period = Period::factory()->active()->create();
    $student = Student::factory()->create(['nim' => 'H10712301']);
    Work::factory()->create([
        'student_id' => $student->id,
        'period_id' => $period->id,
        'title' => 'Liputan Bakti Sosial',
        'platform' => 'Website',
    ]);

    $response = $this->actingAs($pengurus)->get('/rekap/export');

    $response->assertOk();

    $csv = $response->streamedContent();

    expect($csv)->toContain('NIM')
        ->and($csv)->toContain('H10712301')
        ->and($csv)->toContain('Liputan Bakti Sosial');
});

it('does not let a mahasiswa export the recap', function () {
    $student = Student::factory()->create();

    $this->actingAs($student->user)
        ->get('/rekap/export')
        ->assertForbidden();
});
