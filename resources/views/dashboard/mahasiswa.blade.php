@php
    $initials = collect(explode(' ', trim($student->user->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PH';

    $empoweringRules = [
        'Setiap karya yang diinput wajib memiliki tautan (URL) publikasi yang aktif dan dapat diakses publik.',
        'Pastikan memilih kategori jenis karya (Artikel Berita, Konten Berita, Desain/Poster, atau Dokumentasi) yang sesuai.',
        'Karya otomatis tercatat pada periode semester yang sedang aktif saat karya disimpan.',
        'Satu tautan karya tidak dapat didaftarkan dua kali untuk menjaga keaslian rekapitulasi portofolio.',
        'Hanya karya berstatus Valid yang akan ditampilkan pada lembar Portofolio Cetak / PDF resmi PontianakHitz.',
    ];
@endphp

<x-app-layout title="Dashboard">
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
                <h1 class="text-base font-bold tracking-tight sm:text-lg">
                    Halo, {{ $student->user->name }}
                </h1>
                <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-blue-100">
                    <span class="inline-flex items-center gap-1">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        Email: <strong>{{ $student->user->email }}</strong>
                    </span>
                    <span>•</span>
                    <span class="inline-flex items-center gap-1">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                        NIM: <strong>{{ $student->nim }}</strong>
                    </span>
                    @if ($student->prodi)
                        <span>•</span>
                        <span>{{ $student->prodi }}{{ $student->angkatan ? ' ('.$student->angkatan.')' : '' }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('works.create') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#1e3a8a] shadow-xs transition hover:bg-blue-50"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                + Tambah Karya
            </a>
            <a
                href="{{ route('portfolio.show', $student) }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-white/30 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20"
            >
                Lihat Portofolio
            </a>
        </div>
    </div>

    {{-- Top 3 Summary Stats --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Karya" :value="$stats['works']" hint="Semua periode" color="blue" icon="file-text" />
        <x-stat-card label="Karya Bulan Ini" :value="$stats['works_this_month']" :hint="now()->translatedFormat('F Y')" color="amber" icon="calendar" />
        <x-stat-card
            label="Periode Aktif"
            :value="$activePeriod?->name ?? '—'"
            :hint="$activePeriod ? $activePeriod->starts_on->format('d/m/Y').' – '.$activePeriod->ends_on->format('d/m/Y') : 'Belum ada periode aktif'"
            color="emerald"
            icon="award"
        />
    </div>

    {{-- Main 2-Column Content Grid (E-Learning style) --}}
    <div class="grid items-start gap-6 lg:grid-cols-12">
        {{-- Left Column: Student Profile Card + Panduan Mahasiswa + Ringkasan Jenis --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-4 dark:border-slate-800 dark:bg-slate-900">
            <div class="h-24 bg-gradient-to-r from-[#1e3a8a] to-[#1d4ed8]"></div>

            <div class="px-6 pb-6">
                <div class="relative mx-auto -mt-10 flex size-20 items-center justify-center rounded-full border-4 border-white bg-[#1e40af] text-2xl font-bold text-white shadow-md dark:border-slate-900">
                    {{ $initials }}
                    <span class="absolute right-0.5 bottom-0.5 size-4 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900"></span>
                </div>

                <div class="mt-3 text-center">
                    <h2 class="text-base font-bold text-slate-800 uppercase dark:text-white">
                        {{ $student->user->name }}
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        {{ $student->prodi ?? 'Mahasiswa PontianakHitz' }}{{ $student->angkatan ? ' · Angkatan '.$student->angkatan : '' }}
                    </p>
                    <div class="mt-2.5 inline-block rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1 text-[11px] font-bold text-[#1e40af] dark:border-blue-900 dark:bg-blue-950/50 dark:text-blue-300">
                        NIM: {{ $student->nim }}
                    </div>
                </div>

                <div class="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="flex items-center gap-1.5 text-[11px] font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                            <svg class="size-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            Panduan Mahasiswa
                        </span>
                        <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500 dark:border-slate-700 dark:bg-slate-800">
                            Empowering
                        </span>
                    </div>

                    <div class="space-y-2.5">
                        <a
                            href="{{ route('works.create') }}"
                            class="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                        >
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                                </span>
                                <div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">Input Karya Baru</div>
                                    <div class="text-[11px] text-slate-400">Catat publikasi artikel &amp; konten</div>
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
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">Daftar Karyaku</div>
                                    <div class="text-[11px] text-slate-400">Pantau status validasi karya</div>
                                </div>
                            </div>
                            <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>

                        <a
                            href="{{ route('portfolio.show', $student) }}"
                            class="flex items-center justify-between rounded-xl border border-slate-200 p-3 transition hover:border-emerald-300 hover:bg-emerald-50/40 dark:border-slate-800 dark:hover:bg-slate-800"
                        >
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                </span>
                                <div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">Portofolio Cetak / PDF</div>
                                    <div class="text-[11px] text-slate-400">Unduh rekap resmi beasiswa</div>
                                </div>
                            </div>
                            <svg class="size-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Breakdown per Jenis Karya --}}
                <div class="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <div class="mb-3 text-[11px] font-bold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Sebaran Jenis Karya
                    </div>
                    <div class="space-y-2">
                        @foreach ($stats['types'] as $type)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2 text-xs dark:bg-slate-800/70">
                                <span class="font-medium text-slate-600 dark:text-slate-300">{{ $type['type']->label() }}</span>
                                <span class="rounded-md bg-white px-2 py-0.5 font-bold text-[#1e40af] shadow-2xs dark:bg-slate-900 dark:text-blue-300">
                                    {{ $type['total'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: 3 Colored Shortcut Cards + Karya Terakhirku + Ketentuan --}}
        <div class="space-y-6 lg:col-span-8">
            <div class="grid gap-4 md:grid-cols-3">
                {{-- Card 1 --}}
                <div class="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-[#3b82f6] bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-[#3b82f6] dark:bg-slate-900">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M8 12h8"/><path d="M12 8v8"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Tambah Karya</h3>
                                <p class="text-[11px] text-slate-400">{{ $activePeriod?->name ?? 'Periode Belum Aktif' }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Kirim tautan karya publikasi baru agar otomatis tercatat pada portofolio semester ini.
                        </p>
                    </div>
                    <a
                        href="{{ route('works.create') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50/50 py-2 text-xs font-semibold text-[#1e40af] transition hover:bg-blue-100/70 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300"
                    >
                        Input Karya Baru
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Card 2 --}}
                <div class="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-amber-400 bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-amber-400 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Arsip Karya</h3>
                                <p class="text-[11px] text-slate-400">{{ $stats['works'] }} Karya Tersimpan</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Telusuri seluruh karya yang sudah dikumpulkan berdasarkan periode maupun kategori.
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

                {{-- Card 3 --}}
                <div class="flex flex-col justify-between rounded-2xl border border-t-[3px] border-slate-200 border-t-emerald-500 bg-white p-5 shadow-xs dark:border-slate-800 dark:border-t-emerald-500 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Portofolio Resmi</h3>
                                <p class="text-[11px] text-slate-400">Siap Cetak / PDF</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            Lihat dan cetak dokumen portofolio karya tervalidasi untuk pelaporan beasiswa.
                        </p>
                    </div>
                    <a
                        href="{{ route('portfolio.show', $student) }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50/50 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100/70 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300"
                    >
                        Buka Portofolio
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            {{-- Karya Terakhirku Table --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800 sm:text-base dark:text-white">Karya Terakhirku</h2>
                        <p class="text-xs text-slate-400">5 publikasi karya terbaru yang kamu catat</p>
                    </div>
                    <a href="{{ route('works.index') }}" class="rounded-full bg-[#eef4ff] px-3 py-1 text-xs font-bold text-[#1e40af] transition hover:bg-blue-100 dark:bg-blue-950/60 dark:text-blue-300">
                        Semua karya →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Karya</th>
                                <th class="px-4 py-3">Jenis</th>
                                <th class="px-4 py-3">Terbit</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($recentWorks as $work)
                                <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td class="px-4 py-3">
                                        <a href="{{ $work->url }}" target="_blank" rel="noopener" class="font-semibold text-slate-800 hover:text-[#1e40af] dark:text-white dark:hover:text-blue-400">
                                            {{ $work->title }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $work->platform }}{{ $work->period ? ' · '.$work->period->name : '' }}
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $work->type->label() }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $work->published_at?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge :color="$work->status->value === 'approved' ? 'emerald' : 'rose'">
                                            {{ $work->status->label() }}
                                        </x-badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada karya. Yuk mulai dengan menambahkan karya pertamamu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Numbered Rules Card (E-Learning bottom-right style) --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 sm:text-base dark:text-white">
                                Ketentuan Pendataan Karya &amp; Portofolio
                            </h3>
                            <p class="text-xs text-slate-400">
                                Panduan yang wajib diperhatikan pada PH Karya PontianakHitz
                            </p>
                        </div>
                    </div>
                    <span class="rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-bold text-white">
                        Wajib
                    </span>
                </div>

                <div class="mt-3 divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($empoweringRules as $index => $rule)
                        <div class="flex items-center gap-3.5 py-3 text-xs text-slate-700 sm:text-[13px] dark:text-slate-300">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#2563eb] text-xs font-bold text-white">
                                {{ $index + 1 }}
                            </span>
                            <span>{{ $rule }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
