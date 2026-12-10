@php
    $ringCircumference = 138.23; // 2 * pi * 22
    $ringOffset = $ringCircumference - (($overallPercent / 100) * $ringCircumference);
    $questPercent = min(100, (int) round(($todaySolved / max(1, $dailyGoal)) * 100));
    $earnedCount = collect($badges)->where('earned', true)->count();
    $defaultBadgeSlug = $badges[0]['slug'] ?? '';
    $weekdayHeaders = collect($calendarDays)->take(7)->pluck('weekday')->map(fn ($d) => __('learner.weekday_short.' . $d))->all();
    $calendarPayload = collect($calendarDays)->map(fn ($cell) => [
        'date' => $cell['date'],
        'active' => $cell['active'],
        'is_today' => $cell['is_today'],
        'count' => $cell['count'],
        'exercises' => $cell['exercises'],
        'quizzes' => $cell['quizzes'],
        'games' => $cell['games'],
    ])->values()->all();
@endphp

<div class="space-y-8">
    {{-- Row 1: Balanced 2-Column Welcome & Next-Up Card --}}
    <section class="relative overflow-hidden rounded-2xl border border-border bg-surface app-hero-glow p-6 sm:p-8 border-l-4 border-l-primary">
        <div class="flex flex-col xl:flex-row xl:items-stretch xl:justify-between gap-6">
            <div class="flex-1 space-y-4 max-w-[60ch]">
                <div class="inline-flex items-center gap-2 rounded-full border border-primary/25 bg-bg px-3 py-1">
                    <span class="h-2 w-2 rounded-full bg-primary" aria-hidden="true"></span>
                    <span class="section-label text-primary">
                        <span translate="no">PostgreSQL</span> &middot; {{ __('learner.overall_progress') }}
                    </span>
                </div>

                <div class="space-y-2">
                    <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-text">
                        {{ __('learner.welcome_back', ['name' => $user->name]) }}
                    </h1>
                    <p class="text-sm sm:text-base text-text-muted leading-relaxed">{{ __('learner.subtitle') }}</p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                    <a href="{{ $nextLesson ? route('lessons.show', $nextLesson['slug']) : route('roadmap') }}"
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

            {{-- Right Hero Spotlight: Next Up Lesson --}}
            <div class="xl:w-[340px] shrink-0 rounded-2xl border border-border bg-bg p-4 sm:p-5 flex flex-col justify-between gap-3.5 shadow-xs">
                @if ($nextLesson)
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="section-label text-secondary">{{ __('learner.next_up_label') }}</span>
                            <span class="rounded-full bg-xp/15 px-2.5 py-0.5 font-mono text-xs font-bold text-xp tabular-nums">
                                +{{ $nextLesson['xp_reward'] }} {{ __('learner.xp_label') }}
                            </span>
                        </div>
                        <p class="font-mono text-xs text-text-muted truncate">
                            LEVEL {{ $nextLesson['level_order'] }} &middot; {{ $nextLesson['module_title'] }}
                        </p>
                        <h2 class="font-display text-base sm:text-lg font-extrabold text-text leading-snug">
                            {{ $nextLesson['title'] }}
                        </h2>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-border">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-text-muted tabular-nums">
                            <svg class="h-3.5 w-3.5 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                            {{ __('learner.exercises_count', ['count' => $nextLesson['exercises_count']]) }}
                        </span>
                        <a href="{{ route('lessons.show', $nextLesson['slug']) }}"
                           class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                            <span>{{ __('learner.jump_to_lesson') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @else
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-success/15 px-2.5 py-0.5 text-xs font-bold text-success">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            {{ __('learner.level_completed') }}
                        </span>
                        <h2 class="font-display text-base font-extrabold text-text">{{ __('learner.all_lessons_done') }}</h2>
                        <p class="text-xs text-text-muted leading-relaxed">{{ __('learner.all_lessons_done_desc') }}</p>
                    </div>
                    <a href="{{ route('games.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-game hover:underline pt-2 border-t border-border">
                        <span>{{ __('learner.detective_all') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Row 2: 4 Distinct Telemetry Stat Cards --}}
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
                <p class="text-xs text-text-muted tabular-nums">{{ __('learner.badges_heading') }}: {{ $earnedCount }}/{{ count($badges) }}</p>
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

        {{-- SQL Detective Card --}}
        <a href="{{ route('games.index') }}" class="stat-card group hover:-translate-y-0.5 hover:border-game/50">
            <div class="min-w-0 space-y-1">
                <p class="section-label text-text-muted">{{ __('learner.stat_detective') }}</p>
                <p class="font-display text-2xl font-extrabold text-game tabular-nums">{{ $solvedGamesCount }} / {{ $totalGamesCount }}</p>
                <p class="text-xs text-text-muted group-hover:text-game transition-colors">{{ __('learner.cases_solved', ['done' => $solvedGamesCount, 'total' => $totalGamesCount]) }}</p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-game/15 text-game" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
        </a>
    </section>

    {{-- Row 3: Interactive Learning Hub (Quick SQL Warm-up + SQL Detective Cases) --}}
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-4">
        {{-- Quick SQL Warm-up Flashcard --}}
        <div class="xl:col-span-7 rounded-2xl border border-border bg-surface p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">
                <div class="space-y-0.5">
                    <p class="section-label text-secondary">{{ __('learner.warmup_overline') }}</p>
                    <h2 class="font-display text-lg font-extrabold text-text">{{ __('learner.warmup_heading') }}</h2>
                </div>
                @if ($warmup)
                    <button type="button"
                            wire:click="nextWarmup"
                            class="inline-flex min-h-[34px] items-center gap-1.5 rounded-lg border border-border bg-bg px-3 py-1.5 text-xs font-semibold text-text hover:border-secondary hover:text-secondary active:scale-97 transition-[transform,border-color,color] duration-150 cursor-pointer">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                        <span>{{ __('learner.warmup_another') }}</span>
                    </button>
                @endif
            </div>

            @if ($warmup)
                <div class="space-y-3" wire:key="warmup-q-{{ $warmup['id'] }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-md border border-border bg-bg px-2 py-0.5 text-xs font-medium text-text-muted truncate max-w-full">
                            {{ $warmup['lesson_title'] }}
                        </span>
                    </div>

                    <p class="text-sm sm:text-base font-semibold text-text leading-relaxed">{{ $warmup['question'] }}</p>

                    <div class="space-y-2" role="radiogroup" aria-label="{{ __('learner.warmup_heading') }}">
                        @foreach ($warmup['options'] as $idx => $optionText)
                            @php
                                $isSelected = $warmupSelectedOption === $idx;
                                $isCorrectOpt = $idx === $warmup['correct_index'];
                                $letter = chr(65 + $idx);

                                if ($warmupChecked && $isCorrectOpt) {
                                    $optClass = 'border-success bg-success/10 text-text';
                                    $pillClass = 'bg-success text-on-primary';
                                } elseif ($warmupChecked && $isSelected && ! $isCorrectOpt) {
                                    $optClass = 'border-danger bg-danger/10 text-text';
                                    $pillClass = 'bg-danger text-on-primary';
                                } elseif ($isSelected) {
                                    $optClass = 'border-primary bg-primary/10 text-text';
                                    $pillClass = 'bg-primary text-on-primary';
                                } else {
                                    $optClass = 'border-border bg-bg text-text hover:border-secondary/60 hover:bg-surface-elevated/50';
                                    $pillClass = 'bg-surface-elevated text-text-muted';
                                }
                            @endphp
                            <button type="button"
                                    role="radio"
                                    aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                                    wire:click="selectWarmupOption({{ $idx }})"
                                    @disabled($warmupChecked)
                                    class="w-full text-left rounded-xl border px-3.5 py-2.5 flex items-center justify-between gap-3 text-xs sm:text-sm transition-[transform,border-color,background-color] duration-150 {{ $warmupChecked ? 'cursor-default' : 'cursor-pointer active:scale-[0.99]' }} {{ $optClass }}">
                                <span class="flex items-center gap-3 min-w-0">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md font-mono text-xs font-bold {{ $pillClass }}">
                                        {{ $letter }}
                                    </span>
                                    <span class="leading-snug">{{ $optionText }}</span>
                                </span>
                                @if ($warmupChecked && $isCorrectOpt)
                                    <svg class="h-4 w-4 shrink-0 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                @elseif ($warmupChecked && $isSelected && ! $isCorrectOpt)
                                    <svg class="h-4 w-4 shrink-0 text-danger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="pt-1">
                    @if (! $warmupChecked)
                        <button type="button"
                                wire:click="checkWarmup"
                                @disabled($warmupSelectedOption === null)
                                class="inline-flex min-h-[40px] items-center justify-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition-[transform,background-color,opacity] duration-150 {{ $warmupSelectedOption === null ? 'bg-surface-elevated text-text-muted opacity-60 cursor-not-allowed' : 'bg-primary text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 cursor-pointer' }}">
                            <span>{{ __('learner.warmup_check') }}</span>
                        </button>
                    @else
                        @php $warmupWasRight = $warmupSelectedOption === $warmup['correct_index']; @endphp
                        <div class="rounded-xl border border-border bg-bg p-3.5 border-l-4 {{ $warmupWasRight ? 'border-l-success' : 'border-l-danger' }} space-y-2" aria-live="polite">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $warmupWasRight ? 'text-success' : 'text-danger' }}">
                                    @if ($warmupWasRight)
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        <span>{{ __('learner.warmup_correct') }}</span>
                                    @else
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <span>{{ __('learner.warmup_incorrect') }}</span>
                                    @endif
                                </span>
                                <a href="{{ route('lessons.show', $warmup['lesson_slug']) }}" class="text-xs font-semibold text-primary hover:underline shrink-0">
                                    {{ __('learner.warmup_review_lesson') }} &rarr;
                                </a>
                            </div>
                            <p class="text-xs text-text-muted leading-relaxed">{{ $warmup['explanation'] }}</p>
                        </div>
                    @endif
                </div>
            @else
                <p class="text-xs text-text-muted py-4">{{ __('learner.warmup_empty') }}</p>
            @endif
        </div>

        {{-- SQL Detective Spotlight Card --}}
        <div class="xl:col-span-5 rounded-2xl border border-border bg-surface app-detective-glow p-5 sm:p-6 border-l-4 border-l-game flex flex-col justify-between gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-3">
                <div class="space-y-0.5">
                    <p class="section-label text-game">{{ __('learner.detective_overline') }}</p>
                    <h2 class="font-display text-lg font-extrabold text-text">{{ __('learner.detective_heading') }}</h2>
                </div>
                <a href="{{ route('games.index') }}" class="text-xs font-semibold text-game hover:underline">
                    {{ __('learner.detective_all') }} &rarr;
                </a>
            </div>

            <div class="space-y-3 flex-1">
                @forelse ($detectiveCases as $case)
                    <div class="rounded-xl border border-border bg-bg p-4 space-y-2.5 transition-[border-color,transform] duration-150 hover:-translate-y-0.5 hover:border-game">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-display text-sm sm:text-base font-extrabold text-text leading-snug">
                                {{ $case['title'] }}
                            </h3>
                            @if ($case['status'] === 'completed')
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-success px-2 py-0.5 text-xs font-semibold text-on-primary">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    {{ __('learner.detective_solved') }}
                                </span>
                            @elseif ($case['status'] === 'in_progress')
                                <span class="shrink-0 rounded-full bg-game/15 px-2 py-0.5 text-xs font-semibold text-game">
                                    {{ __('learner.detective_in_progress') }}
                                </span>
                            @endif
                        </div>

                        <p class="text-xs text-text-muted leading-relaxed line-clamp-2">{{ $case['story_intro'] }}</p>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <div class="flex items-center gap-2 font-mono text-xs tabular-nums">
                                <span class="rounded-md bg-surface px-2 py-0.5 text-text-muted">
                                    {{ __('learner.detective_steps', ['count' => $case['steps_count']]) }}
                                </span>
                                <span class="rounded-md bg-xp/15 px-2 py-0.5 font-bold text-xp">
                                    +{{ $case['xp_reward'] }} {{ __('learner.xp_label') }}
                                </span>
                            </div>

                            <a href="{{ route('games.detective', $case['slug']) }}"
                               class="inline-flex items-center gap-1 text-xs font-bold text-game hover:underline">
                                <span>{{ $case['status'] === 'completed' ? __('learner.detective_replay') : __('learner.detective_play') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-text-muted">{{ __('learner.coming_soon') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Row 4: Dynamic SQL Path with Filter Tabs & Expandable Lesson Drawers --}}
    @php $totalLevelCount = count($activeLevelCards) + count($upcomingLevelCards); @endphp
    <section class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-border pb-3">
            <div class="space-y-1">
                <p class="section-label text-secondary">01 &mdash; {{ str_pad((string) max(1, $totalLevelCount), 2, '0', STR_PAD_LEFT) }}</p>
                <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text">{{ __('learner.levels_heading') }}</h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex rounded-xl border border-border bg-surface p-1 text-xs" role="group" aria-label="{{ __('learner.levels_heading') }}">
                    @foreach (['all' => __('learner.filter_all'), 'in_progress' => __('learner.filter_in_progress'), 'completed' => __('learner.filter_completed')] as $key => $label)
                        <button type="button"
                                wire:click="setLevelFilter('{{ $key }}')"
                                aria-pressed="{{ $levelFilter === $key ? 'true' : 'false' }}"
                                class="rounded-lg px-2.5 py-1 font-semibold transition-colors duration-150 cursor-pointer {{ $levelFilter === $key ? 'bg-primary text-on-primary shadow-xs' : 'text-text-muted hover:text-text' }}">
                            {{ $label }} <span class="font-mono tabular-nums opacity-80">({{ $filterCounts[$key] }})</span>
                        </button>
                    @endforeach
                </div>

                <a href="{{ route('roadmap') }}" class="text-xs font-semibold text-primary hover:underline whitespace-nowrap">
                    {{ __('nav.journey') }} &rarr;
                </a>
            </div>
        </div>

        {{-- Active Published Levels --}}
        <div class="space-y-3.5">
            @forelse ($activeLevelCards as $card)
                @php
                    $isDone = $card['total'] > 0 && $card['done'] >= $card['total'];
                    $statusLabel = $isDone
                        ? __('learner.level_completed')
                        : ($card['done'] > 0 ? __('learner.level_in_progress') : __('learner.level_not_started'));
                @endphp
                <div wire:key="level-card-{{ $card['slug'] }}"
                     class="group rounded-2xl border border-border bg-surface p-5 sm:p-6 border-l-4 {{ $isDone ? 'border-l-success' : 'border-l-primary' }} transition-[border-color] duration-150 hover:border-primary">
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

                        <a href="{{ route('roadmap') }}#level-{{ $card['slug'] }}"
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
                        <span class="font-mono text-xs font-semibold text-text-muted shrink-0">{{ $statusLabel }}</span>
                    </div>

                    {{-- Native Accessible Lesson Drawer (no headings inside summary) --}}
                    @if (! empty($card['lessons']))
                        <details class="level-drawer mt-3 pt-2 border-t border-border/70" @if($card['is_active_focus']) open @endif>
                            <summary class="inline-flex items-center gap-1.5 py-1 text-xs font-semibold text-secondary hover:text-primary cursor-pointer select-none">
                                <svg class="drawer-chevron h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                                <span>{{ __('learner.toggle_lessons', ['count' => count($card['lessons'])]) }}</span>
                            </summary>

                            <ul class="mt-2.5 divide-y divide-border rounded-xl border border-border bg-bg overflow-hidden">
                                @foreach ($card['lessons'] as $lIdx => $lesson)
                                    <li>
                                        <a href="{{ route('lessons.show', $lesson['slug']) }}"
                                           class="flex min-h-[46px] items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-surface-elevated/60 transition-colors duration-150">
                                            <span class="flex items-center gap-3 min-w-0">
                                                @if ($lesson['state'] === 'completed')
                                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-success text-on-primary" aria-hidden="true">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                                    </span>
                                                @elseif ($lesson['state'] === 'active')
                                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-primary text-on-primary" aria-hidden="true">
                                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                                    </span>
                                                @else
                                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-surface-elevated font-mono text-xs font-bold text-text-muted tabular-nums">
                                                        {{ str_pad((string) ($lIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                                    </span>
                                                @endif
                                                <span class="text-xs sm:text-sm font-semibold text-text truncate">{{ $lesson['title'] }}</span>
                                            </span>

                                            <span class="flex items-center gap-2 shrink-0">
                                                @if ($lesson['state'] === 'active')
                                                    <span class="rounded-full bg-primary/15 px-2 py-0.5 text-xs font-bold text-primary">{{ __('learner.lesson_up_next') }}</span>
                                                @endif
                                                <span class="rounded-md bg-xp/15 px-2 py-0.5 font-mono text-xs font-bold text-xp tabular-nums">+{{ $lesson['xp_reward'] }} {{ __('learner.xp_label') }}</span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl border border-border bg-surface p-6 text-center text-sm text-text-muted">
                    {{ __('learner.filter_empty') }}
                </div>
            @endforelse
        </div>

        {{-- Upcoming Levels --}}
        @if ($upcomingLevelCards !== [])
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
        {{-- Interactive 28-Day Streak Calendar --}}
        <section
            x-data="{
                selected: {{ max(0, count($calendarPayload) - 1) }},
                days: {{ \Illuminate\Support\Js::from($calendarPayload) }},
                get current() { return this.days[this.selected] || null; }
            }"
            class="rounded-2xl border border-border bg-bg p-4 space-y-3"
        >
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text">{{ __('learner.streak_calendar') }}</h2>
                <span class="rounded-full bg-primary/10 px-2.5 py-0.5 font-mono text-xs font-bold text-primary tabular-nums whitespace-nowrap shrink-0">
                    {{ __('learner.streak_days', ['count' => $user->current_streak]) }}
                </span>
            </div>

            {{-- Localized Weekday Headers --}}
            <div class="grid grid-cols-7 gap-1.5 text-center font-mono text-xs font-semibold text-text-muted" aria-hidden="true">
                @foreach ($weekdayHeaders as $wd)
                    <span>{{ $wd }}</span>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-1.5">
                @foreach ($calendarDays as $idx => $cell)
                    @php
                        if ($cell['active'] && $cell['is_today']) {
                            $dayClass = 'bg-success text-on-primary font-bold ring-2 ring-primary ring-offset-2 ring-offset-bg shadow-xs';
                        } elseif ($cell['active']) {
                            $dayClass = 'bg-success text-on-primary font-bold shadow-xs';
                        } elseif ($cell['is_today']) {
                            $dayClass = 'bg-surface text-text font-bold ring-2 ring-primary ring-offset-1 ring-offset-bg';
                        } else {
                            $dayClass = 'bg-surface text-text-muted border border-border/70 hover:border-text-muted';
                        }
                    @endphp
                    <button
                        type="button"
                        x-on:click="selected = {{ $idx }}"
                        :aria-pressed="(selected === {{ $idx }}).toString()"
                        aria-label="{{ $cell['date'] }}: {{ $cell['active'] ? __('learner.calendar_active') : __('learner.calendar_inactive') }}"
                        class="aspect-square min-h-[30px] rounded-lg flex items-center justify-center font-mono text-xs tabular-nums transition-[transform,box-shadow,border-color] duration-150 cursor-pointer {{ $dayClass }}"
                        :class="selected === {{ $idx }} ? 'scale-105 outline-2 outline-offset-1 outline-secondary' : ''"
                    >
                        <time datetime="{{ $cell['date'] }}">{{ $cell['day'] }}</time>
                    </button>
                @endforeach
            </div>

            {{-- Selected Day Detail Strip --}}
            <div class="rounded-xl border border-border bg-surface px-3 py-2 text-xs space-y-1" aria-live="polite">
                <template x-if="current">
                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-text tabular-nums" x-text="current.date"></span>
                            <span class="rounded-full px-2 py-0.5 font-mono text-xs font-bold"
                                  :class="current.active ? 'bg-success/15 text-success' : 'bg-surface-elevated text-text-muted'"
                                  x-text="current.active ? '{{ __('learner.calendar_active') }}' : '{{ __('learner.calendar_inactive') }}'">
                            </span>
                        </div>
                        <p class="text-text-muted tabular-nums"
                           x-text="'{{ __('learner.calendar_detail_breakdown', ['exercises' => '__EX__', 'quizzes' => '__QZ__', 'games' => '__GM__']) }}'.replace('__EX__', current.exercises).replace('__QZ__', current.quizzes).replace('__GM__', current.games)">
                        </p>
                    </div>
                </template>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1.5 border-t border-border text-xs text-text-muted font-mono">
                <span>{{ __('learner.best_streak', ['count' => $user->longest_streak]) }}</span>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-xs bg-success" aria-hidden="true"></span>{{ __('learner.calendar_active') }}</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-xs ring-2 ring-primary bg-bg" aria-hidden="true"></span>{{ __('learner.calendar_today') }}</span>
                </div>
            </div>
        </section>

        {{-- Interactive Today's Quest Widget (Single Authoritative Instance) --}}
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

            <div class="flex items-center justify-between gap-2 pt-2 border-t border-border">
                <span class="text-xs font-medium text-text-muted">{{ __('learner.daily_goal_label') }}</span>
                <div class="inline-flex rounded-lg border border-border bg-surface p-0.5 text-xs" role="group" aria-label="{{ __('learner.daily_goal_label') }}">
                    @foreach ([1, 2, 3, 5] as $goalOption)
                        <button type="button"
                                wire:click="setDailyGoal({{ $goalOption }})"
                                aria-pressed="{{ $dailyGoal === $goalOption ? 'true' : 'false' }}"
                                class="min-w-[28px] rounded-md px-2 py-0.5 font-mono font-bold tabular-nums transition-colors duration-150 cursor-pointer {{ $dailyGoal === $goalOption ? 'bg-secondary text-on-secondary' : 'text-text-muted hover:text-text' }}">
                            {{ $goalOption }}
                        </button>
                    @endforeach
                </div>
            </div>

            @if ($todaySolved < $dailyGoal && $nextLesson)
                <a href="{{ route('lessons.show', $nextLesson['slug']) }}"
                   class="inline-flex w-full min-h-[36px] items-center justify-center gap-1.5 rounded-xl border border-secondary/35 bg-secondary/10 px-3 py-1.5 text-xs font-bold text-secondary hover:bg-secondary hover:text-on-secondary transition-colors duration-150">
                    <span>{{ __('learner.jump_to_lesson') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @endif
        </section>

        {{-- Interactive Badge Showcase Cabinet (Filterable + Inline Inspector, Zero Clipping) --}}
        <section
            x-data="{
                filter: 'all',
                expanded: false,
                selectedSlug: {{ \Illuminate\Support\Js::from($defaultBadgeSlug) }},
                badges: {{ \Illuminate\Support\Js::from($badges) }},
                get filtered() {
                    if (this.filter === 'earned') return this.badges.filter(b => b.earned);
                    if (this.filter === 'locked') return this.badges.filter(b => !b.earned);
                    return this.badges;
                },
                get visible() {
                    return (this.filter === 'all' && !this.expanded) ? this.filtered.slice(0, 6) : this.filtered;
                },
                get selectedBadge() {
                    return this.badges.find(b => b.slug === this.selectedSlug) || this.filtered[0] || this.badges[0] || null;
                }
            }"
            class="rounded-2xl border border-border bg-bg p-4 space-y-3.5"
        >
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text">{{ __('learner.badges_heading') }}</h2>
                <span class="font-mono text-xs font-bold text-xp tabular-nums">{{ $earnedCount }}/{{ count($badges) }}</span>
            </div>

            {{-- Filter Tabs --}}
            <div class="grid grid-cols-3 gap-1 rounded-xl border border-border bg-surface p-1 text-xs" role="group" aria-label="{{ __('learner.badges_heading') }}">
                <button type="button" x-on:click="filter = 'all'" :aria-pressed="(filter === 'all').toString()"
                        :class="filter === 'all' ? 'bg-bg text-text shadow-xs font-bold' : 'text-text-muted hover:text-text'"
                        class="rounded-lg py-1 font-medium transition-colors cursor-pointer">
                    {{ __('learner.badges_filter_all') }}
                </button>
                <button type="button" x-on:click="filter = 'earned'" :aria-pressed="(filter === 'earned').toString()"
                        :class="filter === 'earned' ? 'bg-bg text-xp shadow-xs font-bold' : 'text-text-muted hover:text-text'"
                        class="rounded-lg py-1 font-medium transition-colors cursor-pointer">
                    {{ __('learner.badges_filter_earned') }}
                </button>
                <button type="button" x-on:click="filter = 'locked'" :aria-pressed="(filter === 'locked').toString()"
                        :class="filter === 'locked' ? 'bg-bg text-text shadow-xs font-bold' : 'text-text-muted hover:text-text'"
                        class="rounded-lg py-1 font-medium transition-colors cursor-pointer">
                    {{ __('learner.badges_filter_locked') }}
                </button>
            </div>

            {{-- Inline Badge Inspector Card (never clips outside viewport) --}}
            <template x-if="selectedBadge">
                <div class="rounded-xl border border-border bg-surface p-3 space-y-2" aria-live="polite">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-text truncate" x-text="selectedBadge.name"></span>
                        <span class="shrink-0 rounded-full px-2 py-0.5 font-mono text-xs font-bold"
                              :class="selectedBadge.earned ? 'bg-xp/15 text-xp' : 'bg-surface-elevated text-text-muted'"
                              x-text="selectedBadge.earned ? '{{ __('learner.badge_earned') }}' : '{{ __('learner.badge_locked') }}'">
                        </span>
                    </div>
                    <p class="text-xs text-text-muted leading-snug" x-text="selectedBadge.description"></p>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between font-mono text-xs text-text-muted tabular-nums">
                            <span>{{ __('learner.stat_completion') }}</span>
                            <span x-text="selectedBadge.current + ' / ' + selectedBadge.target"></span>
                        </div>
                        <div class="progress-bar-track w-full">
                            <div class="progress-bar-fill"
                                 :class="selectedBadge.earned ? 'bg-xp' : 'bg-secondary'"
                                 :style="'width: ' + selectedBadge.percent + '%'"></div>
                        </div>
                    </div>
                </div>
            </template>

            @if ($earnedCount === 0)
                <p class="text-xs text-text-muted leading-relaxed">{{ __('learner.no_badges_yet') }}</p>
            @endif

            {{-- 3-Col Interactive Badge Grid --}}
            <div class="grid grid-cols-3 gap-2">
                @foreach ($badges as $bIdx => $badge)
                    <button
                        type="button"
                        x-show="filter === 'all' ? (expanded || {{ $bIdx }} < 6) : (filter === 'earned' ? {{ $badge['earned'] ? 'true' : 'false' }} : {{ $badge['earned'] ? 'false' : 'true' }})"
                        x-on:click="selectedSlug = '{{ $badge['slug'] }}'"
                        x-on:focus="selectedSlug = '{{ $badge['slug'] }}'"
                        :aria-pressed="(selectedSlug === '{{ $badge['slug'] }}').toString()"
                        :class="selectedSlug === '{{ $badge['slug'] }}' ? 'ring-2 ring-primary border-primary' : ''"
                        class="w-full min-h-[88px] rounded-xl border p-2 flex flex-col items-center justify-center gap-1.5 text-center transition-[border-color,transform,background-color] duration-150 cursor-pointer {{ $badge['earned'] ? 'border-xp/50 bg-xp/10 hover:border-xp' : 'border-border/80 bg-surface/65 hover:border-text-muted' }}"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $badge['earned'] ? 'bg-xp text-on-primary shadow-xs' : 'bg-surface-elevated text-text-muted' }}" aria-hidden="true">
                            @switch($badge['icon_key'])
                                @case('terminal')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                                    @break
                                @case('table-2')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="9" x2="9" y2="21"/></svg>
                                    @break
                                @case('filter')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                    @break
                                @case('layers')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                    @break
                                @case('crown')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/></svg>
                                    @break
                                @case('bug')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m8 2 1.88 1.88"/><path d="M14.12 3.88 16 2"/><rect width="10" height="14" x="7" y="6" rx="5"/><path d="M2 13h5"/><path d="M17 13h5"/></svg>
                                    @break
                                @case('flame')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2c.5 3.5-2 5.5-2 8.5a4 4 0 1 0 8 0c0-3-2-5.5-6-8.5z"/></svg>
                                    @break
                                @case('search')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    @break
                                @case('shield-check')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                                    @break
                                @case('award')
                                @case('trophy')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                    @break
                                @case('git-merge')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M6 21V9a9 9 0 0 0 9 9"/></svg>
                                    @break
                                @case('activity')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                    @break
                                @case('bar-chart')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                                    @break
                                @case('database')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                                    @break
                                @case('compass')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                    @break
                                @default
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3 1.9 5.8L20 10.7l-4.5 4.2L16.7 21 12 18l-4.7 3 1.2-6.1L4 10.7l6.1-1.9Z"/></svg>
                            @endswitch
                        </span>
                        <span class="text-xs font-semibold leading-tight text-text line-clamp-2">{{ $badge['name'] }}</span>
                    </button>
                @endforeach
            </div>

            @if (count($badges) > 6)
                <button type="button"
                        x-show="filter === 'all'"
                        x-on:click="expanded = !expanded"
                        :aria-expanded="expanded.toString()"
                        class="w-full py-1.5 rounded-xl border border-border bg-surface hover:bg-surface-elevated text-xs font-semibold text-text-muted hover:text-text transition-colors cursor-pointer">
                    <span x-show="!expanded">{{ __('learner.badges_show_all', ['count' => count($badges)]) }}</span>
                    <span x-show="expanded" x-cloak>{{ __('learner.badges_show_less') }}</span>
                </button>
            @endif
        </section>
    </x-slot:aside>
</div>
