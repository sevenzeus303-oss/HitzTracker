<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Models\Period;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function show(Request $request, Student $student): View
    {
        $user = $request->user();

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

        return view('portfolio.show', [
            'student' => $student,
            'periods' => $periods,
            'selectedPeriod' => $selectedPeriod,
            'works' => $works,
        ]);
    }
}
