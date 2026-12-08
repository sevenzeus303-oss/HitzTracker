<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeriodRequest;
use App\Models\Period;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeriodController extends Controller
{
    public function index(): View
    {
        $periods = Period::query()
            ->withCount('works')
            ->orderByDesc('starts_on')
            ->get();

        return view('periods.index', [
            'periods' => $periods,
        ]);
    }

    public function store(StorePeriodRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isActive = (bool) ($data['is_active'] ?? false);

        DB::transaction(function () use ($data, $isActive) {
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

        return back()->with('status', 'Periode berhasil ditambahkan.');
    }

    public function activate(Period $period): RedirectResponse
    {
        DB::transaction(function () use ($period) {
            Period::query()->whereKeyNot($period->id)->update(['is_active' => false]);
            $period->update(['is_active' => true]);
        });

        return back()->with('status', "Periode {$period->name} sekarang aktif.");
    }
}
