<x-app-layout title="Periode">
    <div>
        <div class="flex flex-wrap items-center gap-2.5">
            <svg class="size-6 text-[#1e40af] dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 2v4" />
                <path d="M16 2v4" />
                <rect width="18" height="18" x="3" y="4" rx="2" />
                <path d="M3 10h18" />
            </svg>
            <h1 class="text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                Periode
            </h1>
            <span class="rounded-full bg-emerald-600 px-2.5 py-0.5 text-xs font-bold text-white">
                {{ $periods->count() }} Periode
            </span>
        </div>
        <p class="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
            Periode digunakan untuk mengelompokkan karya mahasiswa per semester. Hanya satu periode yang aktif pada satu waktu.
        </p>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-5">
        {{-- Left Form Card --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-bold text-slate-800 sm:text-base dark:text-white">Tambah Periode Baru</h2>
                <p class="text-xs text-slate-400">Buat rentang tanggal pendataan semester</p>
            </div>

            <form method="POST" action="{{ route('periods.store') }}" class="space-y-4 p-5">
                @csrf

                <div class="grid gap-1.5">
                    <label for="name" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Nama Periode <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        placeholder="Ganjil 2026/2027"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="grid gap-1.5">
                        <label for="starts_on" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                            Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="starts_on"
                            name="starts_on"
                            type="date"
                            value="{{ old('starts_on') }}"
                            required
                            class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        >
                    </div>

                    <div class="grid gap-1.5">
                        <label for="ends_on" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                            Selesai <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="ends_on"
                            name="ends_on"
                            type="date"
                            value="{{ old('ends_on') }}"
                            required
                            class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        >
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-2.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="size-4 rounded border-slate-300 text-[#1e40af] focus:ring-[#2563eb]"
                    >
                    <span>Langsung jadikan sebagai periode aktif</span>
                </label>

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-[#1e40af] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1e3a8a]"
                >
                    Simpan Periode
                </button>
            </form>
        </section>

        {{-- Right Periods List Card --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs lg:col-span-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-bold text-slate-800 sm:text-base dark:text-white">Daftar Periode</h2>
                <p class="text-xs text-slate-400">Riwayat periode pendataan karya PontianakHitz</p>
            </div>

            <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($periods as $period)
                    <li class="flex flex-col gap-3 px-5 py-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-slate-800/40">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-bold text-slate-800 dark:text-white">{{ $period->name }}</p>
                                @if ($period->is_active)
                                    <x-badge color="emerald">Aktif</x-badge>
                                @else
                                    <x-badge color="slate">Arsip</x-badge>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $period->starts_on->format('d/m/Y') }} – {{ $period->ends_on->format('d/m/Y') }}
                                · <strong class="text-slate-700 dark:text-slate-200">{{ $period->works_count }}</strong> karya tercatat
                            </p>
                        </div>

                        @unless ($period->is_active)
                            <form method="POST" action="{{ route('periods.activate', $period) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="rounded-xl border border-blue-200 bg-blue-50/60 px-3.5 py-2 text-xs font-semibold text-[#1e40af] transition hover:bg-blue-100 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-300"
                                >
                                    Jadikan Aktif
                                </button>
                            </form>
                        @endunless
                    </li>
                @empty
                    <li class="px-5 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                        Belum ada periode. Tambahkan periode pertama melalui form di sebelah kiri.
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>
