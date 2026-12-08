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
use Inertia\Inertia;
use Inertia\Response;

class WorkController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $works = Work::query()
            ->with(['student.user', 'period'])
            ->when($user->isMahasiswa(), fn ($query) => $query->where('student_id', $user->student?->id))
            ->when($request->filled('period'), fn ($query) => $query->where('period_id', $request->integer('period')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')->toString()))
            ->when(
                $request->filled('student') && $user->isPengurus(),
                fn ($query) => $query->where('student_id', $request->integer('student'))
            )
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->toString().'%';

                $query->where('title', 'like', $search);
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Work $work): array => [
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
                'student' => [
                    'id' => $work->student->id,
                    'nim' => $work->student->nim,
                    'name' => $work->student->user->name,
                ],
            ]);

        return Inertia::render('works/index', [
            'works' => $works,
            'periods' => Period::query()
                ->orderByDesc('starts_on')
                ->get()
                ->toBase()
                ->map(fn (Period $period): array => [
                    'id' => $period->id,
                    'name' => $period->name,
                ])
                ->values(),
            'students' => $user->isPengurus()
                ? Student::query()
                    ->with('user')
                    ->orderBy('nim')
                    ->get()
                    ->toBase()
                    ->map(fn (Student $student): array => [
                        'id' => $student->id,
                        'nim' => $student->nim,
                        'name' => $student->user->name,
                    ])
                    ->values()
                : [],
            'types' => collect(WorkType::cases())
                ->map(fn (WorkType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                ])
                ->values(),
            'filters' => [
                'q' => $request->string('q')->toString(),
                'period' => $request->filled('period') ? (string) $request->integer('period') : '',
                'type' => $request->string('type')->toString(),
                'student' => $request->filled('student') && $user->isPengurus()
                    ? (string) $request->integer('student')
                    : '',
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null && $user->isMahasiswa(), 403, 'Karya diinput oleh mahasiswa masing-masing.');

        $activePeriod = Period::active();

        return Inertia::render('works/create', [
            'activePeriod' => $activePeriod ? [
                'id' => $activePeriod->id,
                'name' => $activePeriod->name,
                'starts_on' => $activePeriod->starts_on->toDateString(),
                'ends_on' => $activePeriod->ends_on->toDateString(),
                'starts_on_formatted' => $activePeriod->starts_on->format('d/m/Y'),
                'ends_on_formatted' => $activePeriod->ends_on->format('d/m/Y'),
                'is_active' => $activePeriod->is_active,
            ] : null,
            'types' => collect(WorkType::cases())
                ->map(fn (WorkType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                ])
                ->values(),
            'platforms' => ['Instagram', 'TikTok', 'YouTube', 'Facebook', 'Website', 'Media Cetak', 'Lainnya'],
            'today' => now()->format('Y-m-d'),
        ]);
    }

    public function store(StoreWorkRequest $request): RedirectResponse
    {
        $student = $request->user()?->student;
        abort_if($student === null, 403);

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

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Karya berhasil ditambahkan.',
        ]);

        return redirect()
            ->route('works.index')
            ->with('status', 'Karya berhasil ditambahkan.');
    }

    public function destroy(Request $request, Work $work): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $isOwner = $user->student !== null && $work->student_id === $user->student->id;

        abort_unless($user->isPengurus() || $isOwner, 403);

        $work->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Karya berhasil dihapus.',
        ]);

        return back()->with('status', 'Karya berhasil dihapus.');
    }

    public function updateStatus(Request $request, Work $work): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(WorkStatus::class)],
            'review_note' => ['nullable', 'string', 'max:500'],
        ]);

        $work->update($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Status karya diperbarui.',
        ]);

        return back()->with('status', 'Status karya diperbarui.');
    }
}
