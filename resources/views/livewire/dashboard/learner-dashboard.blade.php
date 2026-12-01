@php
    $ringCircumference = 138.23; // 2 * pi * 22
    $ringOffset = $ringCircumference - (($overallPercent / 100) * $ringCircumference);
    $questPercent = min(100, (int) round(($todaySolved / max(1, $dailyGoal)) * 100));
    $activeLevelCards = collect($levelCards)->filter(fn ($c) => $c['is_published'])->values();
    $upcomingLevelCards = collect($levelCards)->filter(fn ($c) => ! $c['is_published'])->values();
@endphp

<div class="space-y-8">
    {{-- Row 1: Focused Welcome & Primary CTA Card --}}
    <section class="relative overflow-hidden rounded-2xl border border-border bg-surface p-6 sm:p-8 border-l-4 border-l-primary">
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">
            <div class="space-y-4 max-w-[62ch]">
                <div class="inline-flex items-center gap-2 rounded-full border border-primary/25 bg-bg px-3 py-1">
                    <span class="h-2 w-2 rounded-full bg-primary" aria-hidden="true"></span>
                    <span class="section-label text-primary" translate="no">
                        PostgreSQL &middot; {{ __('learner.overall_progress') }}
                    </span>
                </div>

                <div class="space-y-2">
                    <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-text">
                        {{ __('learner.welcome_back', ['name' => $user->name]) }}
                    </h1>
                    <p class="text-sm sm:text-base text-text-muted leading-relaxed">{{ __('learner.subtitle') }}</p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                    <a href="{{ $nextLessonSlug ? route('lessons.show', $nextLessonSlug) : route('roadmap') }}"
                       class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-on-primary shadow-[0_4px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 transition-[transform,background-color] duration-150">
                        <span>{{ $completedPublishedLessons > 0 ? __('learner.continue_learning') : __('learner.start_first_lesson') }}</span>
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                    <a href="{{ route('playground') }}"
                       class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl border border-border bg-bg px-5 py-3 text-sm font-semibold text-text hover:border-secondary hover:text-secondary transition-colors duration-150">
                        <svg class="h-4 w-4 shrink-0 text-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/>
                        </svg>
                        <span>{{ __('learner.open_playground') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Skeleton Loading Bar (shown during Livewire updates) --}}
    <div wire:loading.delay.longer class="hidden grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5" aria-hidden="true">
        <div class="h-24 skeleton animate-pulse"></div>
        <div class="h-24 skeleton animate-pulse"></div>
        <div class="h-24 skeleton animate-pulse"></div>
        <div class="h-24 skeleton animate-pulse"></div>
    </div>

    {{-- Row 2: Standalone Telemetry Stat Cards --}}
    <section aria-label="{{ __('learner.overall_progress') }}" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
        {{-- Mastery Progress Ring Card --}}
        <div class="stat-card">
            <div class="min-w-0 space-y-1">
                <p class="section-label text-text-muted">{{ __('learner.stat_completion') }}</p>
                <p class="font-display text-2xl font-extrabold text-text tabular-nums">{{ $completedPublishedLessons }} / {{ $totalPublishedLessons }}</p>
                <p class="text-xs text-text-muted">{{ __('learner.overall_progress') }}</p>
            </div>
            <div class="relative h-14 w-14 shrink-0">
                <svg class="h-14 w-14 -rotate-90" viewBox="0 0 56 56" aria-hidden="true">
                    <circle cx="28" cy="28" r="22" fill="none" stroke-width="6" class="progress-ring-track" />
                    <circle cx="28" cy="28" r="22" fill="none" stroke-width="6" stroke-linecap="round"
                            class="progress-ring-fill"
                            stroke-dasharray="{{ $ringCircumference }}"
                            stroke-dashoffset="{{ number_format($ringOffset, 2, '.', '') }}" />
                </svg>
                <span class="absolute inset-0 flex items-center justify-center font-display text-xs font-extrabold text-text tabular-nums">
                    {{ $overallPercent }}%
                </span>
            </div>
        </div>

        {{-- Total XP Card --}}
        <div class="stat-card">
            <div class="min-w-0 space-y-1">
                <p class="section-label text-text-muted">{{ __('learner.stat_total_xp') }}</p>
                <p class="font-display text-2xl font-extrabold text-xp tabular-nums">
                    {{ number_format((int) $user->xp_total) }}
                    <span class="text-xs font-mono font-bold">{{ __('learner.xp_label') }}</span>
                </p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-xp/15 text-xp" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            </span>
        </div>

        {{-- Daily Streak Card --}}
        <div class="stat-card">
            <div class="min-w-0 space-y-1">
                <p class="section-label text-text-muted">{{ __('learner.stat_streak') }}</p>
                <p class="font-display text-2xl font-extrabold text-primary tabular-nums">{{ $user->current_streak }}d</p>
                <p class="text-xs text-text-muted tabular-nums">{{ __('learner.best_streak', ['count' => $user->longest_streak]) }}</p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/15 text-primary" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.5 3.5-2 5.5-2 8.5a4 4 0 1 0 8 0c0-3-2-5.5-6-8.5z"/></svg>
            </span>
        </div>

        {{-- Today's Quest Card --}}
        <div class="stat-card flex-col items-stretch justify-center gap-2.5">
            <div class="flex items-center justify-between gap-2">
                <p class="section-label text-text-muted">{{ __('learner.stat_quest') }}</p>
                <span class="font-mono text-xs font-bold tabular-nums {{ $todaySolved >= $dailyGoal ? 'text-success' : 'text-secondary' }}">
                    {{ min($todaySolved, $dailyGoal) }} / {{ $dailyGoal }}
                </span>
            </div>
            <div class="progress-bar-track w-full"
                 role="progressbar"
                 aria-label="{{ __('learner.todays_quest') }}"
                 aria-valuenow="{{ $questPercent }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
                <div class="progress-bar-fill {{ $todaySolved >= $dailyGoal ? 'bg-success' : 'bg-secondary' }}" style="width: {{ $questPercent }}%"></div>
            </div>
            <p class="text-xs text-text-muted leading-snug">
                {{ $todaySolved >= $dailyGoal ? __('learner.quest_completed') : __('learner.quest_goal', ['target' => $dailyGoal]) }}
            </p>
        </div>
    </section>

    {{-- 5-Level SQL Path (Active Single-Column List + Compact Upcoming Preview) --}}
    <section class="space-y-5">
        <div class="flex items-end justify-between border-b border-border pb-3">
            <div class="space-y-1">
                <p class="section-label text-secondary">01 &mdash; 05</p>
                <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text">{{ __('learner.levels_heading') }}</h2>
            </div>
            <a href="{{ route('roadmap') }}" class="text-xs font-semibold text-primary hover:underline">
                {{ __('nav.journey') }} &rarr;
            </a>
        </div>

        {{-- Active Published Levels (focused single-column cards) --}}
        <div class="space-y-3.5">
            @foreach ($activeLevelCards as $card)
                @php $isDone = $card['total'] > 0 && $card['done'] >= $card['total']; @endphp
                <div class="group rounded-2xl border border-border bg-surface p-5 sm:p-6 border-l-4 {{ $isDone ? 'border-l-success' : 'border-l-primary' }} transition-[transform,border-color] duration-150 hover:-translate-y-0.5 hover:border-primary">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div class="space-y-2 max-w-[68ch]">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-lg border border-border bg-bg px-2.5 py-0.5 font-mono text-xs font-bold text-secondary tabular-nums">
                                    LEVEL {{ $card['order'] }}
                                </span>
                                @if ($isDone)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-success px-2.5 py-0.5 text-xs font-semibold text-on-primary">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ __('learner.level_completed') }}
                                    </span>
                                @else
                                    <span class="rounded-full bg-primary/15 px-2.5 py-0.5 font-mono text-xs font-bold text-primary tabular-nums">
                                        {{ $card['done'] }}/{{ $card['total'] }} &middot; {{ $card['percent'] }}%
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-display text-lg sm:text-xl font-extrabold text-text">{{ $card['title'] }}</h3>
                            <p class="text-sm text-text-muted leading-relaxed">{{ $card['description'] }}</p>
                        </div>

                        <a href="{{ route('roadmap') }}"
                           aria-label="{{ __('learner.open_level_named', ['title' => $card['title']]) }}"
                           class="inline-flex min-h-[42px] shrink-0 items-center justify-center gap-1.5 rounded-xl border border-primary/30 bg-bg px-4 py-2 text-xs font-bold text-primary hover:bg-primary hover:text-on-primary transition-colors duration-150 self-start">
                            <span>{{ __('learner.open_level') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="mt-4 pt-3.5 border-t border-border flex items-center gap-4">
                        <div class="progress-bar-track flex-1"
                             role="progressbar"
                             aria-label="{{ $card['title'] }}"
                             aria-valuenow="{{ $card['percent'] }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            <div class="progress-bar-fill {{ $isDone ? 'bg-success' : 'bg-primary' }}" style="width: {{ $card['percent'] }}%"></div>
                        </div>
                        <span class="font-mono text-xs font-semibold text-text-muted shrink-0">{{ __('learner.level_active') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Upcoming Levels (quiet, compact preview row) --}}
        @if ($upcomingLevelCards->isNotEmpty())
            <div class="space-y-3 pt-2">
                <h3 class="section-label text-text-muted">{{ __('learner.upcoming_levels_heading') }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach ($upcomingLevelCards as $card)
                        <div class="rounded-xl border border-border/75 bg-surface/45 p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-bold text-text-muted tabular-nums">
                                    LEVEL {{ $card['order'] }}
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full border border-border bg-bg px-2 py-0.5 text-xs font-medium text-text-muted">
                                    <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    <span>{{ __('learner.coming_soon') }}</span>
                                </span>
                            </div>
                            <p class="font-display text-sm font-bold text-text leading-snug">{{ $card['title'] }}</p>
                            <p class="text-xs text-text-muted leading-relaxed line-clamp-2">{{ $card['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- Right Companion Rail Slot --}}
    <x-slot:aside>
        {{-- 28-Day Streak Calendar --}}
        <section class="rounded-2xl border border-border bg-bg p-4 space-y-3.5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text">{{ __('learner.streak_calendar') }}</h2>
                <span class="rounded-full bg-primary/10 px-2.5 py-0.5 font-mono text-xs font-bold text-primary tabular-nums whitespace-nowrap shrink-0">
                    {{ __('learner.streak_days', ['count' => $user->current_streak]) }}
                </span>
            </div>

            <div class="grid grid-cols-7 gap-1.5">
                @foreach ($calendarDays as $cell)
                    <time
                        datetime="{{ $cell['date'] }}"
                        title="{{ $cell['date'] }}"
                        aria-label="{{ $cell['date'] }}: {{ $cell['active'] ? __('learner.calendar_active') : __('learner.calendar_inactive') }}"
                        class="aspect-square min-h-[30px] rounded-lg flex items-center justify-center font-mono text-xs tabular-nums
                            {{ $cell['active'] ? 'bg-success text-on-primary font-bold shadow-xs' : 'bg-surface text-text-muted border border-border/70' }}
                            {{ $cell['is_today'] ? 'ring-2 ring-primary ring-offset-1 ring-offset-bg font-bold text-text' : '' }}"
                    >
                        {{ $cell['day'] }}
                    </time>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-border text-xs text-text-muted font-mono">
                <span>{{ __('learner.best_streak', ['count' => $user->longest_streak]) }}</span>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-xs bg-success" aria-hidden="true"></span>{{ __('learner.calendar_active') }}</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-xs ring-2 ring-primary bg-bg" aria-hidden="true"></span>{{ __('learner.calendar_today') }}</span>
                </div>
            </div>
        </section>

        {{-- Today's Quest Widget --}}
        <section class="rounded-2xl border border-border bg-bg p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text">{{ __('learner.todays_quest') }}</h2>
                <span class="font-mono text-xs font-bold tabular-nums {{ $todaySolved >= $dailyGoal ? 'text-success' : 'text-secondary' }}">
                    {{ min($todaySolved, $dailyGoal) }} / {{ $dailyGoal }}
                </span>
            </div>
            <p class="text-xs text-text-muted leading-relaxed">
                {{ $todaySolved >= $dailyGoal ? __('learner.quest_completed') : __('learner.quest_goal', ['target' => $dailyGoal]) }}
            </p>
            <div class="progress-bar-track w-full"
                 role="progressbar"
                 aria-label="{{ __('learner.todays_quest') }}"
                 aria-valuenow="{{ $questPercent }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
                <div class="progress-bar-fill {{ $todaySolved >= $dailyGoal ? 'bg-success' : 'bg-secondary' }}" style="width: {{ $questPercent }}%"></div>
            </div>
        </section>

        {{-- Badge Showcase Cabinet (3-col icon grid + accessible hover/focus tooltips) --}}
        <section class="rounded-2xl border border-border bg-bg p-4 space-y-3.5">
            @php $earnedCount = collect($badges)->where('earned', true)->count(); @endphp
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-text">{{ __('learner.badges_heading') }}</h2>
                <span class="font-mono text-xs font-bold text-xp tabular-nums">{{ $earnedCount }}/{{ count($badges) }}</span>
            </div>

            @if ($earnedCount === 0)
                <p class="text-xs text-text-muted leading-relaxed">{{ __('learner.no_badges_yet') }}</p>
            @endif

            <div class="grid grid-cols-3 gap-2.5">
                @foreach ($badges as $badge)
                    <div
                        x-data="{ showTip: false }"
                        x-on:mouseenter="showTip = true"
                        x-on:mouseleave="showTip = false"
                        x-on:click.outside="showTip = false"
                        class="relative"
                    >
                        <button
                            type="button"
                            x-on:focus="showTip = true"
                            x-on:blur="showTip = false"
                            x-on:click="showTip = !showTip"
                            :aria-expanded="showTip.toString()"
                            aria-describedby="badge-tip-{{ $badge['slug'] }}"
                            title="{{ $badge['name'] }} — {{ $badge['description'] }}"
                            class="w-full min-h-[96px] rounded-xl border p-2.5 flex flex-col items-center justify-center gap-2 text-center transition-colors duration-150 cursor-pointer {{ $badge['earned'] ? 'border-xp/50 bg-xp/10 hover:border-xp' : 'border-border/80 bg-surface/65 hover:border-text-muted' }}"
                        >
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $badge['earned'] ? 'bg-xp text-on-primary shadow-xs' : 'bg-surface-elevated text-text-muted' }}" aria-hidden="true">
                                @if ($badge['earned'])
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                @else
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                @endif
                            </span>
                            <span class="text-xs font-semibold leading-tight text-text line-clamp-2">{{ $badge['name'] }}</span>
                        </button>

                        <div
                            id="badge-tip-{{ $badge['slug'] }}"
                            x-show="showTip"
                            x-cloak
                            role="tooltip"
                            class="pointer-events-none absolute bottom-full left-1/2 -translate-x-1/2 mb-2 z-30 w-48 rounded-xl border border-border bg-bg p-2.5 shadow-lg text-left space-y-1"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-text">{{ $badge['name'] }}</span>
                                <span class="font-mono text-xs font-bold {{ $badge['earned'] ? 'text-xp' : 'text-text-muted' }}">
                                    {{ $badge['earned'] ? __('learner.badge_earned') : __('learner.badge_locked') }}
                                </span>
                            </div>
                            <p class="text-xs text-text-muted leading-snug">{{ $badge['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </x-slot:aside>
</div>
