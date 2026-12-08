@props(['label', 'value', 'hint' => null, 'color' => 'blue', 'icon' => 'chart'])

@php
    $iconClasses = match ($color) {
        'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300',
        'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300',
        'indigo' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300',
        default => 'bg-blue-50 text-[#1e40af] dark:bg-blue-950 dark:text-blue-300',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900']) }}>
    <div class="flex items-start gap-3.5">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $iconClasses }}">
            @switch($icon)
                @case('users')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    @break

                @case('file-text')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                        <path d="M10 9H8" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                    </svg>
                    @break

                @case('calendar')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 2v4" />
                        <path d="M16 2v4" />
                        <rect width="18" height="18" x="3" y="4" rx="2" />
                        <path d="M3 10h18" />
                    </svg>
                    @break

                @case('award')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="6" />
                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
                    </svg>
                    @break

                @default
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18" />
                        <path d="m19 9-5 5-4-4-3 3" />
                    </svg>
            @endswitch
        </span>

        <div class="min-w-0 flex-1">
            <p class="text-[11px] font-semibold tracking-wide text-slate-400 uppercase">{{ $label }}</p>
            <p class="mt-0.5 truncate text-xl font-extrabold text-slate-800 dark:text-white">{{ $value }}</p>
            @if ($hint)
                <p class="mt-0.5 truncate text-[11px] text-slate-500 dark:text-slate-400">{{ $hint }}</p>
            @endif
        </div>
    </div>
</div>
