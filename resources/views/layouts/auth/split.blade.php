@props([
    'title' => null,
    'stage' => 'login',
])

@php
    $activeLocale = app()->getLocale();
    $nextLocale = $activeLocale === 'en' ? 'id' : 'en';

    $stageSnippets = [
        'login' => [
            'file' => 'session.sql',
            'lines' => [
                '<span class="font-bold text-primary">SELECT</span> l.slug, q.status, l.xp_reward',
                '<span class="font-bold text-primary">FROM</span> query_runs q',
                '<span class="font-bold text-primary">JOIN</span> lessons l <span class="font-bold text-primary">ON</span> l.id = q.lesson_id',
                '<span class="font-bold text-primary">ORDER BY</span> q.id <span class="font-bold text-primary">DESC LIMIT</span> 5;',
            ],
        ],
        'register' => [
            'file' => 'onboarding.sql',
            'lines' => [
                '<span class="font-bold text-primary">CREATE SCHEMA</span> learner_sandbox;',
                '<span class="font-bold text-primary">SET</span> search_path <span class="font-bold text-primary">TO</span> learner_sandbox, public;',
                '<span class="italic text-text-muted">-- Isolated PostgreSQL 17 in your browser</span>',
            ],
        ],
        'forgot' => [
            'file' => 'recovery.sql',
            'lines' => [
                '<span class="font-bold text-primary">SELECT</span> id, email',
                '<span class="font-bold text-primary">FROM</span> learners',
                '<span class="font-bold text-primary">WHERE</span> reset_token_expires_at &gt; <span class="text-game">NOW</span>();',
            ],
        ],
        'reset' => [
            'file' => 'role_reset.sql',
            'lines' => [
                '<span class="font-bold text-primary">BEGIN</span>;',
                '<span class="font-bold text-primary">UPDATE</span> learners <span class="font-bold text-primary">SET</span> password_hash = $1 <span class="font-bold text-primary">WHERE</span> id = $2;',
                '<span class="font-bold text-primary">COMMIT</span>;',
            ],
        ],
        'security' => [
            'file' => 'security_check.sql',
            'lines' => [
                '<span class="font-bold text-primary">SELECT</span> two_factor_enabled, <span class="text-game">COUNT</span>(passkeys.id) <span class="font-bold text-primary">AS</span> passkeys',
                '<span class="font-bold text-primary">FROM</span> learners <span class="font-bold text-primary">LEFT JOIN</span> passkeys <span class="font-bold text-primary">USING</span> (learner_id)',
                '<span class="font-bold text-primary">GROUP BY</span> two_factor_enabled;',
            ],
        ],
    ];

    $snippet = $stageSnippets[$stage] ?? $stageSnippets['login'];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $activeLocale) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ filled($title ?? null) ? $title . ' — KyuelKuest' : 'KyuelKuest' }}</title>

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
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="auth-shell min-h-svh bg-bg text-text antialiased">
    <div class="grid min-h-svh w-full lg:grid-cols-12">
        {{-- Left Column: Centered Auth Workspace --}}
        <div class="auth-panel flex flex-col bg-bg px-6 py-6 sm:px-10 sm:py-8 lg:col-span-5 xl:px-14">
            {{-- One shared width keeps the logo, form and footer on the same edges. --}}
            <div class="mx-auto flex w-full max-w-[480px] flex-1 flex-col xl:max-w-[520px] 2xl:max-w-[600px]">
                <header class="flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" aria-label="KyuelKuest — {{ __('auth.back_home') }}">
                        <x-brand-logo />
                    </a>

                    <div class="-mr-3 flex items-center gap-1">
                        <form method="POST" action="{{ route('locale.switch', $nextLocale) }}">
                            @csrf
                            <button
                                type="submit"
                                aria-label="{{ __('auth.switch_locale_label') }}"
                                class="h-11 cursor-pointer rounded-md px-3 text-sm font-medium text-text-muted transition-colors duration-100 hover:bg-surface-elevated hover:text-text"
                            >
                                {{ $activeLocale === 'id' ? 'Indonesia' : 'English' }}
                            </button>
                        </form>

                        <button
                            type="button"
                            aria-label="{{ __('nav.switch_theme') }}"
                            onclick="const r=document.documentElement;const n=r.getAttribute('data-theme')==='dark'?'light':'dark';r.setAttribute('data-theme',n);localStorage.setItem('kyuelkuest-theme',n);"
                            class="grid h-11 w-11 cursor-pointer place-items-center rounded-md text-text-muted transition-colors duration-100 hover:bg-surface-elevated hover:text-text"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <circle cx="12" cy="12" r="4"/>
                                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                            </svg>
                        </button>
                    </div>
                </header>

                <main class="my-auto w-full py-10">
                    {{ $slot }}
                </main>

                <footer class="border-t border-border pt-3">
                    <a
                        href="{{ route('lessons.show', 'what-is-a-database') }}"
                        class="flex min-h-11 items-center justify-between gap-4 text-sm font-medium text-text-muted transition-colors duration-100 hover:text-primary"
                    >
                        <span>{{ __('auth.try_lesson_guest') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </footer>
            </div>
        </div>

        {{-- Right Column: Editorial Graphic Stage + Dither/Noise Surface + SQL Readout --}}
        <aside
            data-auth-stage
            class="relative hidden overflow-hidden border-l border-border bg-surface lg:col-span-7 lg:flex lg:flex-col lg:justify-center lg:p-6 xl:p-8"
        >
            <canvas
                data-auth-dither
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full"
            ></canvas>
            <canvas
                data-auth-noise
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full"
            ></canvas>

            <div class="relative z-10 mx-auto flex w-full max-w-[min(100%,calc((100svh-14rem)*1.333))] flex-col gap-4">
                <x-auth-artwork :context="$stage" />

                <figure class="overflow-hidden rounded-lg border border-border bg-bg">
                    <figcaption class="flex items-center justify-between gap-4 border-b border-border bg-surface-elevated px-4 py-2.5">
                        <span class="font-mono text-xs font-semibold text-text">{{ $snippet['file'] }}</span>
                        <span class="font-mono text-xs text-text-muted" data-decrypt="{{ __('auth.stage_engine') }}">
                            {{ __('auth.stage_engine') }}
                        </span>
                    </figcaption>

                    <div class="overflow-x-auto px-5 py-4 font-mono text-xs leading-6 sm:text-sm">
                        @foreach ($snippet['lines'] as $idx => $line)
                            <div class="whitespace-nowrap">
                                <span class="mr-4 select-none text-text-muted">{{ $idx + 1 }}</span>{!! $line !!}
                            </div>
                        @endforeach
                    </div>
                </figure>
            </div>
        </aside>
    </div>

    @livewireScripts
</body>
</html>
