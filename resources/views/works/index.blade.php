@php
    $isPengurus = auth()->user()->isPengurus();
    $hasActiveFilters = request()->filled('q') || request()->filled('period') || request()->filled('type') || request()->filled('student');
@endphp

<x-app-layout title="Daftar Karya">
    {{-- Header (E-Learning index header style) --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <svg class="size-6 text-[#1e40af] dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                    <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                    <path d="M10 9H8" />
                    <path d="M16 13H8" />
                    <path d="M16 17H8" />
                </svg>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                    Daftar Karya
                </h1>
                <span class="rounded-full bg-emerald-600 px-2.5 py-0.5 text-xs font-bold text-white">
                    {{ $works->total() }} Karya
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                @if ($isPengurus)
                    Kelola dan validasi seluruh karya publikasi mahasiswa PontianakHitz.
                @else
                    Arsip karya kreatif dan publikasi yang sudah kamu kumpulkan.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (auth()->user()->isMahasiswa())
                <a
                    href="{{ route('works.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#1e40af] px-4 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1e3a8a] sm:text-sm"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    Tambah Karya
                </a>
            @else
                <a
                    href="{{ route('export.works', request()->only(['period', 'student'])) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-blue-300 hover:text-[#1e40af] sm:text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    Export CSV
                </a>
            @endif
        </div>
    </div>

    {{-- Filter Bar (E-Learning filter bar style) --}}
    <form
        method="GET"
        action="{{ route('works.index') }}"
        class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-xs dark:border-slate-800 dark:bg-slate-900"
    >
        <div class="relative min-w-56 flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input
                id="q"
                name="q"
                type="search"
                value="{{ request('q') }}"
                placeholder="Cari judul karya..."
                aria-label="Cari judul karya"
                class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 pr-3 pl-9 text-sm text-slate-800 transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>

        <select
            id="period"
            name="period"
            aria-label="Filter periode"
            class="h-10 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-700 transition outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
        >
            <option value="">Semua Periode</option>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected((int) request('period') === $period->id)>{{ $period->name }}</option>
            @endforeach
        </select>

        <select
            id="type"
            name="type"
            aria-label="Filter jenis karya"
            class="h-10 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-700 transition outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
        >
            <option value="">Semua Jenis</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>

        @if ($isPengurus)
            <select
                id="student"
                name="student"
                aria-label="Filter mahasiswa"
                class="h-10 max-w-56 rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-700 transition outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
            >
                <option value="">Semua Mahasiswa</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected((int) request('student') === $student->id)>
                        {{ $student->user->name }} ({{ $student->nim }})
                    </option>
                @endforeach
            </select>
        @endif

        <button
            type="submit"
            class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:text-[#1e40af] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
        >
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            Terapkan
        </button>

        @if ($hasActiveFilters)
            <a
                href="{{ route('works.index') }}"
                class="inline-flex h-10 items-center gap-1.5 rounded-xl px-3 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-800"
            >
                Reset
            </a>
        @endif
    </form>

    {{-- Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[46rem] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Karya</th>
                        @if ($isPengurus)
                            <th class="px-4 py-3">Mahasiswa</th>
                        @endif
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Terbit</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($works as $work)
                        <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3.5">
                                <a
                                    href="{{ $work->url }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="font-semibold text-slate-800 transition hover:text-[#1e40af] dark:text-white dark:hover:text-blue-400"
                                >
                                    {{ $work->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $work->platform }}{{ $work->period ? ' · '.$work->period->name : '' }}
                                </p>
                            </td>

                            @if ($isPengurus)
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $work->student->user->name }}</p>
                                    <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $work->student->nim }}</p>
                                </td>
                            @endif

                            <td class="whitespace-nowrap px-4 py-3.5">
                                <x-badge color="blue">{{ $work->type->label() }}</x-badge>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600 dark:text-slate-300">
                                {{ $work->published_at?->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge :color="$work->status->value === 'approved' ? 'emerald' : 'rose'">
                                    {{ $work->status->label() }}
                                </x-badge>
                                @if ($work->status->value === 'rejected' && $work->review_note)
                                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $work->review_note }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ $work->url }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-[#1e40af] dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                    >
                                        Buka
                                    </a>

                                    @if ($isPengurus)
                                        <form method="POST" action="{{ route('works.status', $work) }}">
                                            @csrf
                                            @method('PATCH')
                                            @if ($work->status->value === 'approved')
                                                <input type="hidden" name="status" value="rejected">
                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-900/60 dark:text-rose-400 dark:hover:bg-rose-950/40"
                                                >
                                                    Tandai tidak valid
                                                </button>
                                            @else
                                                <input type="hidden" name="status" value="approved">
                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-emerald-200 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-900/60 dark:text-emerald-300 dark:hover:bg-emerald-950/40"
                                                >
                                                    Validkan
                                                </button>
                                            @endif
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('works.destroy', $work) }}" onsubmit="return confirm('Hapus karya ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isPengurus ? 6 : 5 }}" class="px-4 py-14 text-center">
                                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    Belum ada karya yang cocok dengan filter ini.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    @if ($hasActiveFilters)
                                        Coba ubah kata kunci atau reset filter pencarian di atas.
                                    @else
                                        Karya yang ditambahkan oleh mahasiswa akan tampil pada tabel ini.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 dark:border-slate-800">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Menampilkan {{ $works->firstItem() ?? 0 }}–{{ $works->lastItem() ?? 0 }} dari {{ $works->total() }} karya
            </p>
            @if ($works->hasPages())
                <div>
                    {{ $works->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
