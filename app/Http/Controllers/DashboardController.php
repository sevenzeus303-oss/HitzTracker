<?php

namespace App\Http\Controllers;

use App\Enums\WorkType;
use App\Models\Period;
use App\Models\Student;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        abort_if($user === null, 401);

        if ($user->isPengurus()) {
            return $this->pengurusDashboard();
        }

        return $this->mahasiswaDashboard($request);
    }

    private function pengurusDashboard(): Response
    {
        $students = Student::query()
            ->with('user')
            ->withCount('works')
            ->orderBy('nim')
            ->get();

        $stats = [
            'students' => $students->where('is_active', true)->count(),
            'works' => Work::query()->count(),
            'works_this_month' => Work::query()
                ->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'with_portfolio' => $students->where('works_count', '>', 0)->count(),
        ];

        $recentWorks = Work::query()
            ->with(['student.user', 'period'])
            ->latest('published_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $activePeriod = Period::active();

        return Inertia::render('dashboard/pengurus', [
            'students' => $students->toBase()->map(fn (Student $student): array => [
                'id' => $student->id,
                'nim' => $student->nim,
                'name' => $student->user->name,
                'email' => $student->user->email,
                'prodi' => $student->prodi,
                'angkatan' => $student->angkatan,
                'phone' => $student->phone,
                'is_active' => $student->is_active,
                'works_count' => (int) ($student->works_count ?? 0),
            ])->values(),
            'stats' => $stats,
            'recentWorks' => $recentWorks->toBase()->map(fn (Work $work): array => $this->serializeWork($work))->values(),
            'activePeriod' => $activePeriod ? $this->serializePeriod($activePeriod) : null,
            'currentMonthLabel' => now()->translatedFormat('F Y'),
        ]);
    }

    private function mahasiswaDashboard(Request $request): Response
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $student = $user->student()->with('user')->withCount('works')->firstOrFail();

        /** @var Collection<string, int> $worksByType */
        $worksByType = $student->works()
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $stats = [
            'works' => (int) ($student->works_count ?? 0),
            'works_this_month' => $student->works()
                ->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'types' => collect(WorkType::cases())
                ->map(fn (WorkType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                    'total' => (int) ($worksByType[$type->value] ?? 0),
                ])
                ->values(),
        ];

        $recentWorks = $student->works()
            ->with('period')
            ->latest('published_at')
            ->latest('id')
            ->limit(5)
            ->get();

        $activePeriod = Period::active();

        return Inertia::render('dashboard/mahasiswa', [
            'student' => [
                'id' => $student->id,
                'nim' => $student->nim,
                'name' => $student->user->name,
                'email' => $student->user->email,
                'prodi' => $student->prodi,
                'angkatan' => $student->angkatan,
                'phone' => $student->phone,
                'is_active' => $student->is_active,
                'works_count' => (int) ($student->works_count ?? 0),
            ],
            'stats' => $stats,
            'recentWorks' => $recentWorks->toBase()->map(fn (Work $work): array => $this->serializeWork($work))->values(),
            'activePeriod' => $activePeriod ? $this->serializePeriod($activePeriod) : null,
            'currentMonthLabel' => now()->translatedFormat('F Y'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializePeriod(Period $period): array
    {
        return [
            'id' => $period->id,
            'name' => $period->name,
            'starts_on' => $period->starts_on->toDateString(),
            'ends_on' => $period->ends_on->toDateString(),
            'starts_on_formatted' => $period->starts_on->format('d/m/Y'),
            'ends_on_formatted' => $period->ends_on->format('d/m/Y'),
            'is_active' => $period->is_active,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeWork(Work $work): array
    {
        return [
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
            'student' => $work->relationLoaded('student') ? [
                'id' => $work->student->id,
                'nim' => $work->student->nim,
                'name' => $work->student->user->name,
            ] : null,
        ];
    }
}
