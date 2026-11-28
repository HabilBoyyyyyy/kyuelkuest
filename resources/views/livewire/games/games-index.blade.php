<div class="space-y-8">
    <div class="space-y-1 max-w-[68ch]">
        <p class="font-mono text-xs uppercase tracking-widest text-game">GAME MODE / SQL DETECTIVE</p>
        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ __('games.hub_title') }}</h1>
        <p class="text-sm text-text-muted">{{ __('games.hub_subtitle') }}</p>
    </div>

    {{-- Live Detective Cases --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @foreach ($detectiveCards as $card)
            <div class="rounded-xl border border-game/40 bg-surface overflow-hidden flex flex-col justify-between">
                <div class="border-b border-border bg-game/10 px-5 py-3 flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-game">SQL DETECTIVE</span>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs font-semibold text-xp">+{{ $card['xp_reward'] }} XP</span>
                        @if ($card['status'] === 'completed')
                            <span class="rounded-full bg-success px-2.5 py-0.5 text-[11px] font-semibold text-on-primary">
                                {{ __('games.solved_badge') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-5 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-2">
                        <h2 class="font-display text-xl font-bold text-text">{{ $card['title'] }}</h2>
                        <p class="text-sm text-text-muted leading-6">{{ $card['story_intro'] }}</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-2 border-t border-border">
                        <span class="font-mono text-xs text-text-muted">
                            {{ __('games.step_progress', ['current' => min($card['current_step'], $card['total_steps']), 'total' => $card['total_steps']]) }}
                        </span>

                        <a href="{{ route('games.detective', $card['slug']) }}"
                           class="inline-flex items-center gap-1.5 rounded-lg bg-game px-4 py-2 text-xs font-semibold text-on-primary hover:opacity-90 transition">
                            @if ($card['status'] === 'completed')
                                {{ __('games.replay_case') }}
                            @elseif ($card['status'] === 'in_progress')
                                {{ __('games.continue_case') }}
                            @else
                                {{ __('games.play_case') }}
                            @endif
                            &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- Phase 2 & 3 Coming Soon Modes --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-4 opacity-70">
        <div class="rounded-xl border border-border bg-surface p-5 space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-mono text-xs font-semibold text-text-muted">PHASE 2</span>
                <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 text-xs font-medium text-text-muted">{{ __('games.coming_soon') }}</span>
            </div>
            <h3 class="font-display text-lg font-bold text-text">{{ __('games.timed_title') }}</h3>
            <p class="text-sm text-text-muted">{{ __('games.timed_desc') }}</p>
        </div>

        <div class="rounded-xl border border-border bg-surface p-5 space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-mono text-xs font-semibold text-text-muted">PHASE 3</span>
                <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 text-xs font-medium text-text-muted">{{ __('games.coming_soon') }}</span>
            </div>
            <h3 class="font-display text-lg font-bold text-text">{{ __('games.boss_title') }}</h3>
            <p class="text-sm text-text-muted">{{ __('games.boss_desc') }}</p>
        </div>
    </section>
</div>
