@php
    $summary = $works->countBy(fn ($work) => $work->type->label());
@endphp

<x-app-layout title="Portofolio">
    {{-- Top Non-Print Action Toolbar (E-Learning print page style) --}}
    <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
        <div>
            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#1e40af] dark:text-slate-400 dark:hover:text-blue-400"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
                Kembali ke Dashboard
            </a>
            <h1 class="mt-2 text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                Portofolio Mahasiswa
            </h1>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                Dokumen rekapitulasi karya resmi yang siap dicetak atau disimpan sebagai PDF (A4).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('portfolio.show', $student) }}" class="flex items-center gap-2">
                <label for="period" class="text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">
                    Periode
                </label>
                <select
                    id="period"
                    name="period"
                    onchange="this.form.submit()"
                    class="h-10 rounded-xl border border-slate-200 bg-white px-3 text-sm font-medium text-slate-700 shadow-2xs outline-none focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                >
                    @foreach ($periods as $period)
                        <option value="{{ $period->id }}" @selected($selectedPeriod?->id === $period->id)>{{ $period->name }}</option>
                    @endforeach
                    @if ($periods->isEmpty())
                        <option value="">Belum ada karya</option>
                    @endif
                </select>
            </form>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-[#1e40af] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1e3a8a] sm:text-sm"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- Printable Sheet --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 dark:border-slate-800 dark:bg-slate-900 print:rounded-none print:border-0 print:bg-white print:p-0 print:text-slate-900 print:shadow-none">
        <header class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-slate-200 pb-5 dark:border-slate-800 print:border-slate-800">
            <div class="flex items-center gap-3.5">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl dark:bg-white dark:p-1 print:bg-transparent print:p-0">
                    <img src="/logo-pontianakhitz.png" alt="Logo PontianakHitz" class="size-12 object-contain dark:size-full print:size-12">
                </span>
                <div>
                    <p class="text-lg leading-tight font-extrabold tracking-tight text-[#1e3a8a] dark:text-white print:text-slate-900">
                        PontianakHitz
                    </p>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 print:text-slate-600">
                        Organisasi Mahasiswa Penerima Beasiswa · PH Karya Empowering
                    </p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[11px] font-bold tracking-wider text-[#1e40af] uppercase dark:text-blue-400 print:text-slate-700">
                    Portofolio Karya
                </p>
                <p class="mt-0.5 text-sm font-bold text-slate-800 dark:text-white print:text-slate-900">
                    {{ $selectedPeriod?->name ?? 'Semua Periode' }}
                </p>
                <p class="text-xs text-slate-400 print:text-slate-600">
                    Total: {{ $works->count() }} karya tervalidasi
                </p>
            </div>
        </header>

        <section class="mt-6 grid gap-4 rounded-xl border border-slate-100 bg-slate-50/70 p-4 sm:grid-cols-2 lg:grid-cols-4 dark:border-slate-800 dark:bg-slate-800/50 print:border-slate-300 print:bg-white">
            <div>
                <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">Nama Mahasiswa</p>
                <p class="mt-0.5 text-sm font-bold text-slate-800 dark:text-white print:text-slate-900">{{ $student->user->name }}</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">NIM</p>
                <p class="mt-0.5 font-mono text-sm font-semibold text-slate-800 dark:text-slate-200 print:text-slate-900">{{ $student->nim }}</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">Program Studi</p>
                <p class="mt-0.5 text-sm font-medium text-slate-700 dark:text-slate-200 print:text-slate-900">{{ $student->prodi ?? '—' }}</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase print:text-slate-500">Angkatan</p>
                <p class="mt-0.5 text-sm font-medium text-slate-700 dark:text-slate-200 print:text-slate-900">{{ $student->angkatan ?? '—' }}</p>
            </div>
        </section>

        <section class="mt-6">
            <h2 class="text-xs font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400 print:text-slate-700">
                Ringkasan per Jenis Karya
            </h2>
            <div class="mt-2.5 flex flex-wrap gap-2">
                @forelse ($summary as $label => $total)
                    <span class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-[#eef4ff] px-3 py-1.5 text-xs font-semibold text-[#1e3a8a] dark:border-blue-900/60 dark:bg-blue-950/50 dark:text-blue-200 print:border-slate-300 print:bg-slate-50 print:text-slate-800">
                        {{ $label }}
                        <span class="rounded-md bg-white px-1.5 py-0.5 font-bold text-[#1e40af] shadow-2xs dark:bg-slate-900 dark:text-blue-300 print:border print:border-slate-200 print:text-slate-900">
                            {{ $total }}
                        </span>
                    </span>
                @empty
                    <span class="text-sm text-slate-500 dark:text-slate-400">Belum ada karya pada periode ini.</span>
                @endforelse
            </div>
        </section>

        <section class="mt-6">
            <h2 class="text-xs font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400 print:text-slate-700">
                Daftar Karya Tervalidasi
            </h2>

            <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800 print:rounded-none print:border-slate-400">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800 print:divide-slate-400">
                    <thead class="bg-slate-50/80 text-left text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:bg-slate-800/60 dark:text-slate-400 print:bg-slate-100 print:text-slate-800">
                        <tr>
                            <th class="px-3.5 py-2.5">No</th>
                            <th class="px-3.5 py-2.5">Judul Karya</th>
                            <th class="px-3.5 py-2.5">Jenis</th>
                            <th class="px-3.5 py-2.5">Platform</th>
                            <th class="px-3.5 py-2.5">Tanggal</th>
                            <th class="px-3.5 py-2.5">Link Publikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 print:divide-slate-300">
                        @forelse ($works as $index => $work)
                            <tr>
                                <td class="px-3.5 py-2.5 text-slate-500 dark:text-slate-400 print:text-slate-700">{{ $index + 1 }}</td>
                                <td class="px-3.5 py-2.5 font-semibold text-slate-800 dark:text-white print:text-slate-900">{{ $work->title }}</td>
                                <td class="whitespace-nowrap px-3.5 py-2.5 text-slate-600 dark:text-slate-300 print:text-slate-800">{{ $work->type->label() }}</td>
                                <td class="whitespace-nowrap px-3.5 py-2.5 text-slate-600 dark:text-slate-300 print:text-slate-800">{{ $work->platform }}</td>
                                <td class="whitespace-nowrap px-3.5 py-2.5 text-slate-600 dark:text-slate-300 print:text-slate-800">{{ $work->published_at?->format('d/m/Y') }}</td>
                                <td class="px-3.5 py-2.5">
                                    <a
                                        href="{{ $work->url }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="break-all text-xs font-medium text-[#1e40af] underline hover:text-[#2563eb] dark:text-blue-400 print:text-slate-800"
                                    >
                                        {{ $work->url }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3.5 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                                    Belum ada karya yang tercatat pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="mt-10 flex flex-wrap items-end justify-between gap-6 border-t border-slate-200 pt-6 dark:border-slate-800 print:border-slate-400">
            <p class="text-xs text-slate-500 dark:text-slate-400 print:text-slate-600">
                Dicetak pada {{ now()->translatedFormat('d F Y') }} melalui Portal Empowering PH Karya PontianakHitz.
            </p>
            <div class="text-center text-sm">
                <p class="text-slate-600 dark:text-slate-300 print:text-slate-800">Pontianak, {{ now()->translatedFormat('d F Y') }}</p>
                <p class="mt-1 font-medium text-slate-700 dark:text-slate-200 print:text-slate-800">Pengurus PontianakHitz</p>
                <div class="mt-16 w-48 border-t border-slate-400"></div>
            </div>
        </footer>
    </div>
</x-app-layout>
