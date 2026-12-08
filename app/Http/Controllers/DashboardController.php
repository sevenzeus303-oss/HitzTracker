<?php

namespace App\Http\Controllers;

use App\Enums\WorkType;
use App\Models\Period;
use App\Models\Student;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isPengurus()) {
            return $this->pengurusDashboard();
        }

        return $this->mahasiswaDashboard($request);
    }

    private function pengurusDashboard(): View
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

        return view('dashboard.pengurus', [
            'students' => $students,
            'stats' => $stats,
            'recentWorks' => $recentWorks,
            'activePeriod' => Period::active(),
        ]);
    }

    private function mahasiswaDashboard(Request $request): View
    {
        $student = $request->user()->student()->with('user')->withCount('works')->firstOrFail();

        $worksByType = $student->works()
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $stats = [
            'works' => $student->works_count,
            'works_this_month' => $student->works()
                ->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'types' => collect(WorkType::cases())
                ->map(fn (WorkType $type) => [
                    'type' => $type,
                    'total' => (int) ($worksByType[$type->value] ?? 0),
                ]),
        ];

        $recentWorks = $student->works()
            ->with('period')
            ->latest('published_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard.mahasiswa', [
            'student' => $student,
            'stats' => $stats,
            'recentWorks' => $recentWorks,
            'activePeriod' => Period::active(),
        ]);
    }
}
