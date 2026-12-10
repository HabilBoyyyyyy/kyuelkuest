<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta id="theme-color-meta" name="theme-color" content="#ffffff">
    <title>KyuelKuest — {{ __('landing.meta_title') }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=Unbounded:wght@500;600&display=swap" rel="stylesheet">
    <script>
        (function () {
            const saved = localStorage.getItem('kyuelkuest-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = saved === 'dark' || (!saved && prefersDark);
            if (isDark) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
            const meta = document.getElementById('theme-color-meta');
            if (meta) {
                meta.setAttribute('content', isDark ? '#0e0e10' : '#ffffff');
            }

            if (sessionStorage.getItem('kyuelkuest-restore-scroll') !== null) {
                document.documentElement.classList.add('is-restoring-scroll');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-landing-root class="landing landing-sky-wash relative min-h-screen overflow-x-clip text-text antialiased">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-on-primary focus:shadow-lg">
        {{ __('nav.skip_to_content') }}
    </a>
    @php
        $activeLocale = app()->getLocale();
        $nextLocale = $activeLocale === 'en' ? 'id' : 'en';
        $lessonUrl = route('lessons.show', 'what-is-a-database');
        $caseUrl = auth()->check() ? route('games.detective', 'missing-campus-coffee-fund') : route('register');

        $buttonBase = 'inline-flex h-11 items-center justify-center rounded-lg px-5 text-sm font-semibold transition-[background-color,transform,box-shadow] duration-100';
        $buttonPrimary = $buttonBase . ' bg-primary text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-[3px] active:shadow-none';
        $buttonSecondary = $buttonBase . ' border border-border bg-bg text-text hover:bg-surface-elevated active:translate-y-px';
        $headerCta = 'hidden h-9 items-center justify-center rounded-lg bg-primary px-4 text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] transition-[background-color,transform,box-shadow] duration-100 hover:bg-primary-hover active:translate-y-[3px] active:shadow-none group-data-[scrolled]:inline-flex';

        $workbenchScenarios = [
            'sandbox' => [
                'file' => 'query.sql',
                'codeHtml' => implode('', [
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> name, city, membership_tier</div>',
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> customers</div>',
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">WHERE</span> city = <span class="text-success">\'Jakarta\'</span> <span class="font-bold text-primary">AND</span> membership_tier <span class="font-bold text-primary">IS NOT NULL</span>;</div>',
                ]),
                'metaHtml' => e(__('landing.demo_meta_sandbox')) . ' · <span data-demo-ms data-count-up="4" data-count-suffix=" ms" class="font-mono font-semibold text-text">4 ms</span>',
                'headHtml' => '<tr><th class="px-3.5 py-2.5 font-semibold">name</th><th class="px-3.5 py-2.5 font-semibold">city</th><th class="px-3.5 py-2.5 font-semibold">membership_tier</th></tr>',
                'bodyHtml' => implode('', [
                    '<tr class="demo-reveal" style="--i: 1"><td class="px-3.5 py-2.5">Maya Pratama</td><td class="px-3.5 py-2.5">Jakarta</td><td class="px-3.5 py-2.5 font-semibold text-xp">Gold</td></tr>',
                    '<tr class="demo-reveal" style="--i: 2"><td class="px-3.5 py-2.5">Nadia Putri</td><td class="px-3.5 py-2.5">Jakarta</td><td class="px-3.5 py-2.5 font-semibold text-secondary">Silver</td></tr>',
                ]),
                'match' => __('landing.demo_match_sandbox'),
            ],
            'grader' => [
                'file' => 'grader_diff.sql',
                'codeHtml' => implode('', [
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> city, <span class="text-game">COUNT</span>(*) <span class="font-bold text-primary">AS</span> learners</div>',
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> customers</div>',
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">GROUP BY</span> city <span class="font-bold text-primary">ORDER BY</span> learners <span class="font-bold text-primary">DESC</span>;</div>',
                ]),
                'metaHtml' => e(__('landing.demo_meta_grader')) . ' · <span data-demo-ms data-count-up="6" data-count-suffix=" ms" class="font-mono font-semibold text-text">6 ms</span>',
                'headHtml' => '<tr><th class="px-3.5 py-2.5 font-semibold">city</th><th class="px-3.5 py-2.5 font-semibold">learners</th></tr>',
                'bodyHtml' => implode('', [
                    '<tr class="demo-reveal" style="--i: 1"><td class="px-3.5 py-2.5">Jakarta</td><td class="px-3.5 py-2.5 font-semibold text-secondary">14</td></tr>',
                    '<tr class="demo-reveal" style="--i: 2"><td class="px-3.5 py-2.5">Bandung</td><td class="px-3.5 py-2.5 font-semibold text-secondary">9</td></tr>',
                ]),
                'match' => __('landing.demo_match_grader'),
            ],
            'case' => [
                'file' => 'case_01_clues.sql',
                'codeHtml' => implode('', [
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> k.holder, r.entered_at</div>',
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> room_logs r <span class="font-bold text-primary">JOIN</span> keycards k <span class="font-bold text-primary">USING</span> (card_id)</div>',
                    '<div data-sql-line class="whitespace-nowrap rounded px-2 py-0.5"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">WHERE</span> r.room = <span class="text-success">\'Treasury\'</span> <span class="font-bold text-primary">AND</span> r.hour = 22;</div>',
                ]),
                'metaHtml' => e(__('landing.demo_meta_case')) . ' · <span data-demo-ms data-count-up="5" data-count-suffix=" ms" class="font-mono font-semibold text-text">5 ms</span>',
                'headHtml' => '<tr><th class="px-3.5 py-2.5 font-semibold">holder</th><th class="px-3.5 py-2.5 font-semibold">entered_at</th></tr>',
                'bodyHtml' => '<tr class="demo-reveal" style="--i: 1"><td class="px-3.5 py-2.5 font-semibold text-game">Raka Wijaya</td><td class="px-3.5 py-2.5">22:14:09</td></tr>',
                'match' => __('landing.demo_match_case'),
            ],
        ];

        $levelSpecs = [
            1 => [
                'chips' => ['TABLES', 'CREATE TABLE', 'PRIMARY KEY', 'FOREIGN KEY'],
                'file' => 'level_01.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> id, name, major, gpa</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> students</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">LIMIT</span> 5;</div>',
                ]),
            ],
            2 => [
                'chips' => ['SELECT AS', 'WHERE', 'ILIKE', 'ORDER BY', 'LIMIT'],
                'file' => 'level_02.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> name <span class="font-bold text-primary">AS</span> item_name, price_idr</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> menu_items</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">WHERE</span> is_available = <span class="font-bold text-primary">TRUE ORDER BY</span> price_idr <span class="font-bold text-primary">DESC LIMIT</span> 3;</div>',
                ]),
            ],
            3 => [
                'chips' => ['COUNT / SUM', 'CASE WHEN', 'FILTER', 'GROUP BY', 'HAVING', 'ROLLUP'],
                'file' => 'level_03.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> category, <span class="text-game">COUNT</span>(*) <span class="font-bold text-primary">AS</span> items, <span class="text-game">ROUND</span>(<span class="text-game">AVG</span>(price_idr), 0) <span class="font-bold text-primary">AS</span> avg_price</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> menu_items <span class="font-bold text-primary">WHERE</span> is_available = <span class="font-bold text-primary">TRUE</span></div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">GROUP BY</span> category <span class="font-bold text-primary">HAVING</span> <span class="text-game">COUNT</span>(*) &gt;= 2;</div>',
                ]),
            ],
            4 => [
                'chips' => ['INNER / LEFT / FULL JOIN', 'SELF JOIN', 'INTERSECT', 'TRANSACTIONS'],
                'file' => 'level_04.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> d.name <span class="font-bold text-primary">AS</span> department, <span class="text-game">COUNT</span>(doc.id) <span class="font-bold text-primary">AS</span> doctors</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> departments d <span class="font-bold text-primary">LEFT JOIN</span> doctors doc <span class="font-bold text-primary">ON</span> doc.department_id = d.id</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">GROUP BY</span> d.name <span class="font-bold text-primary">ORDER BY</span> doctors <span class="font-bold text-primary">ASC</span>;</div>',
                ]),
            ],
            5 => [
                'chips' => ['SUBQUERIES', 'EXISTS', 'WITH (CTE)', '1NF–3NF', 'CREATE VIEW', 'INDEX'],
                'file' => 'level_05.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">WITH</span> paid_totals <span class="font-bold text-primary">AS</span> (<span class="font-bold text-primary">SELECT</span> user_id, <span class="text-game">SUM</span>(line_total_idr) <span class="font-bold text-primary">AS</span> spend <span class="font-bold text-primary">FROM</span> orders <span class="font-bold text-primary">GROUP BY</span> 1)</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">SELECT</span> u.full_name, pt.spend</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">FROM</span> paid_totals pt <span class="font-bold text-primary">JOIN</span> users u <span class="font-bold text-primary">ON</span> u.id = pt.user_id;</div>',
                ]),
            ],
            6 => [
                'chips' => ['OVER (PARTITION BY)', 'DENSE_RANK()', 'NTILE()', 'LAG()', 'ROWS BETWEEN'],
                'file' => 'level_06.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> snapshot_date, gross_volume_mio_idr,</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span>  <span class="text-game">ROUND</span>(<span class="text-game">AVG</span>(gross_volume_mio_idr) <span class="font-bold text-primary">OVER</span> (<span class="font-bold text-primary">ORDER BY</span> snapshot_date <span class="font-bold text-primary">ROWS BETWEEN</span> 2 <span class="font-bold text-primary">PRECEDING AND CURRENT ROW</span>), 2) <span class="font-bold text-primary">AS</span> ma_3d</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">FROM</span> daily_kpi_snapshots;</div>',
                ]),
            ],
            7 => [
                'chips' => ['JSONB', 'GENERATE_SERIES', 'FUNNELS', 'COHORTS', 'RFM', 'PERCENTILE_CONT'],
                'file' => 'level_07.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> <span class="text-game">DATE_TRUNC</span>(<span class="text-success">\'month\'</span>, u.signup_date)::<span class="font-bold text-primary">DATE AS</span> cohort_month,</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span>  <span class="text-game">COUNT</span>(<span class="font-bold text-primary">DISTINCT</span> o.user_id) <span class="font-bold text-primary">AS</span> active_buyers</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">FROM</span> users u <span class="font-bold text-primary">JOIN</span> orders o <span class="font-bold text-primary">ON</span> o.user_id = u.id <span class="font-bold text-primary">GROUP BY</span> 1;</div>',
                ]),
            ],
        ];

        $levelDetails = collect($levels)->values()->map(function (array $lvl, int $idx) use ($levelSpecs): array {
            $num = (int) ltrim((string) $lvl['order'], '0') ?: ($idx + 1);
            $spec = $levelSpecs[$num] ?? $levelSpecs[1];

            return [
                'order' => $lvl['order'],
                'title' => $lvl['title'],
                'description' => $lvl['description'],
                'isPublished' => (bool) $lvl['is_published'],
                'statusLabel' => $lvl['is_published'] ? __('landing.level_live') : __('landing.level_soon'),
                'chips' => $spec['chips'],
                'file' => $spec['file'],
                'codeHtml' => $spec['codeHtml'],
            ];
        })->all();
    @endphp

    {{-- Continuous full-page dot-matrix fade + tapering stars & particles --}}
    <div
        class="landing-dot-veil pointer-events-none absolute inset-x-0 top-0 z-0 h-[1800px]"
        aria-hidden="true"
    ></div>
    <canvas
        data-landing-sky
        aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-0 h-full w-full"
    ></canvas>

    {{-- Navigation: transparent over the hero, solid after you scroll --}}
    <header id="site-header" class="group fixed inset-x-0 top-0 z-30 border-b border-transparent transition-colors duration-150 data-[scrolled]:border-border data-[scrolled]:bg-bg">
        <div class="flex items-center justify-between gap-4 px-6 py-3.5 lg:px-12">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" aria-label="KyuelKuest"><x-brand-logo /></a>
                <nav aria-label="{{ __('nav.sidebar_label') }}" class="hidden items-center gap-7 text-sm font-medium md:flex">
                    <a href="#features" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_features') }}</a>
                    <a href="#compare" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_compare') }}</a>
                    <a href="#path" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('nav.journey') }}</a>
                    <a href="{{ $lessonUrl }}" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_try') }}</a>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('locale.switch', $nextLocale) }}" data-locale-form>
                    @csrf
                    <button
                        type="submit"
                        translate="no"
                        aria-label="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                        class="h-9 min-w-[40px] cursor-pointer rounded-lg border border-border bg-bg px-3 font-mono text-xs font-semibold text-text transition-colors duration-100 hover:bg-surface-elevated"
                    >
                        {{ strtoupper($activeLocale) }}
                    </button>
                </form>

                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="{{ __('nav.switch_theme') }}"
                    class="grid h-9 w-9 cursor-pointer place-items-center rounded-lg border border-border bg-bg text-text transition-colors duration-100 hover:bg-surface-elevated"
                >
                    <svg class="theme-icon-sun h-4 w-4 text-xp" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                    <svg class="theme-icon-moon h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="{{ $headerCta }}">
                        {{ __('landing.cta_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden h-9 items-center rounded-lg px-3 text-sm font-semibold text-text transition-colors duration-100 hover:text-primary sm:inline-flex">
                        {{ __('nav.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="{{ $headerCta }}">
                        {{ __('landing.cta_primary') }}
                    </a>
                @endauth

                <button
                    type="button"
                    data-mobile-nav-toggle
                    aria-expanded="false"
                    aria-controls="landing-mobile-nav"
                    aria-label="{{ __('nav.mobile_nav_label') }}"
                    class="grid h-9 w-9 cursor-pointer place-items-center rounded-lg border border-border bg-bg text-text transition-colors duration-100 hover:bg-surface-elevated md:hidden"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <nav
            id="landing-mobile-nav"
            data-mobile-nav-panel
            aria-label="{{ __('nav.mobile_nav_label') }}"
            class="hidden border-t border-border bg-bg px-6 py-4 shadow-lg md:hidden"
        >
            <div class="flex flex-col gap-1 text-sm font-medium">
                <a href="#features" class="rounded-lg px-3 py-2.5 text-text transition-colors hover:bg-surface">{{ __('landing.nav_features') }}</a>
                <a href="#compare" class="rounded-lg px-3 py-2.5 text-text transition-colors hover:bg-surface">{{ __('landing.nav_compare') }}</a>
                <a href="#path" class="rounded-lg px-3 py-2.5 text-text transition-colors hover:bg-surface">{{ __('nav.journey') }}</a>
                <a href="{{ $lessonUrl }}" class="rounded-lg px-3 py-2.5 text-text transition-colors hover:bg-surface">{{ __('landing.nav_try') }}</a>
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-border pt-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex h-10 flex-1 items-center justify-center rounded-lg bg-primary px-4 text-sm font-semibold text-on-primary">
                        {{ __('landing.cta_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex h-10 flex-1 items-center justify-center rounded-lg border border-border bg-bg px-4 text-sm font-semibold text-text hover:bg-surface">
                        {{ __('nav.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex h-10 flex-1 items-center justify-center rounded-lg bg-primary px-4 text-sm font-semibold text-on-primary">
                        {{ __('landing.cta_primary') }}
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- Hero: Full-width 12-col split with alternating Query Loop & Data Flow animated SVGs --}}
    <section class="relative isolate z-10 w-full px-6 pb-14 pt-28 sm:pt-32 lg:flex lg:min-h-svh lg:items-center lg:px-12 lg:pb-16 xl:px-16">
        <div class="grid w-full items-center gap-10 lg:grid-cols-12 lg:gap-12 xl:gap-16">
            <div data-hero-copy class="relative z-10 lg:col-span-5">
                <h1 class="font-heading text-[length:clamp(2.15rem,7vw,3.1rem)] font-semibold leading-[1.08] tracking-tight text-balance lg:text-[length:clamp(2.4rem,3.4vw,3.85rem)]">
                    @foreach (explode(' ', __('landing.hero_title')) as $i => $word)
                        <span class="inline-block overflow-hidden align-bottom">
                            <span class="rise inline-block" style="--i: {{ $i }}">{{ $word }}</span>
                        </span>{{ ' ' }}
                    @endforeach
                </h1>

                <p class="rise mt-5 max-w-[40ch] text-base leading-relaxed text-text-muted sm:text-lg" style="--i: 6">
                    {{ __('landing.hero_subtitle') }}
                </p>

                <div class="rise mt-8 flex flex-wrap gap-3" style="--i: 8">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="{{ $buttonPrimary }}">
                        {{ auth()->check() ? __('landing.cta_dashboard') : __('landing.cta_primary') }}
                    </a>
                    <a href="{{ $lessonUrl }}" class="{{ $buttonSecondary }}">
                        {{ __('landing.cta_guest_try') }}
                    </a>
                </div>
            </div>

            <div data-hero-art class="lg:col-span-7">
                <div
                    data-hero-stage
                    class="hero-stage relative w-full aspect-[480/580] sm:aspect-[800/460]"
                >
                    {{-- Slide 01: Live SQL Query Loop --}}
                    <div data-hero-slide="query" data-state="active" class="hero-slide flex items-center justify-center">
                        <img src="{{ asset('images/hero/kyuelkuest-hero-query-loop-light.svg') }}" alt="KyuelKuest PostgreSQL query loop" width="800" height="460" class="hero-art is-light is-wide h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-hero-query-loop.svg') }}" alt="KyuelKuest PostgreSQL query loop" width="800" height="460" class="hero-art is-dark is-wide h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-hero-query-loop-light-mobile.svg') }}" alt="KyuelKuest PostgreSQL query loop" width="480" height="520" class="hero-art is-light is-tall h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-hero-query-loop-dark-mobile.svg') }}" alt="KyuelKuest PostgreSQL query loop" width="480" height="520" class="hero-art is-dark is-tall h-full w-full object-contain">
                    </div>

                    {{-- Slide 02: Relational Table Data Flow (feathered into page dot grid) --}}
                    <div data-hero-slide="flow" data-state="hidden" class="hero-slide flex items-center justify-center">
                        <img src="{{ asset('images/hero/kyuelkuest-dataflow-light.svg') }}" alt="KyuelKuest relational SQL data flow" width="800" height="460" class="hero-art is-light is-wide h-full w-full object-contain [mask-image:radial-gradient(ellipse_96%_94%_at_50%_50%,#000_76%,transparent_100%)]">
                        <img src="{{ asset('images/hero/kyuelkuest-dataflow.svg') }}" alt="KyuelKuest relational SQL data flow" width="800" height="460" class="hero-art is-dark is-wide h-full w-full object-contain [mask-image:radial-gradient(ellipse_96%_94%_at_50%_50%,#000_76%,transparent_100%)]">
                        <img src="{{ asset('images/hero/kyuelkuest-dataflow-light-mobile.svg') }}" alt="KyuelKuest relational SQL data flow" width="480" height="620" class="hero-art is-light is-tall h-full w-full object-contain [mask-image:radial-gradient(ellipse_96%_95%_at_50%_50%,#000_78%,transparent_100%)]">
                        <img src="{{ asset('images/hero/kyuelkuest-dataflow-dark-mobile.svg') }}" alt="KyuelKuest relational SQL data flow" width="480" height="620" class="hero-art is-dark is-tall h-full w-full object-contain [mask-image:radial-gradient(ellipse_96%_95%_at_50%_50%,#000_78%,transparent_100%)]">
                    </div>

                    {{-- Slide 03: Error-to-Mastery Hint Loop --}}
                    <div data-hero-slide="mastery" data-state="hidden" class="hero-slide flex items-center justify-center">
                        <img src="{{ asset('images/hero/kyuelkuest-error-to-mastery-loop-light.svg') }}" alt="KyuelKuest error to mastery SQL hint loop" width="800" height="460" class="hero-art is-light is-wide h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-error-to-mastery-loop.svg') }}" alt="KyuelKuest error to mastery SQL hint loop" width="800" height="460" class="hero-art is-dark is-wide h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-error-to-mastery-loop-light-mobile.svg') }}" alt="KyuelKuest error to mastery SQL hint loop" width="480" height="560" class="hero-art is-light is-tall h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-error-to-mastery-loop-dark-mobile.svg') }}" alt="KyuelKuest error to mastery SQL hint loop" width="480" height="560" class="hero-art is-dark is-tall h-full w-full object-contain">
                    </div>

                    {{-- Slide 04: SQL Detective Clue Scanner --}}
                    <div data-hero-slide="detective" data-state="hidden" class="hero-slide flex items-center justify-center">
                        <img src="{{ asset('images/hero/kyuelkuest-sql-detective-clue-scanner-light.svg') }}" alt="KyuelKuest SQL Detective clue scanner" width="800" height="460" class="hero-art is-light is-wide h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-sql-detective-clue-scanner.svg') }}" alt="KyuelKuest SQL Detective clue scanner" width="800" height="460" class="hero-art is-dark is-wide h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-sql-detective-clue-scanner-light-mobile.svg') }}" alt="KyuelKuest SQL Detective clue scanner" width="480" height="580" class="hero-art is-light is-tall h-full w-full object-contain">
                        <img src="{{ asset('images/hero/kyuelkuest-sql-detective-clue-scanner-dark-mobile.svg') }}" alt="KyuelKuest SQL Detective clue scanner" width="480" height="580" class="hero-art is-dark is-tall h-full w-full object-contain">
                    </div>
                </div>
            </div>
        </div>

        <a
            href="#features"
            data-scroll-cue
            class="hidden items-center gap-2 font-mono text-xs text-text-muted transition-colors hover:text-text lg:absolute lg:bottom-6 lg:left-12 lg:z-20 lg:inline-flex xl:left-16"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
            <span>{{ __('landing.scroll_cue') }}</span>
        </a>
    </section>

    <main id="main-content" class="relative z-10 mx-auto w-full max-w-6xl px-6 lg:px-8">

        {{-- 01: Interactive SQL Workbench Showcase --}}
        <section id="features" data-scroll-band class="scroll-mt-20 py-20 lg:py-28">
            <h2 class="sr-only">{{ __('landing.features_title') }}</h2>
            <div data-reveal class="mb-8 flex flex-col gap-2.5 sm:mb-10">
                <span class="inline-flex w-fit items-center gap-2 rounded-md border border-border bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-text">
                    <span class="h-1.5 w-1.5 rounded-[2px] bg-primary" aria-hidden="true"></span>
                    {{ __('landing.nav_features') }}
                </span>
                <p class="max-w-[60ch] text-base font-medium leading-relaxed text-pretty text-text sm:text-lg">
                    {{ __('landing.features_brief') }}
                </p>
            </div>

            <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="space-y-3 lg:col-span-5">
                    @foreach ([
                        'sandbox' => 1,
                        'grader' => 2,
                        'case' => 3,
                    ] as $key => $n)
                        <button
                            type="button"
                            data-feature-trigger="{{ $key }}"
                            data-click-spark
                            data-reveal
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            style="--i: {{ $n }}"
                            class="feature-trigger w-full cursor-pointer rounded-xl border border-border bg-bg p-5 text-left transition-colors duration-150 {{ $loop->first ? 'is-active' : '' }}"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-mono text-xs font-semibold tabular-nums text-primary">0{{ $n }}</span>
                                <span class="feature-tag rounded-md border border-border bg-surface px-2 py-0.5 font-mono text-xs text-text-muted transition-colors duration-150">
                                    {{ __("landing.feat_{$n}_tag") }}
                                </span>
                            </div>
                            <h3 class="mt-2.5 text-base font-semibold text-text">{{ __("landing.feat_{$n}_title") }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-text-muted">{{ __("landing.feat_{$n}_body") }}</p>
                        </button>
                    @endforeach
                </div>

                <div class="lg:col-span-7" data-reveal style="--i: 2">
                    <script type="application/json" id="landing-scenarios">@json($workbenchScenarios)</script>
                    <figure
                        id="sql-demo"
                        class="relative overflow-hidden rounded-xl border border-border bg-bg"
                    >
                        <div class="sql-scan-beam" aria-hidden="true"></div>
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated px-3 py-2">
                            <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="{{ __('landing.nav_features') }}">
                                @foreach ([
                                    'sandbox' => __('landing.demo_tab_sandbox'),
                                    'grader' => __('landing.demo_tab_grader'),
                                    'case' => __('landing.demo_tab_case'),
                                ] as $tabKey => $tabLabel)
                                    <button
                                        id="demo-tab-{{ $tabKey }}"
                                        type="button"
                                        role="tab"
                                        aria-controls="sql-demo-panel"
                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                        tabindex="{{ $loop->first ? '0' : '-1' }}"
                                        data-demo-tab="{{ $tabKey }}"
                                        data-click-spark
                                        class="demo-tab-btn h-9 cursor-pointer rounded-lg border border-transparent px-3 font-mono text-xs font-medium text-text-muted transition-colors hover:text-text {{ $loop->first ? 'is-active' : '' }}"
                                    >
                                        {{ $tabLabel }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-2.5">
                                <span data-demo-file class="hidden font-mono text-xs text-text-muted sm:inline" translate="no">query.sql</span>
                                <button
                                    id="run-demo"
                                    type="button"
                                    data-click-spark
                                    class="h-9 cursor-pointer rounded-lg bg-primary px-4 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] transition-[background-color,transform,box-shadow] duration-100 hover:bg-primary-hover active:translate-y-[2px] active:shadow-none"
                                >
                                    {{ __('landing.demo_run') }}
                                </button>
                            </div>
                        </div>

                        <div
                            id="sql-demo-panel"
                            role="tabpanel"
                            aria-labelledby="demo-tab-sandbox"
                            aria-live="polite"
                        >
                            <div data-demo-code class="overflow-x-auto border-b border-border bg-bg px-4 py-4 font-mono text-xs leading-7 sm:text-sm">
                                {!! $workbenchScenarios['sandbox']['codeHtml'] !!}
                            </div>

                            <div class="space-y-3 bg-surface/65 p-4">
                                <p data-demo-meta class="text-xs tabular-nums text-text-muted">
                                    {!! $workbenchScenarios['sandbox']['metaHtml'] !!}
                                </p>

                                <div class="min-h-[116px] overflow-x-auto rounded-lg border border-border bg-bg">
                                    <table class="w-full border-collapse text-left font-mono text-xs tabular-nums">
                                        <thead data-demo-head class="border-b border-border bg-surface-elevated text-text-muted">
                                            {!! $workbenchScenarios['sandbox']['headHtml'] !!}
                                        </thead>
                                        <tbody data-demo-body class="divide-y divide-border">
                                            {!! $workbenchScenarios['sandbox']['bodyHtml'] !!}
                                        </tbody>
                                    </table>
                                </div>

                                <div class="demo-reveal flex items-center gap-2 text-sm font-semibold text-success" style="--i: 3">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path class="demo-check-path" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span data-demo-match>{{ $workbenchScenarios['sandbox']['match'] }}</span>
                                </div>
                            </div>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        {{-- 02: Scroll-Driven Practice vs Passive Loop SVG Stage --}}
        <section id="compare" data-scroll-band class="scroll-mt-20 border-t border-border/80 py-20 lg:py-28">
            <h2 class="sr-only">{{ __('landing.compare_title') }}</h2>
            <div data-reveal class="mb-8 flex flex-col gap-2.5 sm:mb-10">
                <span class="inline-flex w-fit items-center gap-2 rounded-md border border-border bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-text">
                    <span class="h-1.5 w-1.5 rounded-[2px] bg-secondary" aria-hidden="true"></span>
                    {{ __('landing.compare_tag') }}
                </span>
                <p class="max-w-[60ch] text-base font-medium leading-relaxed text-pretty text-text sm:text-lg">
                    {{ __('landing.compare_brief') }}
                </p>
            </div>

            @php
                $loadInlinePracticeSvg = static function (string $path, string $slot): ?string {
                    if (! file_exists($path)) {
                        return null;
                    }
                    $raw = file_get_contents($path);
                    if ($raw === false) {
                        return null;
                    }
                    $clean = preg_replace('/<metadata\b[^>]*>.*?<\/metadata>/s', '', $raw) ?? $raw;
                    return str_replace('kk-dd-', "kk-{$slot}-", $clean);
                };

                $svgDarkWide = $loadInlinePracticeSvg(public_path('images/landing/kyuelkuest-practice-flow.svg'), 'dw');
                $svgLightWide = $loadInlinePracticeSvg(public_path('images/landing/kyuelkuest-practice-flow-light.svg'), 'lw');
                $svgDarkTall = $loadInlinePracticeSvg(public_path('images/landing/kyuelkuest-practice-flow-dark-mobile.svg'), 'dt');
                $svgLightTall = $loadInlinePracticeSvg(public_path('images/landing/kyuelkuest-practice-flow-light-mobile.svg'), 'lt');

                $hasAnyPracticeSvg = (bool) ($svgDarkWide || $svgLightWide || $svgDarkTall || $svgLightTall);
                $hasBothThemes = (bool) ($svgDarkWide && $svgLightWide);
                $hasMobilePracticeSvgs = (bool) ($svgDarkTall || $svgLightTall);
            @endphp

            <div
                data-scroll-svg-stage
                data-reveal
                class="relative"
            >
                @if ($hasAnyPracticeSvg)
                    @if ($hasBothThemes)
                        <div class="practice-svg-slot is-light is-wide {{ $hasMobilePracticeSvgs ? 'has-mobile' : '' }}">
                            {!! $svgLightWide !!}
                        </div>
                        <div class="practice-svg-slot is-dark is-wide {{ $hasMobilePracticeSvgs ? 'has-mobile' : '' }}">
                            {!! $svgDarkWide !!}
                        </div>
                        @if ($hasMobilePracticeSvgs)
                            <div class="practice-svg-slot is-light is-tall has-mobile">
                                {!! $svgLightTall ?? $svgDarkTall ?? $svgLightWide !!}
                            </div>
                            <div class="practice-svg-slot is-dark is-tall has-mobile">
                                {!! $svgDarkTall ?? $svgLightTall ?? $svgDarkWide !!}
                            </div>
                        @endif
                    @else
                        <div class="practice-svg-slot is-wide {{ $hasMobilePracticeSvgs ? 'has-mobile' : '' }}">
                            {!! $svgDarkWide ?? $svgLightWide ?? $svgDarkTall ?? $svgLightTall !!}
                        </div>
                        @if ($hasMobilePracticeSvgs)
                            <div class="practice-svg-slot is-tall has-mobile">
                                {!! $svgDarkTall ?? $svgLightTall !!}
                            </div>
                        @endif
                    @endif
                @else
                    <div class="relative aspect-[480/520] w-full bg-surface/40 p-6 sm:p-8 md:aspect-[1120/420]">
                        <svg
                            viewBox="0 0 1120 420"
                            class="h-full w-full"
                            fill="none"
                            aria-hidden="true"
                            preserveAspectRatio="xMidYMid meet"
                        >
                            {{-- Passive circular loop (stagnation contrast) --}}
                            <g data-scroll-shift-x="-18" opacity="0.55">
                                <circle cx="164" cy="96" r="40" stroke="var(--color-border)" stroke-width="2" stroke-dasharray="6 6" />
                                <path d="M 204 96 H 380" stroke="var(--color-border)" stroke-width="1.5" stroke-dasharray="4 6" />
                                <text x="164" y="100" text-anchor="middle" fill="var(--color-text-muted)" font-family="JetBrains Mono, monospace" font-size="11">45m setup</text>
                            </g>

                            {{-- Scroll-scrubbed live SQL execution trajectory --}}
                            <path
                                d="M 88 248 C 280 248, 360 200, 540 166 C 720 132, 830 88, 1032 68"
                                stroke="var(--color-border)"
                                stroke-width="2"
                                stroke-dasharray="4 6"
                            />
                            <path
                                data-draw-path
                                data-draw-start="0.14"
                                data-draw-end="0.78"
                                d="M 88 248 C 280 248, 360 200, 540 166 C 720 132, 830 88, 1032 68"
                                stroke="var(--color-primary)"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                            {{-- Orbit anchor rings driven by scroll --}}
                            <circle cx="88" cy="248" r="7" fill="var(--color-bg)" stroke="var(--color-primary)" stroke-width="2.5" />
                            <circle cx="386" cy="196" r="7" fill="var(--color-bg)" stroke="var(--color-secondary)" stroke-width="2.5" />
                            <circle cx="708" cy="134" r="7" fill="var(--color-bg)" stroke="var(--color-success)" stroke-width="2.5" />
                            <circle cx="1032" cy="68" r="8" fill="var(--color-primary)" />
                        </svg>

                        {{-- Scroll-activated milestone tags (not table-shaped) --}}
                        <div class="pointer-events-none absolute inset-x-6 bottom-6 grid grid-cols-2 gap-3 sm:inset-x-8 sm:bottom-8 md:grid-cols-4">
                            <div data-scroll-milestone="0.20" class="rounded-lg border border-border bg-bg/95 px-3.5 py-2.5 font-mono text-xs">
                                <span class="block text-primary">01 · 1.8 s</span>
                                <span class="mt-0.5 block text-text">{{ __('landing.cmp_1_a') }}</span>
                            </div>
                            <div data-scroll-milestone="0.38" class="rounded-lg border border-border bg-bg/95 px-3.5 py-2.5 font-mono text-xs">
                                <span class="block text-secondary">02 · Hint</span>
                                <span class="mt-0.5 block text-text">{{ __('landing.cmp_2_a') }}</span>
                            </div>
                            <div data-scroll-milestone="0.56" class="rounded-lg border border-border bg-bg/95 px-3.5 py-2.5 font-mono text-xs">
                                <span class="block text-success">03 · Diff</span>
                                <span class="mt-0.5 block text-text">{{ __('landing.cmp_3_a') }}</span>
                            </div>
                            <div data-scroll-milestone="0.72" class="rounded-lg border border-border bg-bg/95 px-3.5 py-2.5 font-mono text-xs">
                                <span class="block text-xp">04 · +150 XP</span>
                                <span class="mt-0.5 block text-text">{{ __('landing.cmp_4_a') }}</span>
                            </div>
                        </div>

                        <div class="pointer-events-none absolute right-4 top-4 rounded-md border border-border bg-bg/90 px-2.5 py-1 font-mono text-xs text-text-muted" translate="no">
                            SVG slot: public/images/landing/kyuelkuest-practice-flow*.svg
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- 03: Interactive Curriculum Explorer (Master-Detail Level Inspector) --}}
        <section id="path" data-scroll-band class="scroll-mt-20 border-t border-border/80 py-20 lg:py-28">
            <h2 class="sr-only">{{ __('landing.path_title') }}</h2>
            <div data-reveal class="mb-8 flex flex-col gap-2.5 sm:mb-10">
                <span class="inline-flex w-fit items-center gap-2 rounded-md border border-border bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-text">
                    <span class="h-1.5 w-1.5 rounded-[2px] bg-success" aria-hidden="true"></span>
                    {{ __('nav.journey') }}
                </span>
                <p class="max-w-[60ch] text-base font-medium leading-relaxed text-pretty text-text sm:text-lg">
                    {{ __('landing.path_brief') }}
                </p>
            </div>

            <script type="application/json" id="landing-levels">@json($levelDetails)</script>

            <div class="grid items-start gap-6 lg:grid-cols-12 lg:gap-8">
                {{-- Left: 5-Level Selector List --}}
                <div class="space-y-4 lg:col-span-5">
                    <div
                        class="space-y-2.5"
                        role="tablist"
                        aria-orientation="vertical"
                        aria-label="{{ __('landing.path_title') }}"
                        data-path-tablist
                    >
                        @foreach ($levelDetails as $idx => $lvl)
                            <button
                                id="level-tab-{{ $idx }}"
                                type="button"
                                role="tab"
                                aria-controls="level-panel"
                                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                tabindex="{{ $idx === 0 ? '0' : '-1' }}"
                                data-level-trigger="{{ $idx }}"
                                data-click-spark
                                data-reveal
                                style="--i: {{ $idx + 1 }}"
                                class="level-tab-btn relative flex w-full cursor-pointer items-center justify-between gap-4 rounded-xl border border-border bg-bg p-4 text-left transition-colors duration-150 {{ $idx === 0 ? 'is-active' : '' }}"
                            >
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <span class="shrink-0 font-mono text-xs font-semibold tabular-nums text-primary">{{ $lvl['order'] }}</span>
                                    <span class="truncate text-sm font-semibold text-text sm:text-base">{{ $lvl['title'] }}</span>
                                </div>
                                <span class="shrink-0 text-xs font-semibold {{ $lvl['isPublished'] ? 'text-success' : 'text-text-muted' }}">
                                    {{ $lvl['statusLabel'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <div data-reveal style="--i: 6" class="flex items-center justify-between gap-4 pt-1">
                        <a
                            href="{{ auth()->check() ? route('roadmap') : route('register') }}"
                            data-click-spark
                            class="{{ $buttonSecondary }} w-full sm:w-auto"
                        >
                            {{ __('landing.path_cta') }}
                        </a>
                    </div>
                </div>

                {{-- Right: Interactive Level Dossier + Live SQL Sample --}}
                <div class="lg:col-span-7" data-reveal style="--i: 2">
                    <div
                        id="level-panel"
                        role="tabpanel"
                        tabindex="0"
                        aria-labelledby="level-tab-0"
                        class="flex flex-col justify-between gap-6 rounded-xl border border-border bg-bg p-6 sm:p-8"
                    >
                        <div id="level-panel-body" class="space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span data-level-order class="font-mono text-xs font-semibold tabular-nums text-text-muted">
                                        {{ $levelDetails[0]['order'] ?? '01' }} / {{ str_pad((string) count($levelDetails), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span data-level-status class="text-xs font-semibold {{ ($levelDetails[0]['isPublished'] ?? true) ? 'text-success' : 'text-text-muted' }}">
                                        {{ $levelDetails[0]['statusLabel'] ?? '' }}
                                    </span>
                                </div>

                                <h3 data-level-title class="text-xl font-semibold leading-snug text-text sm:text-2xl">
                                    {{ $levelDetails[0]['title'] ?? '' }}
                                </h3>

                                <p data-level-desc class="max-w-[52ch] text-sm leading-6 text-text-muted sm:text-base">
                                    {{ $levelDetails[0]['description'] ?? '' }}
                                </p>

                                <div class="space-y-2 pt-1">
                                    <span class="block font-mono text-xs text-text-muted">{{ __('landing.path_topics_label') }}</span>
                                    <div data-level-chips class="flex flex-wrap gap-2">
                                        @foreach ($levelDetails[0]['chips'] ?? [] as $chip)
                                            <code class="rounded-lg border border-border bg-surface px-2.5 py-1 font-mono text-xs text-text">{{ $chip }}</code>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="overflow-hidden rounded-lg border border-border bg-surface">
                                <div class="flex items-center justify-between border-b border-border bg-surface-elevated px-4 py-2 font-mono text-xs">
                                    <span class="text-text-muted">{{ __('landing.path_sample_label') }}</span>
                                    <span data-level-file class="font-semibold text-text" translate="no">{{ $levelDetails[0]['file'] ?? 'level_01.sql' }}</span>
                                </div>
                                <div data-level-code class="overflow-x-auto bg-bg px-4 py-3.5 font-mono text-xs leading-6 sm:text-[13px]">
                                    {!! $levelDetails[0]['codeHtml'] ?? '' !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 04: Launchpad (Lesson 1 + SQL Detective Case #1) --}}
        <section id="start" data-scroll-band class="scroll-mt-20 border-t border-border/80 py-20 lg:py-28">
            <h2 class="sr-only">{{ __('landing.start_title') }}</h2>
            <div data-reveal class="mb-8 flex flex-col gap-2.5 sm:mb-10">
                <span class="inline-flex w-fit items-center gap-2 rounded-md border border-border bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-text">
                    <span class="h-1.5 w-1.5 rounded-[2px] bg-game" aria-hidden="true"></span>
                    {{ __('landing.start_tag') }}
                </span>
                <p class="max-w-[60ch] text-base font-medium leading-relaxed text-pretty text-text sm:text-lg">
                    {{ __('landing.start_brief') }}
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                <article
                    data-reveal
                    style="--i: 1"
                    class="flex flex-col justify-between gap-6 rounded-xl border border-border bg-bg p-6 sm:p-8 lg:col-span-6"
                >
                    <div class="space-y-4">
                        <p class="font-mono text-xs font-semibold text-primary">{{ __('landing.card_lesson1_tag') }}</p>
                        <h3 class="text-xl font-semibold leading-snug text-text">{{ __('landing.card_lesson1_title') }}</h3>
                        <p class="text-sm leading-6 text-text-muted">{{ __('landing.card_lesson1_body') }}</p>

                        <div class="rounded-lg border border-border bg-surface px-4 py-3 font-mono text-xs leading-6">
                            <div><span class="font-bold text-primary">SELECT</span> * <span class="font-bold text-primary">FROM</span> customers</div>
                            <div><span class="font-bold text-primary">WHERE</span> country = <span class="text-success">'Indonesia'</span>;</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-border pt-5">
                        <span class="font-mono text-xs tabular-nums text-text-muted">{{ __('landing.card_lesson1_meta') }}</span>
                        <a href="{{ $lessonUrl }}" data-click-spark class="{{ $buttonPrimary }}">{{ __('landing.card_lesson1_cta') }}</a>
                    </div>
                </article>

                <article
                    data-reveal
                    style="--i: 2"
                    class="flex flex-col justify-between gap-6 rounded-xl border border-border bg-bg p-6 sm:p-8 lg:col-span-6"
                >
                    <div class="space-y-4">
                        <p class="font-mono text-xs font-semibold text-game">{{ __('landing.card_case1_tag') }}</p>
                        <h3 class="text-xl font-semibold leading-snug text-text">{{ __('landing.card_case1_title') }}</h3>
                        <p class="text-sm leading-6 text-text-muted">{{ __('landing.card_case1_body') }}</p>

                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-surface px-4 py-3.5 font-mono text-xs">
                            <code class="rounded-md border border-border bg-bg px-2.5 py-1.5 text-text">{{ __('landing.case_clue_1') }}</code>
                            <span class="text-game" aria-hidden="true">&rarr;</span>
                            <code class="rounded-md border border-border bg-bg px-2.5 py-1.5 text-text">{{ __('landing.case_clue_2') }}</code>
                            <span class="text-game" aria-hidden="true">&rarr;</span>
                            <code class="rounded-md border border-game/60 bg-bg px-2.5 py-1.5 font-semibold text-game">{{ __('landing.case_clue_3') }}</code>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-border pt-5">
                        <span class="font-mono text-xs font-semibold tabular-nums text-xp">{{ __('landing.card_case1_meta') }}</span>
                        <a href="{{ $caseUrl }}" data-click-spark class="{{ $buttonSecondary }}">{{ __('landing.card_case1_cta') }}</a>
                    </div>
                </article>
            </div>
        </section>
    </main>

    {{-- Compact Architectural Footer --}}
    <footer class="relative z-10 border-t border-border bg-surface">
        <div class="mx-auto w-full max-w-6xl px-6 py-10 lg:px-8">
            <div class="grid gap-8 md:grid-cols-12 md:items-start">
                <div class="space-y-3 md:col-span-5">
                    <a href="{{ route('home') }}" aria-label="KyuelKuest" class="inline-flex">
                        <x-brand-logo />
                    </a>
                    <p class="max-w-[36ch] text-sm leading-6 text-text-muted">
                        {{ __('landing.footer_summary') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <form method="POST" action="{{ route('locale.switch', $nextLocale) }}" data-locale-form>
                            @csrf
                            <button
                                type="submit"
                                translate="no"
                                aria-label="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                                class="h-9 cursor-pointer rounded-lg border border-border bg-bg px-3 font-mono text-xs font-semibold text-text transition-colors hover:bg-surface-elevated"
                            >
                                {{ strtoupper($activeLocale) }} &rarr; {{ strtoupper($nextLocale) }}
                            </button>
                        </form>
                        <button
                            type="button"
                            data-theme-toggle
                            aria-pressed="false"
                            aria-label="{{ __('nav.switch_theme') }}"
                            class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-lg border border-border bg-bg px-3 text-xs font-medium text-text transition-colors hover:bg-surface-elevated"
                        >
                            <svg class="theme-icon-sun h-3.5 w-3.5 text-xp" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                            <svg class="theme-icon-moon h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                            <span>{{ __('nav.switch_theme') }}</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 text-sm md:col-span-4">
                    <nav aria-label="{{ __('landing.footer_col_learn') }}" class="space-y-2.5">
                        <p class="font-mono text-xs font-semibold text-text">{{ __('landing.footer_col_learn') }}</p>
                        <ul class="space-y-2 text-text-muted">
                            <li><a href="#features" class="transition-colors hover:text-primary">{{ __('landing.nav_features') }}</a></li>
                            <li><a href="#compare" class="transition-colors hover:text-primary">{{ __('landing.nav_compare') }}</a></li>
                            <li><a href="#path" class="transition-colors hover:text-primary">{{ __('nav.journey') }}</a></li>
                        </ul>
                    </nav>
                    <nav aria-label="{{ __('landing.footer_col_workspace') }}" class="space-y-2.5">
                        <p class="font-mono text-xs font-semibold text-text">{{ __('landing.footer_col_workspace') }}</p>
                        <ul class="space-y-2 text-text-muted">
                            <li><a href="{{ $lessonUrl }}" class="transition-colors hover:text-primary">{{ __('landing.nav_try') }}</a></li>
                            @auth
                                <li><a href="{{ route('dashboard') }}" class="transition-colors hover:text-primary">{{ __('nav.dashboard') }}</a></li>
                                <li><a href="{{ route('playground') }}" class="transition-colors hover:text-primary">{{ __('nav.playground') }}</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="transition-colors hover:text-primary">{{ __('nav.login') }}</a></li>
                                <li><a href="{{ route('register') }}" class="transition-colors hover:text-primary">{{ __('landing.cta_primary') }}</a></li>
                            @endauth
                        </ul>
                    </nav>
                </div>

                <div class="flex flex-col items-start gap-3 md:col-span-3 md:items-end">
                    <span class="font-mono text-xs text-text-muted" translate="no">{{ __('landing.footer_engine_pg') }}</span>
                    <button
                        type="button"
                        data-back-to-top
                        data-click-spark
                        class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-lg border border-border bg-bg px-3 font-mono text-xs font-medium text-text transition-colors hover:border-text"
                    >
                        <span>{{ __('landing.footer_back_top') }}</span>
                        <span aria-hidden="true">&uarr;</span>
                    </button>
                </div>
            </div>

            <div class="mt-8 border-t border-border pt-5 text-xs text-text-muted">
                <p>{{ __('landing.footer_note') }}</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const savedY = sessionStorage.getItem('kyuelkuest-restore-scroll');
            if (savedY !== null) {
                sessionStorage.removeItem('kyuelkuest-restore-scroll');
                const y = Number(savedY);
                if (!Number.isNaN(y) && y > 0) {
                    window.scrollTo({ top: y, behavior: 'instant' });
                }
                document.documentElement.classList.remove('is-restoring-scroll');
            }
        })();
    </script>
</body>
</html>
