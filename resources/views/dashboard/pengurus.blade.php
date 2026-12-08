@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PH';
@endphp

<x-app-layout title="Dashboard Pengurus">
    {{-- Top Royal-Blue Welcome Banner (E-Learning Dashboard style) --}}
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-[#1e3a8a] via-[#1e40af] to-[#2563eb] px-6 py-4 text-white shadow-sm">
        <div class="flex items-center gap-4">
            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-white/15 text-amber-300">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 11V6a2 2 0 0 0-2-2a2 2 0 0 0-2 2" />
                    <path d="M14 10V4a2 2 0 0 0-2-2a2 2 0 0 0-2 2v2" />
                    <path d="M10 10.5V6a2 2 0 0 0-2-2a2 2 0 0 0-2 2v8" />
                    <path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15" />
                </svg>
            </div>
            <div>
                <div class="text-[11px] font-semibold tracking-wider text-blue-200 uppercase">
                    Dashboard Pengurus
                </div>
                <h1 class="text-base font-bold tracking-tight sm:text-lg">
                    Selamat Datang, <span class="uppercase">{{ $user->name }}</span>
                </h1>
                <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-blue-100">
                    <span class="inline-flex items-center gap-1">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        Email: <strong>{{ $user->email }}</strong>
                    </span>
                    <span>•</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                        Periode: <strong>{{ $activePeriod?->name ?? 'Belum Aktif' }}</strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('students.index') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#1e3a8a] shadow-xs transition hover:bg-blue-50"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                + Mahasiswa
            </a>
            <a
                href="{{ route('export.works', $activePeriod ? ['period' => $activePeriod->id] : []) }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-white/30 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                Export CSV
            </a>
        </div>
    </div>

    @if (! $activePeriod)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
            <span>Belum ada periode aktif. Mahasiswa tidak dapat menambah karya sampai periode diaktifkan.</span>
            <a href="{{ route('periods.index') }}" class="rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-700">
                Atur Periode
            </a>
        </div>
    @endif

    {{-- 4 Summary Stat Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Mahasiswa Aktif" :value="$stats['students']" hint="Terdaftar di organisasi" color="blue" icon="users" />
        <x-stat-card label="Total Karya" :value="$stats['works']" hint="Seluruh periode" color="indigo" icon="file-text" />
        <x-stat-card label="Karya Bulan Ini" :value="$stats['works_this_month']" :hint="now()->translatedFormat('F Y')" color="amber" icon="calendar" />
        <x-stat-card label="Punya Portofolio" :value="$stats['with_portfolio']" hint="Mahasiswa minimal 1 karya" color="emerald" icon="award" />
    </div>

    {{-- Main 2-Column Content Grid (E-Learning style) --}}
    <div class="grid items-start gap-6 lg:grid-cols-12">
        {{-- Left Column: Profile Card + Panduan Pengurus --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-4 dark:border-slate-800 dark:bg-slate-900">
            <div class="h-24 bg-gradient-to-r from-[#1e3a8a] to-[#1d4ed8]"></div>

            <div class="px-6 pb-6">
                <div class="relative mx-auto -mt-10 flex size-20 items-center justify-center rounded-full border-4 border-white bg-[#1e40af] text-2xl font-bold text-white shadow-md dark:border-slate-900">
                    {{ $initials }}
                    <span class="absolute right-0.5 bottom-0.5 size-4 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900"></span>
                </div>

                <div class="mt-3 text-center">
                    <h2 class="text-base font-bold text-slate-800 uppercase dark:text-white">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        {{ $user->email }}
                    </p>
                    <div class="mt-2.5 inline-block rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1 text-[11px] font-bold text-[#1e40af] dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">
                        Pengurus PontianakHitz
                    </div>
                </div>

                @if ($activePeriod)
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3.5 py-2.5 text-xs text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300">
                        <div class="font-bold">Periode Aktif: {{ $activePeriod->name }}</div>
                        <div class="mt-0.5 text-[11px] text-emerald-700 dark:text-emerald-400">
                            {{ $activePeriod->starts_on->format('d/m/Y') }} – {{ $activePeriod->ends_on->format('d/m/Y') }}
                        </div>
                    </div>
                @endif

                <div class="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="flex items-center gap-1.5 text-[11px] font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                            <svg class="size-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            Menu Pengurus
                        </span>
                        <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500 dark:border-slate-700 dark:bg-slate-800">
                            Akses Cepat
                        </span>
                    </div>

                    <div class="space-y-2.5">
                        <a
                            href="{{ route('students.index') }}"
                            class="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                        >
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                </span>
                                <div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">Data Mahasiswa</div>
                                    <div class="text-[11px] text-slate-400">Kelola akun & status anggota</div>
                                </div>
                            </div>
                            <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>

                        <a
                            href="{{ route('works.index') }}"
                            class="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-amber-300 hover:bg-amber-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                        >
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                </span>
                                <div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">Validasi Karya</div>
                                    <div class="text-[11px] text-slate-400">Tinjau tautan & validitas karya</div>
                                </div>
                            </div>
                            <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>

                        <a
                            href="{{ route('periods.index') }}"
                            class="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-emerald-300 hover:bg-emerald-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                        >
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                                </span>
                                <div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">Periode Semester</div>
                                    <div class="text-[11px] text-slate-400">Atur periode pendataan aktif</div>
                                </div>
                            </div>
                            <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Karya Terbaru Feed --}}
                <div class="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-xs font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">Karya Terbaru</h3>
                        <a href="{{ route('works.index') }}" class="text-xs font-semibold text-[#1e40af] hover:underline dark:text-blue-400">Semua →</a>
                    </div>

                    <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($recentWorks as $work)
                            <li class="py-2.5 first:pt-0 last:pb-0">
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0">
                                        <a href="{{ $work->url }}" target="_blank" rel="noopener" class="block truncate text-xs font-bold text-slate-800 hover:text-[#1e40af] dark:text-white dark:hover:text-blue-400">
                                            {{ $work->title }}
                                        </a>
                                        <p class="mt-0.5 truncate text-[11px] text-slate-400">
                                            {{ $work->student->user->name }} · {{ $work->platform }} · {{ $work->published_at?->format('d/m/Y') }}
                                        </p>
                                    </div>
                                    <x-badge :color="$work->status->value === 'approved' ? 'emerald' : 'rose'">
                                        {{ $work->status->label() }}
                                    </x-badge>
                                </div>
                            </li>
                        @empty
                            <li class="py-6 text-center text-xs text-slate-400">Belum ada karya yang masuk.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right Column: 3 Colored Shortcut Cards + Rekap Mahasiswa Table --}}
        <div class="space-y-6 lg:col-span-8">
            <div class="grid gap-4 md:grid-cols-3">
                {{-- Shortcut 1 --}}
                <div class="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-[#3b82f6] bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-[#3b82f6] dark:bg-slate-900">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Kelola Mahasiswa</h3>
                                <p class="text-[11px] text-slate-400">{{ $stats['students'] }} Anggota Aktif</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Tambah akun mahasiswa baru, kelola status aktif, dan lihat portofolio individu.
                        </p>
                    </div>
                    <a
                        href="{{ route('students.index') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50/50 py-2 text-xs font-semibold text-[#1e40af] transition hover:bg-blue-100/70 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300"
                    >
                        Buka Mahasiswa
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Shortcut 2 --}}
                <div class="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-amber-400 bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Daftar &amp; Validasi</h3>
                                <p class="text-[11px] text-slate-400">{{ $stats['works'] }} Karya Tercatat</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Periksa karya publikasi mahasiswa, saring per periode, dan tandai status validasi.
                        </p>
                    </div>
                    <a
                        href="{{ route('works.index') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50/50 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100/70 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-300"
                    >
                        Buka Daftar Karya
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Shortcut 3 --}}
                <div class="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-emerald-500 bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-emerald-500 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Periode Semester</h3>
                                <p class="text-[11px] text-slate-400">{{ $activePeriod?->name ?? 'Belum Aktif' }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Kelola periode semester aktif dan unduh laporan CSV rekapitulasi karya organisasi.
                        </p>
                    </div>
                    <a
                        href="{{ route('periods.index') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/50 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100/70 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300"
                    >
                        Atur Periode
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            {{-- Rekap per Mahasiswa Card --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800 sm:text-base dark:text-white">Rekap Progres per Mahasiswa</h2>
                            <p class="text-xs text-slate-400">Ringkasan jumlah karya dan akses portofolio anggota PontianakHitz</p>
                        </div>
                    </div>
                    <a href="{{ route('students.index') }}" class="rounded-full bg-[#eef4ff] px-3 py-1 text-xs font-bold text-[#1e40af] transition hover:bg-blue-100 dark:bg-blue-950/60 dark:text-blue-300">
                        Kelola →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                            <tr>
                                <th class="px-4 py-3">NIM</th>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3 text-center">Karya</th>
                                <th class="px-4 py-3 text-right">Portofolio</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($students as $student)
                                <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-500 dark:text-slate-400">
                                        {{ $student->nim }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-slate-800 dark:text-white">{{ $student->user->name }}</span>
                                            @unless ($student->is_active)
                                                <x-badge color="amber">Nonaktif</x-badge>
                                            @endunless
                                        </div>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $student->prodi ?? 'Program Studi belum diisi' }}{{ $student->angkatan ? ' · '.$student->angkatan : '' }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex min-w-8 justify-center rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#1e40af] dark:bg-blue-950/60 dark:text-blue-300">
                                            {{ $student->works_count }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('portfolio.show', $student) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-[#1e40af] transition hover:border-blue-300 hover:bg-blue-50/50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                                            Lihat →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada mahasiswa. Tambahkan mahasiswa pertama lewat tombol + Mahasiswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
