<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta id="theme-color-meta" name="theme-color" content="#f7f7f8">
    <title>{{ $title ?? 'KyuelKuest' }} — KyuelKuest</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            function applyKyuelKuestTheme() {
                const saved = localStorage.getItem('kyuelkuest-theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDark = saved === 'dark' || ((!saved || saved === 'system') && prefersDark);
                if (isDark) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else {
                    document.documentElement.removeAttribute('data-theme');
                }
                const meta = document.getElementById('theme-color-meta');
                if (meta) {
                    meta.setAttribute('content', isDark ? '#0e0e10' : '#f7f7f8');
                }
            }
            applyKyuelKuestTheme();
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
                const saved = localStorage.getItem('kyuelkuest-theme');
                if (!saved || saved === 'system') {
                    applyKyuelKuestTheme();
                    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                    window.dispatchEvent(new CustomEvent('kyuelkuest-theme-changed', { detail: { isDark, mode: 'system' } }));
                }
            });
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen w-full bg-bg text-text antialiased app-shell">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-on-primary focus:shadow-lg">
        {{ __('nav.skip_to_content') }}
    </a>

    @php
        $user = auth()->user();
        $activeLocale = app()->getLocale();
        $nextLocale = $activeLocale === 'en' ? 'id' : 'en';
        $focusMode = (bool) ($focusMode ?? false);
        $focusBackUrl = $focusBackUrl ?? ($user ? route('roadmap') : route('home'));
        $focusBackLabel = $focusBackLabel ?? __('curriculum.back_to_journey');
        $focusContext = $focusContext ?? null;
        $focusPrevUrl = $focusPrevUrl ?? null;
        $focusNextUrl = $focusNextUrl ?? null;
        $navItems = [
            [
                'route' => 'dashboard',
                'match' => 'dashboard',
                'label' => __('nav.dashboard'),
                'icon' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
            ],
            [
                'route' => 'roadmap',
                'match' => 'roadmap',
                'label' => __('nav.journey'),
                'icon' => '<polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/>',
            ],
            [
                'route' => 'playground',
                'match' => 'playground',
                'label' => __('nav.playground'),
                'icon' => '<polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/>',
            ],
            [
                'route' => 'games.index',
                'match' => 'games.*',
                'label' => __('nav.games'),
                'icon' => '<line x1="6" y1="11" x2="10" y2="11"/><line x1="8" y1="9" x2="8" y2="13"/><line x1="15" y1="12" x2="15.01" y2="12"/><line x1="18" y1="10" x2="18.01" y2="10"/><path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>',
            ],
            [
                'route' => 'profile.edit',
                'match' => ['profile.*', 'appearance.*', 'security.*'],
                'label' => __('nav.profile'),
                'icon' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            ],
        ];
        $initials = $user ? mb_strtoupper(mb_substr(trim($user->name), 0, 1)) : '';
    @endphp

    <div class="flex min-h-screen w-full {{ $focusMode ? '' : 'pb-[calc(4.75rem+env(safe-area-inset-bottom))] md:pb-0' }}">
        {{-- Left App Rail (hidden in Focus Mode so full viewport goes to learning) --}}
        @unless ($focusMode)
        <aside aria-label="{{ __('nav.sidebar_label') }}"
               class="hidden md:flex md:w-[72px] lg:w-[220px] shrink-0 flex-col justify-between border-r border-border bg-surface px-2.5 lg:px-3 py-5 sticky top-0 h-screen transition-[width] duration-200 ease-out">
            <div class="space-y-5">
                <div class="space-y-3">
                    <a href="{{ route('dashboard') }}"
                       aria-label="KyuelKuest — {{ __('nav.dashboard') }}"
                       class="flex items-center justify-center lg:justify-start px-2 py-1.5 rounded-xl transition-colors duration-150 hover:bg-surface-elevated">
                        <span class="hidden lg:inline-flex">
                            <x-brand-logo />
                        </span>
                        <span class="inline-flex lg:hidden">
                            <x-app-logo-icon class="h-7 w-7 shrink-0" aria-hidden="true" />
                        </span>
                    </a>

                    <div class="hidden lg:flex items-center justify-between gap-1.5 rounded-lg border border-border bg-bg px-2.5 py-1.5">
                        <span class="inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-text-muted truncate" translate="no">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-secondary" aria-hidden="true"></span>
                            <span class="truncate">PG 17</span>
                        </span>
                        <span class="font-mono text-xs font-bold text-secondary shrink-0" translate="no">WASM</span>
                    </div>
                </div>

                <nav class="space-y-1" aria-label="{{ __('nav.sidebar_label') }}">
                    @foreach ($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           title="{{ $item['label'] }}"
                           aria-current="{{ $isActive ? 'page' : 'false' }}"
                           class="group relative flex min-h-[42px] items-center justify-center lg:justify-start gap-3 rounded-xl px-2.5 lg:px-3 py-2 text-sm font-medium transition-colors duration-150 {{ $isActive ? 'bg-primary text-on-primary font-semibold shadow-[0_2px_0_var(--color-primary-hover)]' : 'text-text-muted hover:bg-bg hover:text-text' }}">
                            <svg class="h-[18px] w-[18px] shrink-0 {{ $isActive ? 'text-on-primary' : 'text-text-muted group-hover:text-primary' }} transition-colors duration-150" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $item['icon'] !!}
                            </svg>
                            <span class="sr-only lg:not-sr-only truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="space-y-3 border-t border-border pt-4">
                {{-- Bilingual Segmented Toggle + Theme Toggle --}}
                <div class="flex flex-col lg:flex-row items-stretch gap-2">
                    <form method="POST" action="{{ route('locale.switch', $nextLocale) }}" class="flex-1">
                        @csrf
                        <button type="submit"
                                title="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                                aria-label="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                                class="w-full min-h-[38px] inline-flex items-center justify-center gap-1 rounded-xl border border-border bg-bg p-1 text-xs font-mono font-semibold text-text hover:border-primary transition-colors duration-150 cursor-pointer"
                                translate="no">
                            <span class="lg:hidden">{{ strtoupper($activeLocale) }}</span>
                            <span class="hidden lg:inline-flex flex-1 items-center justify-center rounded-lg py-1 {{ $activeLocale === 'en' ? 'bg-surface-elevated text-text font-bold' : 'text-text-muted' }}">EN</span>
                            <span class="hidden lg:inline-flex flex-1 items-center justify-center rounded-lg py-1 {{ $activeLocale === 'id' ? 'bg-surface-elevated text-text font-bold' : 'text-text-muted' }}">ID</span>
                        </button>
                    </form>

                    <x-theme-toggle variant="sidebar" />
                </div>

                @auth
                    <div class="hidden lg:flex items-center gap-2 rounded-xl border border-border bg-bg p-2">
                        <a href="{{ route('profile.edit') }}"
                           class="flex min-w-0 flex-1 items-center gap-2 rounded-lg p-0.5 hover:text-primary transition-colors duration-150">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/15 font-display text-xs font-extrabold text-primary">
                                {{ $initials }}
                            </span>
                            <span class="min-w-0 flex-1 truncate text-xs font-semibold text-text">{{ $user->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    title="{{ __('nav.logout') }}"
                                    aria-label="{{ __('nav.logout') }}"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg text-text-muted hover:bg-surface-elevated hover:text-danger transition-colors duration-150 cursor-pointer">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit"
                                title="{{ __('nav.logout') }}"
                                aria-label="{{ __('nav.logout') }}"
                                class="w-full min-h-[38px] flex items-center justify-center rounded-xl text-text-muted hover:bg-surface-elevated hover:text-danger transition-colors duration-150 cursor-pointer">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                        </button>
                    </form>
                @endauth
            </div>
        </aside>
        @endunless

        {{-- Center Fluid Workspace + Right Companion Rail --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top Gamification HUD / Focus Mode Studio Bar --}}
            <header class="w-full h-14 border-b border-border bg-bg/90 backdrop-blur-md px-3 sm:px-5 flex items-center justify-between gap-2 sm:gap-3 sticky top-0 z-20">
                @if ($focusMode)
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                        <a href="{{ $focusBackUrl }}"
                           aria-label="{{ $focusBackLabel }}"
                           class="inline-flex min-h-[36px] shrink-0 items-center gap-1.5 rounded-xl border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-text hover:border-primary hover:text-primary transition-colors duration-150">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                            <span class="hidden sm:inline">{{ $focusBackLabel }}</span>
                        </a>

                        <span class="h-4 w-px bg-border shrink-0" aria-hidden="true"></span>

                        <a href="{{ $user ? route('dashboard') : route('home') }}" aria-label="KyuelKuest" class="inline-flex shrink-0">
                            <x-app-logo-icon class="h-6 w-6 shrink-0" aria-hidden="true" />
                        </a>

                        @if ($focusContext)
                            <span class="text-xs sm:text-sm font-semibold text-text truncate">{{ $focusContext }}</span>
                        @endif

                        @if ($focusPrevUrl || $focusNextUrl)
                            <div class="hidden md:inline-flex items-center gap-1 ml-1 shrink-0">
                                @if ($focusPrevUrl)
                                    <a href="{{ $focusPrevUrl }}"
                                       aria-label="{{ __('nav.prev_lesson') }}"
                                       title="{{ __('nav.prev_lesson') }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-surface text-text-muted hover:border-primary hover:text-primary transition-colors duration-150">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                                    </a>
                                @endif
                                @if ($focusNextUrl)
                                    <a href="{{ $focusNextUrl }}"
                                       aria-label="{{ __('nav.next_lesson') }}"
                                       title="{{ __('nav.next_lesson') }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-surface text-text-muted hover:border-primary hover:text-primary transition-colors duration-150">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                        <form method="POST" action="{{ route('locale.switch', $nextLocale) }}">
                            @csrf
                            <button type="submit"
                                    title="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                                    aria-label="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                                    class="min-h-[36px] inline-flex items-center gap-1 rounded-xl border border-border bg-surface p-1 text-xs font-mono font-semibold text-text hover:border-primary transition-colors duration-150 cursor-pointer"
                                    translate="no">
                                <span class="rounded-lg px-1.5 py-0.5 {{ $activeLocale === 'en' ? 'bg-bg text-text font-bold shadow-xs' : 'text-text-muted' }}">EN</span>
                                <span class="rounded-lg px-1.5 py-0.5 {{ $activeLocale === 'id' ? 'bg-bg text-text font-bold shadow-xs' : 'text-text-muted' }}">ID</span>
                            </button>
                        </form>

                        <x-theme-toggle variant="header" />

                        @if ($user)
                            <span title="{{ __('nav.streak_tooltip') }}"
                                  class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-primary/25 bg-primary/10 px-2.5 py-1 text-xs font-mono font-bold text-primary tabular-nums">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c.5 3.5-2 5.5-2 8.5a4 4 0 1 0 8 0c0-3-2-5.5-6-8.5z"/></svg>
                                <span>{{ $user->current_streak }}d</span>
                            </span>
                            <span title="{{ __('nav.xp_tooltip') }}"
                                  class="inline-flex items-center gap-1.5 rounded-full border border-xp/25 bg-xp/10 px-2.5 py-1 text-xs font-mono font-bold text-xp tabular-nums">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                <span>{{ number_format((int) $user->xp_total) }} {{ __('learner.xp_label') }}</span>
                            </span>
                        @else
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('login') }}"
                                   class="inline-flex min-h-[36px] items-center rounded-xl px-2.5 text-xs font-semibold text-text hover:text-primary transition-colors duration-150">
                                    {{ __('nav.login') }}
                                </a>
                                <a href="{{ route('register') }}"
                                   class="hidden sm:inline-flex min-h-[36px] items-center rounded-xl bg-primary px-3 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover transition-colors duration-150">
                                    {{ __('nav.register') }}
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                <div class="flex items-center gap-2.5 min-w-0">
                    <a href="{{ route('dashboard') }}" aria-label="KyuelKuest" class="inline-flex sm:hidden shrink-0">
                        <x-app-logo-icon class="h-7 w-7 shrink-0" aria-hidden="true" />
                    </a>
                    <a href="{{ route('dashboard') }}" aria-label="KyuelKuest" class="hidden sm:inline-flex md:hidden shrink-0">
                        <x-brand-logo />
                    </a>
                    <span class="hidden md:inline font-mono text-xs font-semibold uppercase tracking-widest text-text-muted truncate">
                        {{ $title ?? __('learner.title') }}
                    </span>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    {{-- Mobile quick locale & theme controls --}}
                    <div class="flex md:hidden items-center gap-1.5">
                        <form method="POST" action="{{ route('locale.switch', $nextLocale) }}">
                            @csrf
                            <button type="submit"
                                    aria-label="{{ __('nav.switch_language', ['lang' => strtoupper($nextLocale)]) }}"
                                    class="min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded-xl border border-border bg-surface px-2 text-xs font-mono font-semibold text-text hover:border-primary transition-colors duration-150 cursor-pointer"
                                    translate="no">
                                {{ strtoupper($activeLocale) }}
                            </button>
                        </form>
                        <x-theme-toggle variant="header" />
                    </div>

                    @if ($user)
                        <span title="{{ __('nav.streak_tooltip') }}"
                              class="inline-flex items-center gap-1.5 rounded-full border border-primary/25 bg-primary/10 px-2.5 sm:px-3 py-1 text-xs font-mono font-bold text-primary tabular-nums">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c.5 3.5-2 5.5-2 8.5a4 4 0 1 0 8 0c0-3-2-5.5-6-8.5z"/></svg>
                            <span>{{ $user->current_streak }}d</span>
                        </span>
                        <span title="{{ __('nav.xp_tooltip') }}"
                              class="inline-flex items-center gap-1.5 rounded-full border border-xp/25 bg-xp/10 px-2.5 sm:px-3 py-1 text-xs font-mono font-bold text-xp tabular-nums">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            <span>{{ number_format((int) $user->xp_total) }} {{ __('learner.xp_label') }}</span>
                        </span>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}"
                               class="inline-flex min-h-[36px] items-center rounded-xl px-2.5 text-xs font-semibold text-text hover:text-primary transition-colors duration-150">
                                {{ __('nav.login') }}
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex min-h-[36px] items-center rounded-xl bg-primary px-3 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover transition-colors duration-150">
                                {{ __('nav.register') }}
                            </a>
                        </div>
                    @endif
                </div>
                @endif
            </header>

            <div class="flex-1 w-full flex flex-col lg:flex-row">
                <main id="main-content" tabindex="-1" class="page-enter flex-1 min-w-0 {{ $focusMode ? '' : 'px-4 sm:px-6 lg:px-8 py-6' }} focus:outline-none">
                    {{ $slot }}
                </main>

                @isset($aside)
                    <aside class="w-full lg:w-[300px] xl:w-[320px] shrink-0 border-t lg:border-t-0 lg:border-l border-border bg-surface/50 px-4 sm:px-5 py-6 space-y-6">
                        {{ $aside }}
                    </aside>
                @endisset
            </div>
        </div>
    </div>

    {{-- Mobile Bottom Navigation Bar (hidden in Focus Mode) --}}
    @unless ($focusMode)
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 border-t border-border bg-surface/95 backdrop-blur-md px-1 pt-1.5 pb-[max(0.5rem,env(safe-area-inset-bottom))] grid grid-cols-5 gap-0.5"
         aria-label="{{ __('nav.mobile_nav_label') }}">
        @foreach ($navItems as $item)
            @php $isActive = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               aria-current="{{ $isActive ? 'page' : 'false' }}"
               class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-xl px-1 py-1 text-xs leading-tight font-semibold transition-colors duration-150 {{ $isActive ? 'text-primary bg-primary/10' : 'text-text-muted hover:text-text' }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    {!! $item['icon'] !!}
                </svg>
                <span class="truncate max-w-full">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
    @endunless

    @livewireScripts
</body>
</html>
