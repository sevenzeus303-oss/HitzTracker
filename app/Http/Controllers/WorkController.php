<?php

namespace App\Http\Controllers;

use App\Enums\WorkStatus;
use App\Enums\WorkType;
use App\Http\Requests\StoreWorkRequest;
use App\Models\Period;
use App\Models\Student;
use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $works = Work::query()
            ->with(['student.user', 'period'])
            ->when($user->isMahasiswa(), fn ($query) => $query->where('student_id', $user->student?->id))
            ->when($request->filled('period'), fn ($query) => $query->where('period_id', $request->integer('period')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->when(
                $request->filled('student') && $user->isPengurus(),
                fn ($query) => $query->where('student_id', $request->integer('student'))
            )
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = '%'.$request->string('q')->toString().'%';

                $query->where('title', 'like', $search);
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('works.index', [
            'works' => $works,
            'periods' => Period::query()->orderByDesc('starts_on')->get(),
            'students' => $user->isPengurus()
                ? Student::query()->with('user')->orderBy('nim')->get()
                : collect(),
            'types' => WorkType::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMahasiswa(), 403, 'Karya diinput oleh mahasiswa masing-masing.');

        return view('works.create', [
            'activePeriod' => Period::active(),
            'types' => WorkType::cases(),
            'platforms' => ['Instagram', 'TikTok', 'YouTube', 'Facebook', 'Website', 'Media Cetak', 'Lainnya'],
        ]);
    }

    public function store(StoreWorkRequest $request): RedirectResponse
    {
        $student = $request->user()->student;
        $period = Period::active();

        if (! $period) {
            return back()
                ->withErrors(['period' => 'Belum ada periode aktif. Hubungi pengurus PH.'])
                ->withInput();
        }

        $student->works()->create([
            ...$request->validated(),
            'period_id' => $period->id,
            'status' => WorkStatus::Approved,
        ]);

        return redirect()
            ->route('works.index')
            ->with('status', 'Karya berhasil ditambahkan.');
    }

    public function destroy(Request $request, Work $work): RedirectResponse
    {
        $user = $request->user();
        $isOwner = $user->student !== null && $work->student_id === $user->student->id;

        abort_unless($user->isPengurus() || $isOwner, 403);

        $work->delete();

        return back()->with('status', 'Karya berhasil dihapus.');
    }

    public function updateStatus(Request $request, Work $work): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(WorkStatus::class)],
            'review_note' => ['nullable', 'string', 'max:500'],
        ]);

        $work->update($data);

        return back()->with('status', 'Status karya diperbarui.');
    }
}
