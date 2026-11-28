<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KyuelKuest — UI & i18n Check</title>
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
    <header class="w-full border-b border-border bg-surface px-6 py-4 flex flex-wrap items-center justify-between gap-4">
        <x-brand-logo />

        <nav class="flex items-center gap-6 text-sm font-medium">
            <span>{{ __('nav.journey') }}</span>
            <span>{{ __('nav.playground') }}</span>
            <span>{{ __('nav.games') }}</span>
        </nav>

        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}">
                @csrf
                <button type="submit" class="rounded-full border border-border bg-surface-elevated px-3.5 py-1.5 text-xs font-mono font-semibold hover:border-primary cursor-pointer">
                    {{ strtoupper(app()->getLocale()) }} → {{ app()->getLocale() === 'en' ? 'ID' : 'EN' }}
                </button>
            </form>

            <button
                type="button"
                onclick="const r = document.documentElement; const next = r.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'; r.setAttribute('data-theme', next); localStorage.setItem('kyuelkuest-theme', next);"
                class="rounded-md bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:bg-primary-hover cursor-pointer"
            >
                {{ __('nav.switch_theme') }}
            </button>
        </div>
    </header>

    <main class="w-full px-6 py-10 space-y-6">
        <p class="font-mono text-xs uppercase tracking-widest text-text-muted">01 / DESIGN TOKENS CHECK</p>
        <h1 class="font-display text-3xl font-extrabold">{{ __('nav.register') }}</h1>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="rounded-lg bg-primary p-4 text-on-primary font-semibold">Primary</div>
            <div class="rounded-lg bg-secondary p-4 text-on-secondary font-semibold">Secondary</div>
            <div class="rounded-lg bg-surface border border-border p-4 text-xp font-mono font-semibold">+50 XP</div>
            <div class="rounded-lg bg-surface border border-border p-4 text-game font-semibold">SQL Detective</div>
        </div>
    </main>
</body>
</html>
