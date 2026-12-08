<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeriodRequest;
use App\Models\Period;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PeriodController extends Controller
{
    public function index(): Response
    {
        $periods = Period::query()
            ->withCount('works')
            ->orderByDesc('starts_on')
            ->get()
            ->toBase()
            ->map(fn (Period $period): array => [
                'id' => $period->id,
                'name' => $period->name,
                'starts_on' => $period->starts_on->toDateString(),
                'ends_on' => $period->ends_on->toDateString(),
                'starts_on_formatted' => $period->starts_on->format('d/m/Y'),
                'ends_on_formatted' => $period->ends_on->format('d/m/Y'),
                'is_active' => $period->is_active,
                'works_count' => (int) ($period->works_count ?? 0),
            ])
            ->values();

        return Inertia::render('periods/index', [
            'periods' => $periods,
        ]);
    }

    public function store(StorePeriodRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isActive = (bool) ($data['is_active'] ?? false);

        DB::transaction(function () use ($data, $isActive): void {
            if ($isActive) {
                Period::query()->update(['is_active' => false]);
            }

            Period::query()->create([
                'name' => $data['name'],
                'starts_on' => $data['starts_on'],
                'ends_on' => $data['ends_on'],
                'is_active' => $isActive,
            ]);
        });

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Periode berhasil ditambahkan.',
        ]);

        return back()->with('status', 'Periode berhasil ditambahkan.');
    }

    public function activate(Period $period): RedirectResponse
    {
        DB::transaction(function () use ($period): void {
            Period::query()->whereKeyNot($period->id)->update(['is_active' => false]);
            $period->update(['is_active' => true]);
        });

        $message = "Periode {$period->name} sekarang aktif.";

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $message,
        ]);

        return back()->with('status', $message);
    }
}
