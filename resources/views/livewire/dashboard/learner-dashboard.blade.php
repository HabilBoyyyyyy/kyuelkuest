<div class="space-y-8">
    {{-- Welcome Hero Band --}}
    <section class="rounded-xl border border-border bg-surface p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="space-y-2 max-w-[68ch]">
            <p class="font-mono text-xs uppercase tracking-widest text-text-muted">01 / {{ __('learner.overall_progress') }}</p>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-text">
                {{ __('learner.welcome_back', ['name' => $user->name]) }}
            </h1>
            <p class="text-sm sm:text-base text-text-muted">{{ __('learner.subtitle') }}</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
            <a href="{{ $nextLessonSlug ? route('lessons.show', $nextLessonSlug) : route('roadmap') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-on-primary shadow-[0_4px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 transition">
                {{ $completedPublishedLessons > 0 ? __('learner.continue_learning') : __('learner.start_first_lesson') }}
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>

    {{-- Overall Progress Bar --}}
    <section class="rounded-xl border border-border bg-surface p-5 space-y-3">
        <div class="flex items-center justify-between text-sm">
            <span class="font-semibold text-text">{{ __('learner.overall_progress') }}</span>
            <span class="font-mono text-xs text-text-muted tabular-nums">
                {{ __('learner.lessons_completed', ['done' => $completedPublishedLessons, 'total' => $totalPublishedLessons]) }} ({{ $overallPercent }}%)
            </span>
        </div>
        <div class="h-3 w-full rounded-full bg-surface-elevated overflow-hidden">
            <div class="h-full rounded-full bg-primary transition-all duration-300" style="width: {{ $overallPercent }}%"></div>
        </div>
    </section>

    {{-- 5-Level Track Cards --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-xl font-bold text-text">{{ __('learner.levels_heading') }}</h2>
            <span class="font-mono text-xs text-text-muted">01 &mdash; 05</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($levelCards as $card)
                <div class="rounded-xl border border-border bg-surface p-5 flex flex-col justify-between gap-4 {{ $card['is_published'] ? 'hover:border-primary transition' : 'opacity-65' }}">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-semibold text-secondary">{{ $card['order'] }} / 05</span>
                            @if ($card['is_published'])
                                <span class="font-mono text-xs text-text-muted tabular-nums">{{ $card['done'] }}/{{ $card['total'] }}</span>
                            @else
                                <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 text-xs font-medium text-text-muted">
                                    {{ __('learner.coming_soon') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="font-display text-lg font-bold text-text">{{ $card['title'] }}</h3>
                        <p class="text-sm text-text-muted">{{ $card['description'] }}</p>
                    </div>

                    @if ($card['is_published'])
                        <div class="space-y-3">
                            <div class="h-2 w-full rounded-full bg-surface-elevated overflow-hidden">
                                <div class="h-full rounded-full bg-success" style="width: {{ $card['percent'] }}%"></div>
                            </div>
                            <a href="{{ route('roadmap') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                                {{ __('learner.open_level') }} &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Right Companion Rail Slot --}}
    <x-slot:aside>
        {{-- 28-Day Streak Calendar --}}
        <section class="rounded-xl border border-border bg-surface p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-text">{{ __('learner.streak_calendar') }}</h2>
                <span class="font-mono text-xs font-semibold text-xp">
                    {{ __('learner.streak_days', ['count' => $user->current_streak]) }}
                </span>
            </div>

            <div class="grid grid-cols-7 gap-1.5">
                @foreach ($calendarDays as $cell)
                    <div
                        title="{{ $cell['date'] }}"
                        aria-label="{{ $cell['date'] }}: {{ $cell['active'] ? 'Practiced' : 'No activity' }}"
                        class="aspect-square rounded-[6px] flex items-center justify-center font-mono text-[11px] tabular-nums
                            {{ $cell['active'] ? 'bg-success text-on-primary font-semibold' : 'bg-surface-elevated text-text-muted' }}
                            {{ $cell['is_today'] ? 'ring-2 ring-primary ring-offset-1 ring-offset-surface' : '' }}"
                    >
                        {{ $cell['day'] }}
                    </div>
                @endforeach
            </div>

            <p class="text-xs text-text-muted font-mono">
                {{ __('learner.best_streak', ['count' => $user->longest_streak]) }}
            </p>
        </section>

        {{-- Today's Quest Widget --}}
        <section class="rounded-xl border border-border bg-surface p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-text">{{ __('learner.todays_quest') }}</h2>
                <span class="font-mono text-xs text-primary tabular-nums">{{ min($todaySolved, $dailyGoal) }} / {{ $dailyGoal }}</span>
            </div>
            <p class="text-xs text-text-muted">{{ __('learner.quest_goal', ['target' => $dailyGoal]) }}</p>
            <div class="h-2.5 w-full rounded-full bg-surface-elevated overflow-hidden">
                <div class="h-full rounded-full bg-primary" style="width: {{ min(100, (int) round(($todaySolved / $dailyGoal) * 100)) }}%"></div>
            </div>
        </section>

        {{-- Starter Badges --}}
        <section class="rounded-xl border border-border bg-surface p-4 space-y-3">
            @php $earnedCount = collect($badges)->where('earned', true)->count(); @endphp
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-text">{{ __('learner.badges_heading') }}</h2>
                <span class="font-mono text-xs text-text-muted tabular-nums">{{ $earnedCount }}/{{ count($badges) }}</span>
            </div>

            @if ($earnedCount === 0)
                <p class="text-xs text-text-muted">{{ __('learner.no_badges_yet') }}</p>
            @endif

            <div class="grid grid-cols-2 gap-2">
                @foreach ($badges as $badge)
                    <div title="{{ $badge['description'] }}"
                         class="rounded-lg border px-2.5 py-2 text-xs {{ $badge['earned'] ? 'border-xp bg-surface-elevated text-text font-semibold' : 'border-border bg-bg text-text-muted opacity-60' }}">
                        <p class="truncate">{{ $badge['name'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </x-slot:aside>
</div>
