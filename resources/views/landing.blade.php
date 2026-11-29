<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KyuelKuest — {{ __('landing.meta_title') }}</title>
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
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing min-h-screen bg-bg text-text antialiased">
    @php
        $activeLocale = app()->getLocale();
        $nextLocale = $activeLocale === 'en' ? 'id' : 'en';
        $lessonUrl = route('lessons.show', 'what-is-a-database');
        $buttonBase = 'inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-[background-color,transform,box-shadow] duration-100';
        $buttonPrimary = $buttonBase . ' bg-primary text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-[3px] active:shadow-none';
        $buttonSecondary = $buttonBase . ' border border-border bg-bg text-text hover:bg-surface-elevated active:translate-y-px';
        // Header button: hidden until the page is scrolled (no `inline-flex` here, so `hidden` is not overridden)
        $headerCta = 'hidden h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] transition-[background-color,transform,box-shadow] duration-100 hover:bg-primary-hover active:translate-y-[3px] active:shadow-none group-data-[scrolled]:inline-flex';
    @endphp

    {{-- Navigation: transparent over the hero, solid after you scroll (see script at the bottom) --}}
    <header id="site-header" class="group fixed inset-x-0 top-0 z-30 border-b border-transparent transition-colors duration-150 data-[scrolled]:border-border data-[scrolled]:bg-bg">
        <div class="flex items-center justify-between gap-4 px-6 py-3.5 lg:px-12">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" aria-label="KyuelKuest"><x-brand-logo /></a>
                <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
                    <a href="#features" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_features') }}</a>
                    <a href="#path" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('nav.journey') }}</a>
                    <a href="{{ $lessonUrl }}" class="text-text-muted transition-colors duration-100 hover:text-text">{{ __('landing.nav_try') }}</a>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('locale.switch', $nextLocale) }}">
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

    {{-- Hero: the only full-width section.
         Wide screens: SVG fills the hero and the text sits over its empty left side.
         Other screens: text first, SVG underneath (a taller SVG on phones). --}}
    <section class="relative isolate border-b border-border bg-bg wide:h-svh wide:min-h-[40rem] wide:overflow-hidden">
        <div class="relative z-10 px-6 pb-6 pt-28 sm:pt-32 lg:px-12 wide:pb-0 wide:pl-[6vw] wide:pt-[33vh]">
            <div class="max-w-xl wide:max-w-[30vw]">
                <h1 class="font-heading text-[length:clamp(2rem,8vw,3rem)] font-semibold leading-[1.1] tracking-tight text-balance wide:text-[length:clamp(2rem,3vw,3.75rem)]">
                    @foreach (explode(' ', __('landing.hero_title')) as $i => $word)
                        <span class="rise inline-block" style="--i: {{ $i }}">{{ $word }}</span>{{ ' ' }}
                    @endforeach
                </h1>

                <p class="rise mt-5 max-w-[36ch] text-base leading-relaxed text-text-muted wide:text-[length:clamp(1rem,1.15vw,1.25rem)]" style="--i: 6">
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
        </div>

        {{-- Four copies of the artwork. app.css shows only the one that matches the theme and screen shape.
             They are <img> tags (not inline SVG) so the SVG's own animations keep running. --}}
        <div class="wide:absolute wide:inset-0 wide:-z-10">
            <img src="{{ asset('images/hero/kyuelkuest-hero-light.svg') }}" alt="" aria-hidden="true" width="1600" height="900" class="hero-art is-light is-wide h-full w-full object-cover object-[15%_50%] [mask-image:linear-gradient(to_bottom,transparent,#000_5%)] wide:[mask-image:none]">
            <img src="{{ asset('images/hero/kyuelkuest-hero-dark.svg') }}" alt="" aria-hidden="true" width="1600" height="900" class="hero-art is-dark is-wide h-full w-full object-cover object-[15%_50%] [mask-image:linear-gradient(to_bottom,transparent,#000_5%)] wide:[mask-image:none]">
            <img src="{{ asset('images/hero/kyuelkuest-hero-light-mobile.svg') }}" alt="" aria-hidden="true" width="900" height="1500" class="hero-art is-light is-tall h-auto w-full [mask-image:linear-gradient(to_bottom,transparent,#000_5%)] wide:[mask-image:none]">
            <img src="{{ asset('images/hero/kyuelkuest-hero-dark-mobile.svg') }}" alt="" aria-hidden="true" width="900" height="1500" class="hero-art is-dark is-tall h-auto w-full [mask-image:linear-gradient(to_bottom,transparent,#000_5%)] wide:[mask-image:none]">
        </div>
    </section>

    {{-- Everything below the hero sits in one centred column --}}
    <main class="mx-auto w-full max-w-6xl px-6 lg:px-8">

        {{-- Features + result preview --}}
        <section id="features" class="grid scroll-mt-16 gap-12 py-20 lg:grid-cols-12 lg:gap-16 lg:py-28">
            <div class="lg:col-span-5">
                <h2 class="font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">{{ __('landing.features_title') }}</h2>

                <dl class="mt-10 divide-y divide-border border-y border-border">
                    @foreach ([1, 2, 3] as $n)
                        <div class="py-5">
                            <dt class="font-bold">{{ __("landing.feat_{$n}_title") }}</dt>
                            <dd class="mt-1.5 max-w-[46ch] text-sm leading-6 text-text-muted">{{ __("landing.feat_{$n}_body") }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="lg:col-span-7">
                <figure id="sql-demo" class="overflow-hidden rounded-lg border border-border bg-surface">
                    <div class="flex items-center justify-between border-b border-border bg-surface-elevated py-2 pl-4 pr-2">
                        <span class="font-mono text-xs font-semibold">query.sql</span>
                        <button id="run-demo" type="button" class="h-8 cursor-pointer rounded-md bg-primary px-4 text-xs font-semibold text-on-primary transition-[background-color,transform] duration-100 hover:bg-primary-hover active:translate-y-px">
                            {{ __('landing.demo_run') }}
                        </button>
                    </div>

                    <div class="overflow-x-auto border-b border-border bg-bg p-5 font-mono text-xs leading-7 sm:text-sm">
                        <div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">1</span><span class="font-bold text-primary">SELECT</span> name, city, membership_tier</div>
                        <div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">2</span><span class="font-bold text-primary">FROM</span> customers</div>
                        <div class="whitespace-nowrap"><span class="mr-4 select-none text-text-muted">3</span><span class="font-bold text-primary">WHERE</span> city = <span class="text-success">'Jakarta'</span> <span class="font-bold text-primary">AND</span> membership_tier <span class="font-bold text-primary">IS NOT NULL</span>;</div>
                    </div>

                    <div class="space-y-3 p-4">
                        <p class="text-xs text-text-muted">{{ __('landing.demo_meta') }}</p>
                        <div class="overflow-x-auto rounded-md border border-border bg-bg">
                            <table class="w-full border-collapse text-left font-mono text-xs">
                                <thead class="border-b border-border bg-surface-elevated text-text-muted">
                                    <tr>
                                        <th class="px-3 py-2 font-semibold">name</th>
                                        <th class="px-3 py-2 font-semibold">city</th>
                                        <th class="px-3 py-2 font-semibold">membership_tier</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <tr class="demo-reveal" style="--i: 1"><td class="px-3 py-2">Maya Pratama</td><td class="px-3 py-2">Jakarta</td><td class="px-3 py-2 font-semibold text-xp">Gold</td></tr>
                                    <tr class="demo-reveal" style="--i: 2"><td class="px-3 py-2">Nadia Putri</td><td class="px-3 py-2">Jakarta</td><td class="px-3 py-2 font-semibold text-secondary">Silver</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="demo-reveal text-sm font-semibold text-success" style="--i: 3">{{ __('landing.demo_match') }}</p>
                    </div>
                </figure>
            </div>
        </section>

        {{-- Comparison --}}
        <section id="compare" class="scroll-mt-16 border-t border-border py-20 lg:py-28">
            <h2 class="max-w-[24ch] font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">{{ __('landing.compare_title') }}</h2>

            <div class="mt-12 text-sm leading-6">
                <div class="hidden grid-cols-[11rem_1fr_1fr] gap-x-8 border-b border-border pb-3 font-semibold md:grid">
                    <span>{{ __('landing.cmp_col_aspect') }}</span>
                    <span class="text-text-muted">{{ __('landing.cmp_col_alone') }}</span>
                    <span class="border-l-2 border-primary pl-6 text-primary">{{ __('landing.cmp_col_kk') }}</span>
                </div>

                @foreach ([1, 2, 3, 4] as $row)
                    <div class="grid gap-x-8 border-b border-border md:grid-cols-[11rem_1fr_1fr]">
                        <p class="pt-5 font-bold md:py-5">{{ __("landing.cmp_{$row}_a") }}</p>
                        <p class="pt-2 text-text-muted md:py-5">
                            <span class="mb-0.5 block text-xs md:hidden">{{ __('landing.cmp_col_alone') }}</span>
                            {{ __("landing.cmp_{$row}_b") }}
                        </p>
                        <p class="pb-5 pt-3 md:border-l-2 md:border-primary md:py-5 md:pl-6">
                            <span class="mb-0.5 block text-xs font-semibold text-primary md:hidden">{{ __('landing.cmp_col_kk') }}</span>
                            {{ __("landing.cmp_{$row}_c") }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Learning path: the blocks rise like the staircase in the hero --}}
        <section id="path" class="scroll-mt-16 border-t border-border py-20 lg:py-28">
            <h2 class="max-w-[24ch] font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl">{{ __('landing.path_title') }}</h2>

            <ol class="mt-12 grid gap-3 lg:grid-cols-5 lg:items-end lg:gap-2">
                @foreach ($levels as $lvl)
                    <li
                        class="flex flex-col gap-3 border-t-2 bg-surface p-5 lg:min-h-[calc(14rem_+_var(--i)_*_2.5rem)] {{ $lvl['is_published'] ? 'border-primary' : 'border-border' }}"
                        style="--i: {{ $loop->index }}"
                    >
                        <span class="font-heading text-xl font-semibold text-text-muted">{{ $lvl['order'] }}</span>
                        <h3 class="font-bold leading-snug">{{ $lvl['title'] }}</h3>
                        <p class="text-sm leading-6 text-text-muted">{{ $lvl['description'] }}</p>
                        <p class="mt-auto pt-2 text-sm font-semibold {{ $lvl['is_published'] ? 'text-success' : 'text-text-muted' }}">
                            {{ $lvl['is_published'] ? __('landing.level_live') : __('landing.level_soon') }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Start now --}}
        <section id="start" class="grid scroll-mt-16 gap-12 border-t border-border py-20 lg:grid-cols-12 lg:gap-16 lg:py-28">
            <h2 class="font-heading text-2xl font-semibold leading-tight tracking-tight text-balance sm:text-3xl lg:col-span-5">{{ __('landing.start_title') }}</h2>

            <div class="divide-y divide-border border-y border-border lg:col-span-7">
                <article class="grid gap-5 py-8 sm:grid-cols-[1fr_auto] sm:items-end sm:gap-8">
                    <div>
                        <p class="text-sm font-semibold text-primary">{{ __('landing.card_lesson1_tag') }}</p>
                        <h3 class="mt-2 text-lg font-bold leading-snug">{{ __('landing.card_lesson1_title') }}</h3>
                        <p class="mt-2 max-w-[48ch] text-sm leading-6 text-text-muted">{{ __('landing.card_lesson1_body') }}</p>
                    </div>
                    <a href="{{ $lessonUrl }}" class="{{ $buttonPrimary }}">{{ __('landing.card_lesson1_cta') }}</a>
                </article>

                <article class="grid gap-5 py-8 sm:grid-cols-[1fr_auto] sm:items-end sm:gap-8">
                    <div>
                        <p class="text-sm font-semibold text-game">{{ __('landing.card_case1_tag') }}</p>
                        <h3 class="mt-2 text-lg font-bold leading-snug">{{ __('landing.card_case1_title') }}</h3>
                        <p class="mt-2 max-w-[48ch] text-sm leading-6 text-text-muted">{{ __('landing.card_case1_body') }}</p>
                    </div>
                    <a href="{{ auth()->check() ? route('games.detective', 'missing-campus-coffee-fund') : route('register') }}" class="{{ $buttonSecondary }}">{{ __('landing.card_case1_cta') }}</a>
                </article>
            </div>
        </section>
    </main>

    <footer class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-4 border-t border-border px-6 py-8 text-sm text-text-muted lg:px-8">
        <x-brand-logo />
        <p>{{ __('landing.footer_note') }}</p>
    </footer>

    <script>
        // 1. The header turns solid once you scroll away from the top.
        const header = document.getElementById('site-header');
        const syncHeader = () => header.toggleAttribute('data-scrolled', window.scrollY > 8);
        syncHeader();
        window.addEventListener('scroll', syncHeader, { passive: true });

        // 2. "Run" replays the result rows. Hide them, force the browser to register that, then release them.
        const demo = document.getElementById('sql-demo');
        document.getElementById('run-demo').addEventListener('click', () => {
            demo.dataset.state = 'idle';
            void demo.offsetWidth;
            delete demo.dataset.state;
        });
    </script>
</body>
</html>
