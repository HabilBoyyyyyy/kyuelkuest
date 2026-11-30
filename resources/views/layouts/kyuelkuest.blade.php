<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'KyuelKuest' }} — KyuelKuest</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const saved = localStorage.getItem('kyuelkuest-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen w-full bg-bg text-text antialiased">
    @php
        $user = auth()->user();
        $activeLocale = app()->getLocale();
        $nextLocale = $activeLocale === 'en' ? 'id' : 'en';
    @endphp

    <div class="flex min-h-screen w-full pb-16 md:pb-0">
        {{-- Left App Rail (Tablet: 72px icon rail | Desktop: 220px full rail) --}}
        <aside class="hidden md:flex md:w-[72px] lg:w-[220px] shrink-0 flex-col justify-between border-r border-border bg-surface px-3 py-5 sticky top-0 h-screen">
            <div class="space-y-6">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center lg:justify-start px-1.5">
                    <x-brand-logo class="lg:flex hidden" />
                    <x-app-logo-icon class="h-7 w-7 lg:hidden" aria-label="KyuelKuest" />
                </a>

                <nav class="space-y-1.5" aria-label="Primary">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center justify-center lg:justify-start gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-surface-elevated hover:text-text' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        <span class="hidden lg:inline">{{ __('nav.dashboard') }}</span>
                    </a>

                    <a href="{{ route('roadmap') }}"
                       class="flex items-center justify-center lg:justify-start gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('roadmap') ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-surface-elevated hover:text-text' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                        <span class="hidden lg:inline">{{ __('nav.journey') }}</span>
                    </a>

                    <a href="{{ route('playground') }}"
                       class="flex items-center justify-center lg:justify-start gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('playground') ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-surface-elevated hover:text-text' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                        <span class="hidden lg:inline">{{ __('nav.playground') }}</span>
                    </a>

                    <a href="{{ route('games.index') }}"
                       class="flex items-center justify-center lg:justify-start gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('games.*') ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-surface-elevated hover:text-text' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span class="hidden lg:inline">{{ __('nav.games') }}</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center justify-center lg:justify-start gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-surface-elevated hover:text-text' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span class="hidden lg:inline">{{ __('nav.profile') }}</span>
                    </a>
                </nav>
            </div>

            <div class="space-y-2 border-t border-border pt-4">
                <div class="flex flex-col lg:flex-row items-center gap-2">
                    <form method="POST" action="{{ route('locale.switch', $nextLocale) }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full rounded-md border border-border bg-surface-elevated px-2.5 py-1.5 text-xs font-mono font-semibold text-text hover:border-primary cursor-pointer">
                            {{ strtoupper($activeLocale) }}
                        </button>
                    </form>
                    <button
                        type="button"
                        aria-label="{{ __('nav.switch_theme') }}"
                        onclick="const r=document.documentElement;const n=r.getAttribute('data-theme')==='dark'?'light':'dark';r.setAttribute('data-theme',n);localStorage.setItem('kyuelkuest-theme',n);"
                        class="w-full flex items-center justify-center rounded-md border border-border bg-surface-elevated px-2.5 py-1.5 text-xs font-medium text-text hover:border-primary cursor-pointer"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                    </button>
                </div>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center lg:justify-start gap-2 rounded-lg px-3 py-2 text-xs font-medium text-text-muted hover:bg-surface-elevated hover:text-danger cursor-pointer">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span class="hidden lg:inline">{{ __('nav.logout') }}</span>
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        {{-- Center Fluid Workspace + Right Companion Rail --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top Gamification HUD --}}
            <header class="w-full border-b border-border bg-surface/80 backdrop-blur px-4 sm:px-6 py-3 flex items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="md:hidden"><x-brand-logo /></a>
                    <span class="hidden md:inline font-mono text-xs uppercase tracking-widest text-text-muted">
                        {{ $title ?? __('learner.title') }}
                    </span>
                </div>

                @if ($user)
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface-elevated px-3 py-1 text-xs font-mono font-semibold text-xp tabular-nums">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c.5 3.5-2 5.5-2 8.5a4 4 0 1 0 8 0c0-3-2-5.5-6-8.5z"/></svg>
                            {{ $user->current_streak }}d
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface-elevated px-3 py-1 text-xs font-mono font-semibold text-xp tabular-nums">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            {{ number_format((int) $user->xp_total) }} {{ __('learner.xp_label') }}
                        </span>
                    </div>
                @else
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('login') }}" class="text-xs font-semibold text-text hover:text-primary">{{ __('nav.login') }}</a>
                        <a href="{{ route('register') }}" class="rounded-md bg-primary px-3 py-1.5 text-xs font-semibold text-on-primary hover:bg-primary-hover">{{ __('nav.register') }}</a>
                    </div>
                @endif
            </header>

            <div class="flex-1 w-full flex flex-col xl:flex-row">
                <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-8 py-6">
                    {{ $slot }}
                </main>

                @isset($aside)
                    <aside class="w-full xl:w-[320px] shrink-0 border-t xl:border-t-0 xl:border-l border-border bg-surface/50 px-4 sm:px-6 py-6 space-y-5">
                        {{ $aside }}
                    </aside>
                @endisset
            </div>
        </div>
    </div>

    {{-- Mobile Bottom Navigation Bar --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 border-t border-border bg-surface px-2 py-2 grid grid-cols-4 gap-1" aria-label="Mobile Navigation">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-1 text-[11px] font-medium {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-text-muted' }}">{{ __('nav.dashboard') }}</a>
        <a href="{{ route('roadmap') }}" class="flex flex-col items-center py-1 text-[11px] font-medium {{ request()->routeIs('roadmap') ? 'text-primary' : 'text-text-muted' }}">{{ __('nav.journey') }}</a>
        <a href="{{ route('playground') }}" class="flex flex-col items-center py-1 text-[11px] font-medium {{ request()->routeIs('playground') ? 'text-primary' : 'text-text-muted' }}">{{ __('nav.playground') }}</a>
        <a href="{{ route('games.index') }}" class="flex flex-col items-center py-1 text-[11px] font-medium {{ request()->routeIs('games.*') ? 'text-primary' : 'text-text-muted' }}">{{ __('nav.games') }}</a>
    </nav>

    @livewireScripts
</body>
</html>
