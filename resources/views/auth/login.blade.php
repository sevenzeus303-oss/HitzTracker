<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | PH Karya PontianakHitz</title>
    <link rel="icon" href="/favicon.ico?v=1" sizes="any">
    <link rel="icon" href="/favicon.png?v=1" type="image/png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=1">
    <script>
        (() => {
            const stored = localStorage.getItem('appearance') || 'light';
            const dark = stored === 'dark' || (stored === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="relative flex min-h-svh items-center justify-center overflow-hidden bg-gradient-to-br from-[#1e1b4b] via-[#283a5a] to-[#1d4ed8] px-4 py-10">
        {{-- Decorative translucent background circles --}}
        <div class="pointer-events-none absolute -top-20 -left-20 size-72 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute right-[-60px] bottom-14 size-52 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute top-[40%] left-[10%] size-32 rounded-full bg-[#47b2e4]/15"></div>

        <div class="relative z-10 flex w-full max-w-5xl flex-col items-center justify-center gap-10 lg:flex-row lg:gap-14">
            {{-- Left Branding Panel (E-Learning AuthSimpleLayout style) --}}
            <div class="hidden max-w-sm flex-col text-white lg:flex lg:animate-[float-up-down_3s_ease-in-out_infinite_alternate-reverse]">
                <div class="mb-6 inline-flex items-center gap-3">
                    <div class="flex size-16 items-center justify-center rounded-2xl bg-white p-2 shadow-lg">
                        <img src="/logo-pontianakhitz.png" alt="Logo PontianakHitz" class="size-full object-contain">
                    </div>
                    <div class="flex size-16 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm">
                        <svg class="size-9 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="6" />
                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
                        </svg>
                    </div>
                </div>

                <h2 class="mb-2 text-5xl font-bold tracking-tight">
                    PH Karya
                </h2>
                <p class="text-lg leading-snug font-semibold text-white/90">
                    Portal Web Empowering
                    <br>
                    Mahasiswa PontianakHitz
                </p>
                <p class="mt-3 text-sm text-white/70">
                    {{ now()->translatedFormat('d F Y') }}
                </p>

                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-medium">
                        📰 Artikel &amp; Berita
                    </span>
                    <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-medium">
                        🎨 Konten Kreatif
                    </span>
                    <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-medium">
                        🎓 Portofolio Digital
                    </span>
                </div>
            </div>

            {{-- Right Glass Form Card --}}
            <div class="w-full max-w-md rounded-3xl bg-white/97 p-7 text-slate-800 shadow-2xl backdrop-blur-md sm:p-8 dark:bg-slate-900/95 dark:text-slate-100">
                <div class="mb-6 flex flex-col items-center text-center">
                    <div class="mb-3 flex items-center gap-2">
                        <span class="flex size-16 items-center justify-center rounded-2xl dark:bg-white dark:p-1.5">
                            <img src="/logo-pontianakhitz.png" alt="Logo PontianakHitz" class="size-16 object-contain drop-shadow-xs dark:size-full">
                        </span>
                    </div>
                    <span class="text-xs font-bold tracking-wider text-[#47b2e4] uppercase">
                        PontianakHitz
                    </span>
                    <h1 class="mt-1 text-xl font-bold text-[#37517e] dark:text-white">
                        Masuk Portal PH Karya
                    </h1>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Silakan masuk menggunakan email atau NIM PontianakHitz
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                    @csrf

                    <div class="grid gap-4">
                        <div class="grid gap-1.5">
                            <label for="login" class="text-xs font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400">
                                Email / NIM
                            </label>
                            <input
                                id="login"
                                name="login"
                                type="text"
                                value="{{ old('login') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan Email atau NIM (contoh: H10712301)"
                                class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-sm text-slate-800 shadow-2xs transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            >
                        </div>

                        <div class="grid gap-1.5">
                            <label for="password" class="text-xs font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400">
                                Password
                            </label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pr-10 pl-3.5 text-sm text-slate-800 shadow-2xs transition outline-none placeholder:text-slate-400 focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                >
                                <button
                                    type="button"
                                    data-password-toggle="password"
                                    aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-slate-600 dark:hover:text-slate-200"
                                >
                                    <svg data-eye-open class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg data-eye-closed class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                        <path d="m2 2 20 20" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-xs text-slate-600 dark:text-slate-300">
                                <input
                                    id="remember"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    class="size-4 rounded border-slate-300 text-[#1e40af] focus:ring-[#2563eb]"
                                >
                                <span>Ingat sesi masuk saya</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="mt-1 inline-flex h-11 w-full items-center justify-center rounded-xl bg-gradient-to-r from-[#37517e] to-[#2563eb] px-4 text-sm font-semibold tracking-wide text-white shadow-sm transition hover:opacity-95 focus:ring-2 focus:ring-[#2563eb]/40 focus:outline-none"
                        >
                            Masuk
                        </button>
                    </div>
                </form>

                @if (app()->environment('local'))
                    <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50/70 px-3.5 py-3 text-[11px] text-slate-600 dark:border-blue-900/50 dark:bg-blue-950/40 dark:text-slate-300">
                        <p class="font-bold text-[#1e40af] dark:text-blue-300">Akun Demo (Local)</p>
                        <p class="mt-1">Pengurus: <span class="font-mono">deni@pontianakhitz.test</span> / <span class="font-mono">password</span></p>
                        <p class="mt-0.5">Mahasiswa: <span class="font-mono">H10712301</span> / <span class="font-mono">password</span></p>
                    </div>
                @endif

                <p class="mt-6 text-center text-xs text-slate-400">
                    © {{ now()->year }} PontianakHitz · PH Karya
                </p>
            </div>
        </div>
    </div>
</body>
</html>
