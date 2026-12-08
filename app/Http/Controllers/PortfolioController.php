<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\Period;
use App\Models\Student;
use App\Models\Work;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function show(Request $request, Student $student): Response
    {
        $user = $request->user();
        abort_if($user === null, 401);

        abort_if(
            $user->isMahasiswa() && $user->student?->id !== $student->id,
            403,
            'Kamu hanya bisa melihat portofolio sendiri.'
        );

        $student->load('user');

        $periods = Period::query()
            ->whereHas('works', fn ($query) => $query->where('student_id', $student->id))
            ->orderByDesc('starts_on')
            ->get();

        $selectedPeriod = $periods->firstWhere('id', $request->integer('period'))
            ?? $periods->first();

        $works = $student->works()
            ->with('period')
            ->where('status', WorkStatus::Approved)
            ->when($selectedPeriod, fn ($query) => $query->where('period_id', $selectedPeriod->id))
            ->orderBy('published_at')
            ->orderBy('id')
            ->get();

        return Inertia::render('portfolio/show', [
            'student' => [
                'id' => $student->id,
                'nim' => $student->nim,
                'name' => $student->user->name,
                'email' => $student->user->email,
                'prodi' => $student->prodi,
                'angkatan' => $student->angkatan,
                'phone' => $student->phone,
                'is_active' => $student->is_active,
                'works_count' => $works->count(),
            ],
            'periods' => $periods->toBase()->map(fn (Period $period): array => [
                'id' => $period->id,
                'name' => $period->name,
            ])->values(),
            'selectedPeriod' => $selectedPeriod ? [
                'id' => $selectedPeriod->id,
                'name' => $selectedPeriod->name,
            ] : null,
            'works' => $works->toBase()->map(fn (Work $work): array => [
                'id' => $work->id,
                'title' => $work->title,
                'type' => $work->type->value,
                'type_label' => $work->type->label(),
                'platform' => $work->platform,
                'url' => $work->url,
                'published_at' => $work->published_at?->toDateString(),
                'published_at_formatted' => $work->published_at?->format('d/m/Y'),
                'notes' => $work->notes,
                'status' => $work->status->value,
                'status_label' => $work->status->label(),
                'review_note' => $work->review_note,
                'period' => $work->period ? [
                    'id' => $work->period->id,
                    'name' => $work->period->name,
                ] : null,
            ])->values(),
            'printedDateLabel' => now()->translatedFormat('d F Y'),
        ]);
    }
}
