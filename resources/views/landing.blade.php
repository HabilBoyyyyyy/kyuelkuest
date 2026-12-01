<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }

            if (sessionStorage.getItem('kyuelkuest-restore-scroll') !== null) {
                document.documentElement.classList.add('is-restoring-scroll');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-landing-root class="landing landing-sky-wash relative min-h-screen overflow-x-clip text-text antialiased">
    @php
        $activeLocale = app()->getLocale();
        $nextLocale = $activeLocale === 'en' ? 'id' : 'en';
        $lessonUrl = route('lessons.show', 'what-is-a-database');
        $caseUrl = auth()->check() ? route('games.detective', 'missing-campus-coffee-fund') : route('register');

        $buttonBase = 'inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-[background-color,transform,box-shadow] duration-100';
        $buttonPrimary = $buttonBase . ' bg-primary text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-[3px] active:shadow-none';
        $buttonSecondary = $buttonBase . ' border border-border bg-bg text-text hover:bg-surface-elevated active:translate-y-px';
        $headerCta = 'hidden h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] transition-[background-color,transform,box-shadow] duration-100 hover:bg-primary-hover active:translate-y-[3px] active:shadow-none group-data-[scrolled]:inline-flex';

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
                'chips' => ['SELECT', 'FROM', 'PRIMARY KEY', 'FOREIGN KEY'],
                'file' => 'level_01.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> id, name, created_at</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> learners</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">LIMIT</span> 5;</div>',
                ]),
            ],
            2 => [
                'chips' => ['WHERE', 'ILIKE', 'IS NULL', 'ORDER BY'],
                'file' => 'level_02.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> order_id, total_amount</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> orders</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">WHERE</span> paid_at <span class="font-bold text-primary">IS NOT NULL ORDER BY</span> total_amount <span class="font-bold text-primary">DESC</span>;</div>',
                ]),
            ],
            3 => [
                'chips' => ['INNER JOIN', 'LEFT JOIN', 'GROUP BY', 'HAVING'],
                'file' => 'level_03.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> c.city, <span class="text-game">SUM</span>(o.total_amount) <span class="font-bold text-primary">AS</span> revenue</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> customers c <span class="font-bold text-primary">JOIN</span> orders o <span class="font-bold text-primary">USING</span> (customer_id)</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">GROUP BY</span> c.city <span class="font-bold text-primary">HAVING</span> <span class="text-game">COUNT</span>(*) &gt;= 3;</div>',
                ]),
            ],
            4 => [
                'chips' => ['WITH (CTE)', 'CASE WHEN', 'COALESCE', 'Subqueries'],
                'file' => 'level_04.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">WITH</span> active_users <span class="font-bold text-primary">AS</span> (<span class="font-bold text-primary">SELECT</span> user_id <span class="font-bold text-primary">FROM</span> sessions)</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">SELECT</span> u.name, <span class="text-game">COALESCE</span>(p.xp, 0) <span class="font-bold text-primary">AS</span> xp</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">FROM</span> active_users a <span class="font-bold text-primary">JOIN</span> users u <span class="font-bold text-primary">ON</span> u.id = a.user_id;</div>',
                ]),
            ],
            5 => [
                'chips' => ['OVER (PARTITION BY)', 'RANK()', 'LAG()', 'DATE_TRUNC'],
                'file' => 'level_05.sql',
                'codeHtml' => implode('', [
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> learner_id, <span class="text-game">DATE_TRUNC</span>(<span class="text-success">\'week\'</span>, ran_at) <span class="font-bold text-primary">AS</span> wk,</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span>  <span class="text-game">RANK</span>() <span class="font-bold text-primary">OVER</span> (<span class="font-bold text-primary">PARTITION BY</span> level_id <span class="font-bold text-primary">ORDER BY</span> xp <span class="font-bold text-primary">DESC</span>)</div>',
                    '<div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">FROM</span> weekly_scores;</div>',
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
                <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
                    <a href="#features" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_features') }}</a>
                    <a href="#compare" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_compare') }}</a>
                    <a href="#path" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('nav.journey') }}</a>
                    <a href="{{ $lessonUrl }}" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_try') }}</a>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('locale.switch', $nextLocale) }}" data-locale-form>
                    @csrf
                    <button type="submit" class="h-9 cursor-pointer rounded-md border border-border bg-bg px-3 text-xs font-semibold text-text transition-colors duration-100 hover:bg-surface-elevated">
                        {{ strtoupper($activeLocale) }}
                    </button>
                </form>

                <button
                    type="button"
                    aria-label="{{ __('nav.switch_theme') }}"
                    onclick="const r=document.documentElement;const n=r.getAttribute('data-theme')==='dark'?'light':'dark';r.setAttribute('data-theme',n);localStorage.setItem('kyuelkuest-theme',n);"
                    class="grid h-9 w-9 cursor-pointer place-items-center rounded-md border border-border bg-bg text-text transition-colors duration-100 hover:bg-surface-elevated"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="{{ $headerCta }}">
                        {{ __('landing.cta_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden h-9 items-center px-3 text-sm font-semibold text-text transition-colors duration-100 hover:text-primary sm:inline-flex">
                        {{ __('nav.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="{{ $headerCta }}">
                        {{ __('landing.cta_primary') }}
                    </a>
                @endauth
            </div>
        </div>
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

    <main class="relative z-10 mx-auto w-full max-w-6xl px-6 lg:px-8">

        {{-- 01: Interactive SQL Workbench Showcase --}}
        <section id="features" data-scroll-band class="scroll-mt-20 py-20 lg:py-28">
            <div class="flex flex-wrap items-baseline gap-4 border-b border-border/70 pb-6">
                <span data-reveal="mask" data-scramble="01" class="font-mono text-sm font-semibold text-primary">01</span>
                <h2 data-reveal="mask" style="--i: 1" class="max-w-[28ch] font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">
                    {{ __('landing.features_title') }}
                </h2>
            </div>

            <div class="mt-12 grid items-start gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="space-y-3.5 lg:col-span-5">
                    @foreach ([
                        'sandbox' => 1,
                        'grader' => 2,
                        'case' => 3,
                    ] as $key => $n)
                        <button
                            type="button"
                            data-feature-trigger="{{ $key }}"
                            data-tilt-card
                            data-reveal="fold"
                            style="--i: {{ $n }}"
                            class="feature-trigger w-full cursor-pointer rounded-lg border border-border bg-bg/85 p-5 text-left transition-colors hover:border-text-muted {{ $loop->first ? 'is-active' : '' }}"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-mono text-xs font-semibold text-primary">0{{ $n }}</span>
                                <span class="rounded-md border border-border bg-surface px-2 py-0.5 font-mono text-xs text-text-muted">
                                    {{ __("landing.feat_{$n}_tag") }}
                                </span>
                            </div>
                            <h3 class="mt-2.5 text-base font-bold text-text">{{ __("landing.feat_{$n}_title") }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-text-muted">{{ __("landing.feat_{$n}_body") }}</p>
                        </button>
                    @endforeach
                </div>

                <div class="lg:col-span-7" data-reveal="fold" style="--i: 2">
                    <script type="application/json" id="landing-scenarios">@json($workbenchScenarios)</script>
                    <figure
                        id="sql-demo"
                        data-tilt-card
                        class="overflow-hidden rounded-lg border border-border bg-bg"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated px-3 py-2">
                            <div class="flex flex-wrap items-center gap-1.5" role="tablist">
                                @foreach ([
                                    'sandbox' => __('landing.demo_tab_sandbox'),
                                    'grader' => __('landing.demo_tab_grader'),
                                    'case' => __('landing.demo_tab_case'),
                                ] as $tabKey => $tabLabel)
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                        data-demo-tab="{{ $tabKey }}"
                                        class="demo-tab-btn cursor-pointer rounded-md border border-transparent px-3 py-1 font-mono text-xs font-medium text-text-muted transition-colors hover:text-text {{ $loop->first ? 'is-active' : '' }}"
                                    >
                                        {{ $tabLabel }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-2.5">
                                <span data-demo-file class="hidden font-mono text-xs text-text-muted sm:inline">query.sql</span>
                                <button
                                    id="run-demo"
                                    type="button"
                                    class="h-8 cursor-pointer rounded-md bg-primary px-4 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] transition-[background-color,transform,box-shadow] duration-100 hover:bg-primary-hover active:translate-y-[2px] active:shadow-none"
                                >
                                    {{ __('landing.demo_run') }}
                                </button>
                            </div>
                        </div>

                        <div data-demo-code class="overflow-x-auto border-b border-border bg-bg px-4 py-4 font-mono text-xs leading-7 sm:text-sm">
                            {!! $workbenchScenarios['sandbox']['codeHtml'] !!}
                        </div>

                        <div class="space-y-3 bg-surface/65 p-4">
                            <p data-demo-meta class="text-xs text-text-muted">
                                {!! $workbenchScenarios['sandbox']['metaHtml'] !!}
                            </p>

                            <div class="overflow-x-auto rounded-md border border-border bg-bg">
                                <table class="w-full border-collapse text-left font-mono text-xs">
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
                    </figure>
                </div>
            </div>
        </section>

        {{-- 02: Scroll-Scrubbed Comparison Showcase --}}
        <section id="compare" data-scroll-band class="scroll-mt-20 border-t border-border/80 py-20 lg:py-28">
            <div class="flex flex-wrap items-baseline gap-4">
                <span data-reveal="mask" data-scramble="02" class="font-mono text-sm font-semibold text-primary">02</span>
                <h2 data-reveal="mask" style="--i: 1" class="max-w-[24ch] font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">
                    {{ __('landing.compare_title') }}
                </h2>
            </div>

            <div class="relative mt-12">
                <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-8 hidden h-[calc(100%-2rem)] w-4 md:left-[calc(50%-8px)] md:block" preserveAspectRatio="none" viewBox="0 0 16 400">
                    <path data-draw-path data-draw-start="0.12" data-draw-end="0.78" d="M8 0 V400" stroke="var(--color-border)" stroke-width="2" fill="none" />
                </svg>

                <div class="mb-4 hidden grid-cols-12 gap-6 px-1 text-xs font-semibold text-text-muted md:grid">
                    <span class="col-span-5">{{ __('landing.cmp_col_alone') }}</span>
                    <span class="col-span-2 text-center font-mono">{{ __('landing.cmp_col_aspect') }}</span>
                    <span class="col-span-5 text-text">{{ __('landing.cmp_col_kk') }}</span>
                </div>

                <div class="space-y-4">
                    @foreach ([1, 2, 3, 4] as $row)
                        <div class="grid items-stretch gap-3 md:grid-cols-12 md:gap-6">
                            <div
                                data-reveal="slide-left"
                                style="--i: {{ $row }}"
                                class="rounded-lg border border-border bg-surface/70 p-5 md:col-span-5"
                            >
                                <p class="font-mono text-xs text-text-muted md:hidden">{{ __('landing.cmp_col_alone') }}</p>
                                <p class="mt-1 text-sm leading-6 text-text-muted md:mt-0">
                                    {{ __("landing.cmp_{$row}_b") }}
                                </p>
                            </div>

                            <div class="hidden items-center justify-center md:col-span-2 md:flex">
                                <span
                                    data-reveal="mask"
                                    style="--i: {{ $row }}"
                                    class="relative z-10 rounded-md border border-border bg-bg px-3 py-1 font-mono text-xs font-semibold text-text"
                                >
                                    {{ __("landing.cmp_{$row}_a") }}
                                </span>
                            </div>

                            <div
                                data-reveal="slide-right"
                                data-tilt-card
                                style="--i: {{ $row }}"
                                class="flex flex-col justify-between gap-3 rounded-lg border border-border bg-bg p-5 md:col-span-5"
                            >
                                <div>
                                    <div class="flex items-center justify-between gap-2 md:hidden">
                                        <span class="font-mono text-xs font-semibold text-text">{{ __("landing.cmp_{$row}_a") }}</span>
                                        <span class="text-xs font-semibold text-primary">{{ __('landing.cmp_col_kk') }}</span>
                                    </div>
                                    <p class="mt-1.5 text-sm font-medium leading-6 text-text md:mt-0">
                                        {{ __("landing.cmp_{$row}_c") }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-3 border-t border-border pt-2.5 font-mono text-xs">
                                    <span class="text-secondary">{{ __("landing.cmp_{$row}_artifact") }}</span>
                                    @if ($row === 4)
                                        <span class="inline-flex items-center gap-1" aria-hidden="true">
                                            @for ($d = 0; $d < 7; $d++)
                                                <span class="h-2.5 w-2.5 rounded-[2px] {{ $d < 5 ? 'bg-success' : 'bg-surface-elevated border border-border' }}"></span>
                                            @endfor
                                        </span>
                                    @else
                                        <span class="h-2 w-2 rounded-[2px] bg-success" aria-hidden="true"></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 03: Interactive Curriculum Explorer (Master-Detail Level Inspector) --}}
        <section id="path" data-scroll-band class="scroll-mt-20 border-t border-border/80 py-20 lg:py-28">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-baseline gap-4">
                        <span data-reveal="mask" data-scramble="03" class="font-mono text-sm font-semibold text-primary">03</span>
                        <h2 data-reveal="mask" style="--i: 1" class="max-w-[24ch] font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">
                            {{ __('landing.path_title') }}
                        </h2>
                    </div>
                    <p data-reveal="mask" style="--i: 2" class="max-w-[54ch] text-sm leading-6 text-text-muted sm:text-base">
                        {{ __('landing.path_subtitle') }}
                    </p>
                </div>

                <a
                    data-reveal="mask"
                    style="--i: 2"
                    href="{{ auth()->check() ? route('roadmap') : route('register') }}"
                    class="{{ $buttonSecondary }}"
                >
                    {{ __('landing.path_cta') }}
                </a>
            </div>

            <script type="application/json" id="landing-levels">@json($levelDetails)</script>

            <div class="mt-12 grid items-start gap-6 lg:grid-cols-12 lg:gap-8">
                {{-- Left: 5-Level Selector List with vertical SVG scroll trace --}}
                <div class="relative space-y-2.5 lg:col-span-5" role="tablist" aria-label="{{ __('landing.path_title') }}">
                    <svg aria-hidden="true" class="pointer-events-none absolute left-5 top-6 hidden h-[calc(100%-3rem)] w-3 sm:block" preserveAspectRatio="none" viewBox="0 0 12 400">
                        <path data-draw-path data-draw-start="0.14" data-draw-end="0.72" d="M6 0 V400" stroke="var(--color-border)" stroke-width="1.5" fill="none" />
                    </svg>

                    @foreach ($levelDetails as $idx => $lvl)
                        <button
                            type="button"
                            role="tab"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            data-level-trigger="{{ $idx }}"
                            data-reveal="slide-left"
                            style="--i: {{ $idx + 1 }}"
                            class="level-tab-btn relative z-10 flex w-full cursor-pointer items-center justify-between gap-4 rounded-lg border border-border bg-bg p-4 text-left transition-colors hover:border-text-muted {{ $idx === 0 ? 'is-active' : '' }}"
                        >
                            <div class="flex items-center gap-3.5 min-w-0">
                                <span class="font-mono text-xs font-semibold text-primary shrink-0">{{ $lvl['order'] }}</span>
                                <span class="truncate text-sm font-bold text-text sm:text-base">{{ $lvl['title'] }}</span>
                            </div>
                            <span class="shrink-0 text-xs font-semibold {{ $lvl['isPublished'] ? 'text-success' : 'text-text-muted' }}">
                                {{ $lvl['statusLabel'] }}
                            </span>
                        </button>
                    @endforeach
                </div>

                {{-- Right: Interactive Level Dossier + Live SQL Sample --}}
                <div class="lg:col-span-7" data-reveal="fold" style="--i: 2">
                    <div
                        id="level-panel"
                        data-tilt-card
                        class="flex flex-col justify-between gap-6 rounded-lg border border-border bg-bg p-6 sm:p-8"
                    >
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-3">
                                <span data-level-order class="font-mono text-xs font-semibold text-text-muted">
                                    {{ $levelDetails[0]['order'] ?? '01' }} / 05
                                </span>
                                <span data-level-status class="text-xs font-semibold {{ ($levelDetails[0]['isPublished'] ?? true) ? 'text-success' : 'text-text-muted' }}">
                                    {{ $levelDetails[0]['statusLabel'] ?? '' }}
                                </span>
                            </div>

                            <h3 data-level-title class="font-heading text-xl font-semibold leading-snug text-text sm:text-2xl">
                                {{ $levelDetails[0]['title'] ?? '' }}
                            </h3>

                            <p data-level-desc class="max-w-[52ch] text-sm leading-6 text-text-muted sm:text-base">
                                {{ $levelDetails[0]['description'] ?? '' }}
                            </p>

                            <div class="space-y-2 pt-1">
                                <span class="block font-mono text-xs text-text-muted">{{ __('landing.path_topics_label') }}</span>
                                <div data-level-chips class="flex flex-wrap gap-2">
                                    @foreach ($levelDetails[0]['chips'] ?? [] as $chip)
                                        <code class="rounded-md border border-border bg-surface px-2.5 py-1 font-mono text-xs text-text">{{ $chip }}</code>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-md border border-border bg-surface">
                            <div class="flex items-center justify-between border-b border-border bg-surface-elevated px-4 py-2 font-mono text-xs">
                                <span class="text-text-muted">{{ __('landing.path_sample_label') }}</span>
                                <span data-level-file class="font-semibold text-text">{{ $levelDetails[0]['file'] ?? 'level_01.sql' }}</span>
                            </div>
                            <div data-level-code class="overflow-x-auto bg-bg px-4 py-3.5 font-mono text-xs leading-6 sm:text-[13px]">
                                {!! $levelDetails[0]['codeHtml'] ?? '' !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 04: Launchpad (Lesson 1 + SQL Detective Case #1) --}}
        <section id="start" data-scroll-band class="scroll-mt-20 border-t border-border/80 py-20 lg:py-28">
            <div class="flex flex-wrap items-baseline gap-4">
                <span data-reveal="mask" data-scramble="04" class="font-mono text-sm font-semibold text-primary">04</span>
                <h2 data-reveal="mask" style="--i: 1" class="max-w-[26ch] font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">
                    {{ __('landing.start_title') }}
                </h2>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-12">
                <article
                    data-reveal="slide-left"
                    data-tilt-card
                    style="--i: 1"
                    class="flex flex-col justify-between gap-6 rounded-lg border border-border bg-bg p-6 sm:p-8 lg:col-span-6"
                >
                    <div class="space-y-4">
                        <p class="font-mono text-xs font-semibold text-primary">{{ __('landing.card_lesson1_tag') }}</p>
                        <h3 class="font-heading text-xl font-semibold leading-snug text-text">{{ __('landing.card_lesson1_title') }}</h3>
                        <p class="text-sm leading-6 text-text-muted">{{ __('landing.card_lesson1_body') }}</p>

                        <div class="rounded-md border border-border bg-surface px-4 py-3 font-mono text-xs leading-6">
                            <div><span class="font-bold text-primary">SELECT</span> * <span class="font-bold text-primary">FROM</span> customers</div>
                            <div><span class="font-bold text-primary">WHERE</span> country = <span class="text-success">'Indonesia'</span>;</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 border-t border-border pt-5">
                        <span class="font-mono text-xs text-text-muted">7 parts · auto-graded</span>
                        <a href="{{ $lessonUrl }}" class="{{ $buttonPrimary }}">{{ __('landing.card_lesson1_cta') }}</a>
                    </div>
                </article>

                <article
                    data-reveal="slide-right"
                    data-tilt-card
                    style="--i: 2"
                    class="flex flex-col justify-between gap-6 rounded-lg border border-border bg-bg p-6 sm:p-8 lg:col-span-6"
                >
                    <div class="space-y-4">
                        <p class="font-mono text-xs font-semibold text-game">{{ __('landing.card_case1_tag') }}</p>
                        <h3 class="font-heading text-xl font-semibold leading-snug text-text">{{ __('landing.card_case1_title') }}</h3>
                        <p class="text-sm leading-6 text-text-muted">{{ __('landing.card_case1_body') }}</p>

                        <div class="rounded-md border border-border bg-surface p-3.5">
                            <svg viewBox="0 0 420 58" class="h-auto w-full" fill="none" aria-hidden="true">
                                <rect x="4" y="10" width="110" height="36" rx="6" fill="var(--color-bg)" stroke="var(--color-border)" stroke-width="1.25" />
                                <text x="59" y="32" text-anchor="middle" fill="var(--color-text)" font-family="JetBrains Mono, monospace" font-size="11">{{ __('landing.case_clue_1') }}</text>

                                <path data-draw-path data-draw-start="0.18" data-draw-end="0.62" d="M 114 28 H 154" stroke="var(--color-game)" stroke-width="2" />
                                <rect x="154" y="10" width="112" height="36" rx="6" fill="var(--color-bg)" stroke="var(--color-border)" stroke-width="1.25" />
                                <text x="210" y="32" text-anchor="middle" fill="var(--color-text)" font-family="JetBrains Mono, monospace" font-size="11">{{ __('landing.case_clue_2') }}</text>

                                <path data-draw-path data-draw-start="0.34" data-draw-end="0.78" d="M 266 28 H 306" stroke="var(--color-game)" stroke-width="2" />
                                <rect x="306" y="10" width="110" height="36" rx="6" fill="var(--color-bg)" stroke="var(--color-game)" stroke-width="1.25" />
                                <text x="361" y="32" text-anchor="middle" fill="var(--color-game)" font-family="JetBrains Mono, monospace" font-size="11">{{ __('landing.case_clue_3') }}</text>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 border-t border-border pt-5">
                        <span class="font-mono text-xs font-semibold text-xp">+150 XP · 4 chapters</span>
                        <a href="{{ $caseUrl }}" class="{{ $buttonSecondary }}">{{ __('landing.card_case1_cta') }}</a>
                    </div>
                </article>
            </div>
        </section>
    </main>

    {{-- Compact Architectural Footer --}}
    <footer class="relative z-10 border-t border-border bg-surface/85">
        <div class="mx-auto w-full max-w-6xl px-6 py-10 lg:px-8">
            <div class="grid gap-8 md:grid-cols-12 md:items-start">
                <div class="space-y-3 md:col-span-5">
                    <x-brand-logo />
                    <p class="max-w-[36ch] text-sm leading-6 text-text-muted">
                        {{ __('landing.footer_summary') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <form method="POST" action="{{ route('locale.switch', $nextLocale) }}" data-locale-form>
                            @csrf
                            <button type="submit" class="h-8 cursor-pointer rounded-md border border-border bg-bg px-2.5 font-mono text-xs font-semibold text-text transition-colors hover:bg-surface-elevated">
                                {{ strtoupper($activeLocale) }} &rarr; {{ strtoupper($nextLocale) }}
                            </button>
                        </form>
                        <button
                            type="button"
                            aria-label="{{ __('nav.switch_theme') }}"
                            onclick="const r=document.documentElement;const n=r.getAttribute('data-theme')==='dark'?'light':'dark';r.setAttribute('data-theme',n);localStorage.setItem('kyuelkuest-theme',n);"
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-md border border-border bg-bg px-2.5 text-xs font-medium text-text transition-colors hover:bg-surface-elevated"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                            <span>{{ __('nav.switch_theme') }}</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 text-sm md:col-span-4">
                    <ul class="space-y-2 text-text-muted">
                        <li><a href="#features" class="transition-colors hover:text-primary">{{ __('landing.nav_features') }}</a></li>
                        <li><a href="#compare" class="transition-colors hover:text-primary">{{ __('landing.nav_compare') }}</a></li>
                        <li><a href="#path" class="transition-colors hover:text-primary">{{ __('nav.journey') }}</a></li>
                    </ul>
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
                </div>

                <div class="flex flex-col items-start gap-3 md:col-span-3 md:items-end">
                    <span class="font-mono text-xs text-text-muted">{{ __('landing.footer_engine_pg') }}</span>
                    <button
                        type="button"
                        data-back-to-top
                        class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-border bg-bg px-3 py-1.5 font-mono text-xs font-medium text-text transition-colors hover:border-text"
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
