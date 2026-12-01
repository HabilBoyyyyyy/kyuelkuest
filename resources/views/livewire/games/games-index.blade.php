<div class="space-y-8">
    <div class="space-y-1.5 max-w-[68ch] border-b border-border pb-5">
        <p class="section-label text-game">GAME MODE / SQL DETECTIVE</p>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-text">{{ __('games.hub_title') }}</h1>
        <p class="text-sm sm:text-base text-text-muted">{{ __('games.hub_subtitle') }}</p>
    </div>

    {{-- Live Detective Cases --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @forelse ($detectiveCards as $card)
            @php
                $totalSteps = max(1, (int) $card['total_steps']);
                $currentStep = min((int) $card['current_step'], $totalSteps);
                $solvedChapters = $card['status'] === 'completed' ? $totalSteps : max(0, $currentStep - 1);
            @endphp
            <div class="relative overflow-hidden rounded-2xl border border-game/45 bg-surface flex flex-col justify-between transition-[transform,border-color] duration-150 hover:-translate-y-0.5 hover:border-game">
                <div class="pointer-events-none absolute inset-0 app-detective-glow" aria-hidden="true"></div>

                <div class="relative border-b border-border bg-game/12 px-5 py-3 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 font-mono text-xs font-bold uppercase tracking-wider text-game">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span>SQL DETECTIVE</span>
                    </span>
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-xp/15 px-2 py-0.5 font-mono text-xs font-bold text-xp tabular-nums">+{{ $card['xp_reward'] }} XP</span>
                        @if ($card['status'] === 'completed')
                            <span class="inline-flex items-center gap-1 rounded-full bg-success px-2.5 py-0.5 text-xs font-semibold text-on-primary">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                {{ __('games.solved_badge') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="relative p-6 space-y-5 flex-1 flex flex-col justify-between">
                    <div class="space-y-2.5">
                        <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text">{{ $card['title'] }}</h2>
                        <p class="text-sm text-text-muted leading-relaxed">{{ $card['story_intro'] }}</p>
                    </div>

                    <div class="space-y-4 pt-4 border-t border-border">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2 text-xs font-mono text-text-muted tabular-nums">
                                <span>{{ __('games.step_progress', ['current' => $currentStep, 'total' => $totalSteps]) }}</span>
                                <span class="font-bold text-game">{{ $solvedChapters }}/{{ $totalSteps }}</span>
                            </div>
                            <div class="grid gap-1.5" style="grid-template-columns: repeat({{ $totalSteps }}, minmax(0, 1fr));" aria-hidden="true">
                                @for ($pip = 1; $pip <= $totalSteps; $pip++)
                                    @php
                                        $pipDone = $card['status'] === 'completed' || $pip <= $solvedChapters;
                                        $pipActive = $card['status'] !== 'completed' && $pip === $currentStep;
                                    @endphp
                                    <span class="h-2.5 rounded-full {{ $pipDone ? 'bg-success' : ($pipActive ? 'bg-game' : 'bg-surface-elevated') }}"></span>
                                @endfor
                            </div>
                        </div>

                        <a href="{{ route('games.detective', $card['slug']) }}"
                           class="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-game px-5 py-2.5 text-xs font-semibold text-on-primary hover:opacity-90 transition-opacity duration-150">
                            <span>
                                @if ($card['status'] === 'completed')
                                    {{ __('games.replay_case') }}
                                @elseif ($card['status'] === 'in_progress')
                                    {{ __('games.continue_case') }}
                                @else
                                    {{ __('games.play_case') }}
                                @endif
                            </span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="lg:col-span-2 rounded-2xl border border-border bg-surface p-8 text-center flex flex-col items-center justify-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-game/12 text-game" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <h2 class="font-display text-lg font-extrabold text-text">{{ __('games.no_cases_title') }}</h2>
                <p class="text-sm text-text-muted max-w-[46ch] leading-relaxed">{{ __('games.no_cases_body') }}</p>
                <a href="{{ route('playground') }}"
                   class="mt-1 inline-flex min-h-[40px] items-center gap-2 rounded-xl border border-border bg-bg px-4 py-2 text-xs font-semibold text-text hover:border-primary hover:text-primary transition-colors duration-150">
                    <span>{{ __('games.go_to_playground') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @endforelse
    </section>

    {{-- Phase 2 & 3 Coming Soon Modes --}}
    <section class="space-y-3">
        <h2 class="section-label text-text-muted">{{ __('games.upcoming_modes') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-border/75 bg-surface/45 p-5 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-semibold text-text-muted">PHASE 2</span>
                    <span class="inline-flex items-center gap-1 rounded-full border border-border bg-bg px-2.5 py-0.5 text-xs font-medium text-text-muted">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        {{ __('games.coming_soon') }}
                    </span>
                </div>
                <h3 class="font-display text-lg font-bold text-text">{{ __('games.timed_title') }}</h3>
                <p class="text-sm text-text-muted leading-relaxed">{{ __('games.timed_desc') }}</p>
            </div>

            <div class="rounded-2xl border border-border/75 bg-surface/45 p-5 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-semibold text-text-muted">PHASE 3</span>
                    <span class="inline-flex items-center gap-1 rounded-full border border-border bg-bg px-2.5 py-0.5 text-xs font-medium text-text-muted">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        {{ __('games.coming_soon') }}
                    </span>
                </div>
                <h3 class="font-display text-lg font-bold text-text">{{ __('games.boss_title') }}</h3>
                <p class="text-sm text-text-muted leading-relaxed">{{ __('games.boss_desc') }}</p>
            </div>
        </div>
    </section>
</div>
