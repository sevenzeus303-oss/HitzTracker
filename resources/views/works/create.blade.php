<x-app-layout title="Tambah Karya">
    <div class="mx-auto w-full max-w-3xl space-y-6">
        <div>
            <a
                href="{{ route('works.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-[#1e40af] dark:text-slate-400 dark:hover:text-blue-400"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
                Kembali ke Daftar Karya
            </a>
            <h1 class="mt-2 text-xl font-extrabold tracking-tight text-slate-800 sm:text-2xl dark:text-white">
                Tambah Karya
            </h1>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                Catat publikasi karya kreatifmu agar otomatis terdata dalam portofolio PontianakHitz.
            </p>
        </div>

        @if ($activePeriod)
            <div class="flex items-center gap-3 rounded-2xl border border-blue-200 bg-[#eef4ff] px-4 py-3 text-xs text-[#1e3a8a] sm:text-sm dark:border-blue-900/60 dark:bg-blue-950/50 dark:text-blue-200">
                <svg class="size-5 shrink-0 text-[#1e40af] dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                <span>
                    Karya akan dicatat pada periode <strong class="font-bold">{{ $activePeriod->name }}</strong>
                    ({{ $activePeriod->starts_on->format('d/m/Y') }} – {{ $activePeriod->ends_on->format('d/m/Y') }}).
                </span>
            </div>
        @else
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800 sm:text-sm dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
                Belum ada periode aktif. Hubungi pengurus PH sebelum menambahkan karya.
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-800">
                <h2 class="text-base font-bold text-slate-800 dark:text-white">Detail Form Karya</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                    Isi informasi karya dan pastikan tautan publikasi dapat dibuka tanpa login khusus.
                </p>
            </div>

            <form method="POST" action="{{ route('works.store') }}" class="space-y-5 p-6">
                @csrf

                <div class="grid gap-1.5">
                    <label for="title" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Judul Karya <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        required
                        maxlength="150"
                        placeholder="Contoh: Liputan Kegiatan Bakti Sosial PontianakHitz"
                        class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-800 transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    @error('title') <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-1.5">
                        <label for="type" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                            Jenis Karya <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="type"
                            name="type"
                            required
                            class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-800 transition outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        >
                            <option value="">Pilih jenis karya</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                        @error('type') <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-1.5">
                        <label for="platform" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                            Platform Publikasi <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="platform"
                            name="platform"
                            type="text"
                            value="{{ old('platform') }}"
                            required
                            maxlength="50"
                            list="platform-options"
                            placeholder="Instagram, Website, TikTok..."
                            class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-800 transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        >
                        <datalist id="platform-options">
                            @foreach ($platforms as $platform)
                                <option value="{{ $platform }}"></option>
                            @endforeach
                        </datalist>
                        @error('platform') <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-1.5">
                    <label for="url" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Link Karya (URL) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="url"
                        name="url"
                        type="url"
                        value="{{ old('url') }}"
                        required
                        maxlength="500"
                        placeholder="https://instagram.com/p/..."
                        class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-800 transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    <p class="text-[11px] text-slate-400">Pastikan link dapat diakses publik (tidak dikunci/private).</p>
                    @error('url') <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-1.5 sm:max-w-xs">
                    <label for="published_at" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Tanggal Terbit <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="published_at"
                        name="published_at"
                        type="date"
                        value="{{ old('published_at', now()->format('Y-m-d')) }}"
                        max="{{ now()->format('Y-m-d') }}"
                        required
                        class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 text-sm text-slate-800 transition outline-none focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                    @error('published_at') <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="notes" class="text-xs font-semibold tracking-wider text-slate-600 uppercase dark:text-slate-300">
                        Catatan Peran <span class="font-normal text-slate-400 lowercase">(opsional)</span>
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        maxlength="1000"
                        placeholder="Peranmu pada karya ini, misalnya: penulis berita, desainer grafis, kameramen..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-800 transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:bg-white focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >{{ old('notes') }}</textarea>
                    @error('notes') <p class="text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-[#1e40af] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1e3a8a]"
                    >
                        Simpan Karya
                    </button>
                    <a
                        href="{{ route('works.index') }}"
                        class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-800"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
