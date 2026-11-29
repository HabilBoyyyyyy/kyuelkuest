<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KyuelKuest — {{ __('landing.meta_title') }}</title>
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
</head>
<body class="min-h-screen w-full bg-bg text-text antialiased">
    @php
        $activeLocale = app()->getLocale();
        $nextLocale = $activeLocale === 'en' ? 'id' : 'en';
    @endphp

    {{-- Sticky Full-Width Navigation Bar --}}
    <header class="sticky top-0 z-30 w-full border-b border-border bg-bg/90 backdrop-blur px-4 sm:px-6 lg:px-10 py-3.5">
        <div class="w-full flex items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}"><x-brand-logo /></a>
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-text-muted">
                    <a href="#experience" class="hover:text-text transition">{{ __('landing.sec_01_over') }}</a>
                    <a href="#roadmap" class="hover:text-text transition">{{ __('nav.journey') }}</a>
                    <a href="{{ route('lessons.show', 'what-is-a-database') }}" class="hover:text-primary transition">{{ __('landing.card_lesson1_cta') }}</a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5">
                <form method="POST" action="{{ route('locale.switch', $nextLocale) }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-border bg-surface px-3 py-1.5 font-mono text-xs font-semibold text-text hover:border-primary cursor-pointer">
                        {{ strtoupper($activeLocale) }}
                    </button>
                </form>

                <button
                    type="button"
                    aria-label="{{ __('nav.switch_theme') }}"
                    onclick="const r=document.documentElement;const n=r.getAttribute('data-theme')==='dark'?'light':'dark';r.setAttribute('data-theme',n);localStorage.setItem('kyuelkuest-theme',n);"
                    class="rounded-full border border-border bg-surface p-2 text-text hover:border-primary cursor-pointer"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-primary px-4 py-2 text-xs sm:text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover transition">
                        {{ __('landing.cta_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-block rounded-lg px-3 py-2 text-sm font-semibold text-text hover:text-primary transition">
                        {{ __('nav.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-primary px-4 py-2 text-xs sm:text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover transition">
                        {{ __('landing.cta_primary') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Asymmetric 50/50 Split Hero --}}
    <section class="w-full bg-bg px-4 sm:px-6 lg:px-10 py-12 lg:py-20 border-b border-border">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-6">
                <p class="inline-flex items-center gap-2 rounded-full border border-border bg-surface px-3.5 py-1 font-mono text-[11px] font-semibold tracking-wider text-secondary">
                    {{ __('landing.eyebrow') }}
                </p>

                <h1 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-extrabold leading-[1.15] tracking-tight text-text max-w-[20ch]">
                    {{ __('landing.hero_title') }}
                </h1>

                <p class="text-base sm:text-lg text-text-muted leading-relaxed max-w-[58ch]">
                    {{ __('landing.hero_subtitle') }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-on-primary shadow-[0_4px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 transition">
                        {{ auth()->check() ? __('landing.cta_dashboard') : __('landing.cta_primary') }}
                    </a>

                    <a href="{{ route('lessons.show', 'what-is-a-database') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-border bg-surface px-5 py-3 text-sm font-semibold text-text hover:border-secondary hover:text-secondary transition">
                        {{ __('landing.cta_guest_try') }} &rarr;
                    </a>
                </div>

                <div class="pt-2 flex flex-wrap items-center gap-2 text-xs text-text-muted">
                    <span class="font-semibold text-text">{{ __('landing.dialect_strip_label') }}</span>
                    <span class="rounded-md bg-surface-elevated px-2.5 py-1 font-mono font-semibold text-primary">PostgreSQL</span>
                    <span>&middot; {{ __('landing.dialect_notes_label') }}</span>
                </div>
            </div>

            {{-- Live Hero SQL Preview Window (Pure HTML/CSS, 0 KB image weight) --}}
            <div class="lg:col-span-6">
                <div class="rounded-xl border border-border bg-surface shadow-md overflow-hidden">
                    <div class="flex items-center justify-between border-b border-border bg-surface-elevated px-4 py-2.5">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-danger/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-warning/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-success/70"></span>
                            <span class="ml-2 font-mono text-xs font-semibold text-text">query.sql</span>
                        </div>
                        <span class="rounded-full bg-success/15 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-success">
                            {{ __('landing.hero_match_pill') }}
                        </span>
                    </div>

                    <div class="bg-bg p-5 font-mono text-xs sm:text-sm leading-7 border-b border-border overflow-x-auto">
                        <div><span class="text-text-muted mr-4 select-none">1</span><span class="font-bold text-primary">SELECT</span> name, city, membership_tier</div>
                        <div><span class="text-text-muted mr-4 select-none">2</span><span class="font-bold text-primary">FROM</span> customers</div>
                        <div><span class="text-text-muted mr-4 select-none">3</span><span class="font-bold text-primary">WHERE</span> city = <span class="text-success">'Jakarta'</span> <span class="font-bold text-primary">AND</span> membership_tier <span class="font-bold text-primary">IS NOT NULL</span>;</div>
                    </div>

                    <div class="p-4 bg-surface space-y-2">
                        <div class="flex items-center justify-between font-mono text-[11px] text-text-muted">
                            <span>QUERY OUTPUT</span>
                            <span>2 rows &middot; 4 ms</span>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-border bg-bg">
                            <table class="w-full text-left border-collapse font-mono text-xs">
                                <thead class="bg-surface-elevated border-b border-border text-text-muted">
                                    <tr>
                                        <th class="px-3 py-2">name</th>
                                        <th class="px-3 py-2">city</th>
                                        <th class="px-3 py-2">membership_tier</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border text-text">
                                    <tr><td class="px-3 py-2">Maya Pratama</td><td class="px-3 py-2">Jakarta</td><td class="px-3 py-2 text-xp font-semibold">Gold</td></tr>
                                    <tr><td class="px-3 py-2">Nadia Putri</td><td class="px-3 py-2">Jakarta</td><td class="px-3 py-2 text-secondary font-semibold">Silver</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 01 / Learning Experience --}}
    <section id="experience" class="w-full bg-surface px-4 sm:px-6 lg:px-10 py-14 border-b border-border space-y-8">
        <div class="space-y-2 max-w-[68ch]">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-secondary">{{ __('landing.sec_01_over') }}</p>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('landing.sec_01_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-xl border border-border bg-bg p-6 space-y-2.5">
                <span class="font-mono text-xs font-bold text-primary">01</span>
                <h3 class="font-display text-lg font-bold text-text">{{ __('landing.exp_1_title') }}</h3>
                <p class="text-sm text-text-muted leading-6">{{ __('landing.exp_1_body') }}</p>
            </div>
            <div class="rounded-xl border border-border bg-bg p-6 space-y-2.5">
                <span class="font-mono text-xs font-bold text-secondary">02</span>
                <h3 class="font-display text-lg font-bold text-text">{{ __('landing.exp_2_title') }}</h3>
                <p class="text-sm text-text-muted leading-6">{{ __('landing.exp_2_body') }}</p>
            </div>
            <div class="rounded-xl border border-border bg-bg p-6 space-y-2.5">
                <span class="font-mono text-xs font-bold text-game">03</span>
                <h3 class="font-display text-lg font-bold text-text">{{ __('landing.exp_3_title') }}</h3>
                <p class="text-sm text-text-muted leading-6">{{ __('landing.exp_3_body') }}</p>
            </div>
        </div>
    </section>

    {{-- 02 / Comparison Table --}}
    <section class="w-full bg-bg px-4 sm:px-6 lg:px-10 py-14 border-b border-border space-y-8">
        <div class="space-y-2 max-w-[68ch]">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">{{ __('landing.sec_02_over') }}</p>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('landing.sec_02_title') }}</h2>
        </div>

        <div class="overflow-x-auto rounded-xl border border-border">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-elevated border-b border-border text-text">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">{{ __('landing.cmp_col_aspect') }}</th>
                        <th class="px-5 py-3.5 font-semibold text-text-muted">{{ __('landing.cmp_col_alone') }}</th>
                        <th class="px-5 py-3.5 font-semibold text-primary">{{ __('landing.cmp_col_kk') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border bg-surface">
                    @foreach ([1, 2, 3, 4] as $row)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-text">{{ __("landing.cmp_{$row}_a") }}</td>
                            <td class="px-5 py-4 text-text-muted">{{ __("landing.cmp_{$row}_b") }}</td>
                            <td class="px-5 py-4 text-text font-medium">{{ __("landing.cmp_{$row}_c") }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- 03 / 5-Level Learning Path --}}
    <section id="roadmap" class="w-full bg-surface px-4 sm:px-6 lg:px-10 py-14 border-b border-border space-y-8">
        <div class="space-y-2 max-w-[68ch]">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-secondary">{{ __('landing.sec_03_over') }}</p>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('landing.sec_03_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach ($levels as $lvl)
                <div class="rounded-xl border border-border bg-bg p-5 flex flex-col justify-between gap-3 {{ $lvl['is_published'] ? '' : 'opacity-70' }}">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-primary">{{ $lvl['order'] }} / 05</span>
                            <span class="rounded-full px-2 py-0.5 font-mono text-[10px] font-semibold {{ $lvl['is_published'] ? 'bg-success/15 text-success' : 'bg-surface-elevated text-text-muted' }}">
                                {{ $lvl['is_published'] ? __('landing.level_live') : __('landing.level_soon') }}
                            </span>
                        </div>
                        <h3 class="font-display text-base font-bold text-text">{{ $lvl['title'] }}</h3>
                        <p class="text-xs text-text-muted leading-5">{{ $lvl['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 04 / Direct Entry Cards (Lesson 1 Preview & Case #1) --}}
    <section class="w-full bg-bg px-4 sm:px-6 lg:px-10 py-14 space-y-8">
        <div class="space-y-2 max-w-[68ch]">
            <p class="font-mono text-xs font-semibold uppercase tracking-widest text-primary">{{ __('landing.sec_04_over') }}</p>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('landing.sec_04_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-xl border border-primary/40 bg-surface p-6 flex flex-col justify-between gap-5">
                <div class="space-y-2">
                    <span class="font-mono text-xs font-bold text-primary">{{ __('landing.card_lesson1_tag') }}</span>
                    <h3 class="font-display text-xl font-bold text-text">{{ __('landing.card_lesson1_title') }}</h3>
                    <p class="text-sm text-text-muted leading-6">{{ __('landing.card_lesson1_body') }}</p>
                </div>
                <a href="{{ route('lessons.show', 'what-is-a-database') }}"
                   class="inline-flex items-center justify-center self-start rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover transition">
                    {{ __('landing.card_lesson1_cta') }} &rarr;
                </a>
            </div>

            <div class="rounded-xl border border-game/40 bg-surface p-6 flex flex-col justify-between gap-5">
                <div class="space-y-2">
                    <span class="font-mono text-xs font-bold text-game">{{ __('landing.card_case1_tag') }}</span>
                    <h3 class="font-display text-xl font-bold text-text">{{ __('landing.card_case1_title') }}</h3>
                    <p class="text-sm text-text-muted leading-6">{{ __('landing.card_case1_body') }}</p>
                </div>
                <a href="{{ auth()->check() ? route('games.detective', 'missing-campus-coffee-fund') : route('register') }}"
                   class="inline-flex items-center justify-center self-start rounded-lg bg-game px-5 py-2.5 text-sm font-semibold text-on-primary hover:opacity-90 transition">
                    {{ __('landing.card_case1_cta') }} &rarr;
                </a>
            </div>
        </div>
    </section>

    <footer class="w-full border-t border-border bg-surface px-4 sm:px-6 lg:px-10 py-6 flex flex-wrap items-center justify-between gap-4 text-xs text-text-muted">
        <x-brand-logo />
        <p>{{ __('landing.footer_note') }}</p>
    </footer>
</body>
</html>
