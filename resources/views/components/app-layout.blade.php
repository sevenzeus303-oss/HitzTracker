@props(['title' => 'PH Karya'])

@php
    $user = auth()->user();
    $isPengurus = $user->isPengurus();
    $student = $user->student;
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PH';
    $identityLabel = $isPengurus ? 'Pengurus PH' : ('NIM '.($student?->nim ?? '—'));
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | PH Karya PontianakHitz</title>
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
<body class="min-h-full bg-background font-sans text-foreground antialiased print:bg-white print:text-slate-900">
    <div data-app-shell data-sidebar-state="expanded" class="flex min-h-svh w-full">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            data-sidebar-backdrop
            class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-xs lg:hidden print:hidden"
        ></div>

        {{-- Mobile Slide-Over Sidebar --}}
        <aside
            data-mobile-sidebar
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:hidden dark:border-slate-800 dark:bg-[#111827] print:hidden"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-100 px-3 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-xl px-1.5 py-1">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl dark:bg-white dark:p-1">
                        <img src="/logo-pontianakhitz.png" alt="Logo PontianakHitz" class="aspect-square size-9 shrink-0 object-contain dark:size-full">
                    </span>
                    <div class="grid text-left">
                        <span class="truncate text-base leading-tight font-extrabold tracking-tight text-[#1e3a8a] dark:text-white">
                            PH Karya
                        </span>
                        <span class="truncate text-[10px] font-semibold tracking-wider text-slate-400 uppercase">
                            {{ $isPengurus ? 'Portal Pengurus' : 'Portal Mahasiswa' }}
                        </span>
                    </div>
                </a>
                <button
                    type="button"
                    data-mobile-sidebar-close
                    aria-label="Tutup menu"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-3 py-4">
                <div class="mb-2 px-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                    Menu Utama
                </div>

                <nav class="space-y-2">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="grid">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('works.index')" :active="request()->routeIs('works.index')" icon="file-text">
                        Daftar Karya
                    </x-nav-link>

                    @if ($isPengurus)
                        <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')" icon="users">
                            Mahasiswa
                        </x-nav-link>
                        <x-nav-link :href="route('periods.index')" :active="request()->routeIs('periods.*')" icon="calendar">
                            Periode
                        </x-nav-link>
                        <x-nav-link :href="route('export.works')" :active="false" icon="download">
                            Export CSV
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('works.create')" :active="request()->routeIs('works.create')" icon="plus">
                            Tambah Karya
                        </x-nav-link>
                        @if ($student)
                            <x-nav-link :href="route('portfolio.show', $student)" :active="request()->routeIs('portfolio.*')" icon="award">
                                Portofolio
                            </x-nav-link>
                        @endif
                    @endif

                    <div class="my-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40"
                            >
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <polyline points="16 17 21 12 16 7" />
                                        <line x1="21" x2="9" y1="12" y2="12" />
                                    </svg>
                                </span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </aside>

        {{-- Desktop Collapsible Sidebar (E-Learning AppSidebar style) --}}
        <aside
            data-desktop-sidebar
            class="sticky top-0 hidden h-svh w-64 shrink-0 flex-col border-r border-slate-200 bg-white transition-[width] duration-200 lg:flex dark:border-slate-800 dark:bg-[#111827] print:hidden"
        >
            <div data-sidebar-header class="flex h-16 items-center border-b border-slate-100 px-3 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-xl px-1.5 py-1">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl dark:bg-white dark:p-1">
                        <img src="/logo-pontianakhitz.png" alt="Logo PontianakHitz" class="aspect-square size-9 shrink-0 object-contain dark:size-full">
                    </span>
                    <div data-sidebar-label class="grid flex-1 text-left">
                        <span class="truncate text-base leading-tight font-extrabold tracking-tight text-[#1e3a8a] dark:text-white">
                            PH Karya
                        </span>
                        <span class="truncate text-[10px] font-semibold tracking-wider text-slate-400 uppercase">
                            {{ $isPengurus ? 'Portal Pengurus' : 'Portal Mahasiswa' }}
                        </span>
                    </div>
                </a>
            </div>

            <div class="flex-1 overflow-y-auto px-3 py-4">
                <div data-sidebar-label class="mb-2 px-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                    Menu Utama
                </div>

                <nav class="space-y-2">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="grid">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('works.index')" :active="request()->routeIs('works.index')" icon="file-text">
                        Daftar Karya
                    </x-nav-link>

                    @if ($isPengurus)
                        <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')" icon="users">
                            Mahasiswa
                        </x-nav-link>
                        <x-nav-link :href="route('periods.index')" :active="request()->routeIs('periods.*')" icon="calendar">
                            Periode
                        </x-nav-link>
                        <x-nav-link :href="route('export.works')" :active="false" icon="download">
                            Export CSV
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('works.create')" :active="request()->routeIs('works.create')" icon="plus">
                            Tambah Karya
                        </x-nav-link>
                        @if ($student)
                            <x-nav-link :href="route('portfolio.show', $student)" :active="request()->routeIs('portfolio.*')" icon="award">
                                Portofolio
                            </x-nav-link>
                        @endif
                    @endif

                    <div class="my-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                data-sidebar-item
                                title="Keluar"
                                class="flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40"
                            >
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/60 dark:text-rose-400">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <polyline points="16 17 21 12 16 7" />
                                        <line x1="21" x2="9" y1="12" y2="12" />
                                    </svg>
                                </span>
                                <span data-sidebar-label class="truncate">Keluar</span>
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex min-w-0 flex-1 flex-col overflow-x-clip">
            {{-- Top Header (E-Learning AppSidebarHeader style) --}}
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 dark:border-slate-800 dark:bg-slate-900 print:hidden">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        data-sidebar-toggle
                        aria-label="Toggle Sidebar"
                        class="flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M9 3v18" />
                        </svg>
                    </button>

                    <div class="leading-tight">
                        <div class="text-[10px] font-semibold tracking-wider text-slate-400 uppercase">
                            {{ $isPengurus ? 'Portal Empowering Pengurus' : 'Portal Empowering Mahasiswa' }}
                        </div>
                        <div class="mt-0.5 flex items-center gap-1.5 text-xs font-bold text-slate-800 sm:text-sm dark:text-white">
                            <span class="size-2 rounded-full bg-emerald-500"></span>
                            <span>PontianakHitz</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    {{-- Dark/Light Mode Toggle --}}
                    <button
                        type="button"
                        data-theme-toggle
                        aria-label="Toggle theme"
                        class="flex size-9 items-center justify-center rounded-full border border-slate-200 text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                    >
                        <svg data-theme-icon-sun class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2" /><path d="M12 20v2" />
                            <path d="m4.93 4.93 1.41 1.41" /><path d="m17.66 17.66 1.41 1.41" />
                            <path d="M2 12h2" /><path d="M20 12h2" />
                            <path d="m6.34 17.66-1.41 1.41" /><path d="m19.07 4.93-1.41 1.41" />
                        </svg>
                        <svg data-theme-icon-moon class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                    </button>

                    {{-- User Pill Dropdown --}}
                    <div data-dropdown class="relative">
                        <button
                            type="button"
                            data-dropdown-trigger
                            aria-expanded="false"
                            class="flex items-center gap-2.5 rounded-full border border-slate-200 bg-slate-50/80 py-1 pr-2.5 pl-4 text-left transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700/70"
                        >
                            <div class="hidden leading-tight sm:block">
                                <div class="text-xs font-bold text-slate-800 uppercase dark:text-white">
                                    {{ $user->name }}
                                </div>
                                <div class="text-right text-[10px] font-medium text-slate-400">
                                    {{ $identityLabel }}
                                </div>
                            </div>
                            <div class="flex size-8 items-center justify-center rounded-lg bg-[#1e40af] text-xs font-bold text-white">
                                {{ $initials }}
                            </div>
                            <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div
                            data-dropdown-menu
                            class="absolute right-0 z-50 mt-2 hidden w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg dark:border-slate-700 dark:bg-slate-900"
                        >
                            <div class="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                <p class="truncate text-xs font-bold text-slate-800 dark:text-white">{{ $user->name }}</p>
                                <p class="truncate text-[11px] text-slate-400">{{ $user->email }}</p>
                            </div>

                            <div class="py-1">
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800"
                                >
                                    <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                                    Dashboard
                                </a>

                                @if (! $isPengurus && $student)
                                    <a
                                        href="{{ route('portfolio.show', $student) }}"
                                        class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800"
                                    >
                                        <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                        Portofolio Saya
                                    </a>
                                @elseif ($isPengurus)
                                    <a
                                        href="{{ route('students.index') }}"
                                        class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800"
                                    >
                                        <svg class="size-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                        Kelola Mahasiswa
                                    </a>
                                @endif
                            </div>

                            <div class="border-t border-slate-100 pt-1 dark:border-slate-800">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40"
                                    >
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 p-4 sm:p-6 print:max-w-none print:p-0">
                @if (session('status'))
                    <div class="flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300 print:hidden">
                        <svg class="size-4 shrink-0 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300 print:hidden">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
