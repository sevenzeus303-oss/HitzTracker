<x-app-layout title="Mahasiswa">
    {{-- Header (E-Learning Kelola Akun header style) --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <svg class="size-6 text-[#1e40af] dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                    Mahasiswa
                </h1>
                <span class="rounded-full bg-emerald-600 px-2.5 py-0.5 text-xs font-bold text-white">
                    {{ $students->total() }} Akun
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                Kelola akun, data akademik, dan status aktif anggota mahasiswa PontianakHitz.
            </p>
        </div>
    </div>

    {{-- Collapsible Add Student Card --}}
    <details
        @if ($errors->any()) open @endif
        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900"
    >
        <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-3.5 text-sm font-bold text-slate-800 transition hover:bg-slate-50/70 dark:text-white dark:hover:bg-slate-800/60 [&::-webkit-details-marker]:hidden">
            <span class="flex items-center gap-2.5">
                <span class="flex size-8 items-center justify-center rounded-lg bg-[#1e40af] text-white shadow-2xs">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                </span>
                <span>Tambah Mahasiswa Baru</span>
            </span>
            <span class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-500 group-open:hidden dark:border-slate-700 dark:text-slate-300">
                Buka Form
            </span>
            <span class="hidden rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-500 group-open:inline dark:border-slate-700 dark:text-slate-300">
                Tutup Form
            </span>
        </summary>

        <form method="POST" action="{{ route('students.store') }}" class="border-t border-slate-100 p-5 sm:p-6 dark:border-slate-800">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="grid gap-1.5">
                    <label for="name" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        placeholder="Contoh: Aulia Rahma"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-1.5">
                    <label for="email" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="nama@pontianakhitz.id"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-1.5">
                    <label for="nim" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        NIM <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="nim"
                        name="nim"
                        type="text"
                        value="{{ old('nim') }}"
                        required
                        placeholder="H10712301"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-1.5">
                    <label for="prodi" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Program Studi
                    </label>
                    <input
                        id="prodi"
                        name="prodi"
                        type="text"
                        value="{{ old('prodi') }}"
                        placeholder="Ilmu Komunikasi"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-1.5">
                    <label for="angkatan" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Angkatan
                    </label>
                    <input
                        id="angkatan"
                        name="angkatan"
                        type="text"
                        value="{{ old('angkatan') }}"
                        maxlength="4"
                        placeholder="2024"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-1.5">
                    <label for="phone" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        No. HP / WhatsApp
                    </label>
                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        value="{{ old('phone') }}"
                        placeholder="0812xxxxxxxx"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                </div>

                <div class="grid gap-1.5 sm:col-span-2 lg:col-span-1">
                    <label for="password" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Password Awal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="text"
                        required
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 text-sm text-slate-800 outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    <p class="text-[11px] text-slate-400">Minimal 8 karakter. Berikan ke mahasiswa untuk login.</p>
                </div>
            </div>

            <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#1e40af] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1e3a8a]"
                >
                    Simpan Mahasiswa
                </button>
            </div>
        </form>
    </details>

    {{-- Search Bar (E-Learning Filter Bar style) --}}
    <form
        method="GET"
        action="{{ route('students.index') }}"
        class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-xs dark:border-slate-800 dark:bg-slate-900"
    >
        <div class="relative min-w-60 flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input
                name="q"
                type="search"
                value="{{ request('q') }}"
                placeholder="Cari nama mahasiswa atau NIM..."
                aria-label="Cari nama atau NIM"
                class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50/70 pr-3 pl-9 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>

        <button
            type="submit"
            class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:text-[#1e40af] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
        >
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            Cari
        </button>

        @if (request()->filled('q'))
            <a
                href="{{ route('students.index') }}"
                class="inline-flex h-10 items-center rounded-xl px-3 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-800"
            >
                Reset
            </a>
        @endif
    </form>

    {{-- Students Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold tracking-wide text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Akun Mahasiswa</th>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Program Studi</th>
                        <th class="px-4 py-3 text-center">Karya</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($students as $student)
                        <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-800 dark:text-white">
                                    {{ $student->user->name }}
                                </div>
                                <div class="mt-0.5 flex items-center gap-1 text-[11px] text-slate-500 dark:text-slate-400">
                                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                    {{ $student->user->email }}
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs font-medium text-slate-600 dark:text-slate-300">
                                {{ $student->nim }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300">
                                {{ $student->prodi ?? '—' }}
                                @if ($student->angkatan)
                                    <span class="text-xs text-slate-400">· {{ $student->angkatan }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex min-w-8 justify-center rounded-lg bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#1e40af] dark:bg-blue-950/60 dark:text-blue-300">
                                    {{ $student->works_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge :color="$student->is_active ? 'emerald' : 'amber'">
                                    {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('portfolio.show', $student) }}"
                                        class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-[#1e40af] dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                    >
                                        Portofolio
                                    </a>

                                    <form method="POST" action="{{ route('students.update', $student) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_active" value="{{ $student->is_active ? 0 : 1 }}">
                                        <button
                                            type="submit"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold transition {{ $student->is_active ? 'text-amber-600 hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-950/40' : 'text-emerald-700 hover:bg-emerald-50 dark:text-emerald-300 dark:hover:bg-emerald-950/40' }}"
                                        >
                                            {{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500 dark:text-slate-400">
                                Belum ada mahasiswa yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 dark:border-slate-800">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Menampilkan {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} dari {{ $students->total() }} mahasiswa
            </p>
            @if ($students->hasPages())
                <div>
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
