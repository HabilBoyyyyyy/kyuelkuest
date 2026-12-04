<div class="space-y-6" x-data="{ statusFilter: 'all' }">
    {{-- Agency Header with Animated SVG Radar Crest --}}
    <header class="relative overflow-hidden rounded-2xl border border-game/35 bg-surface px-5 py-5 sm:px-6">
        <div class="pointer-events-none absolute inset-0 app-detective-glow" aria-hidden="true"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="flex items-center gap-4 min-w-0">
                <svg viewBox="0 0 84 84" class="h-16 w-16 shrink-0 select-none" aria-hidden="true">
                    <circle cx="42" cy="42" r="36" fill="var(--color-bg)" stroke="var(--color-border)" stroke-width="1.5" />
                    <circle cx="42" cy="42" r="24" fill="none" stroke="var(--color-game)" stroke-opacity="0.28" stroke-dasharray="4 4" stroke-width="1.3" />
                    <g class="svg-radar-sweep">
                        <circle cx="42" cy="42" r="31" fill="none" stroke="var(--color-game)" stroke-width="1.8" stroke-dasharray="18 180" stroke-linecap="round" />
                        <line x1="42" y1="42" x2="64" y2="20" stroke="var(--color-secondary)" stroke-width="1.6" stroke-linecap="round" />
                    </g>
                    <circle cx="39" cy="39" r="9.5" fill="color-mix(in srgb, var(--color-game) 16%, var(--color-bg))" stroke="var(--color-game)" stroke-width="2" />
                    <line x1="46" y1="46" x2="54" y2="54" stroke="var(--color-game)" stroke-width="2.4" stroke-linecap="round" />
                </svg>

                <div class="space-y-1 min-w-0 max-w-[60ch]">
                    <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-text">{{ __('games.hub_title') }}</h1>
                    <p class="text-sm sm:text-base text-text-muted leading-relaxed">{{ __('games.hub_subtitle') }}</p>
                </div>
            </div>

            {{-- Filter Tabs --}}
            <div class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-border bg-bg p-1 shrink-0" role="tablist" aria-label="{{ __('games.hub_title') }}">
                <button type="button"
                        role="tab"
                        :aria-selected="(statusFilter === 'all').toString()"
                        x-on:click="statusFilter = 'all'"
                        class="min-h-[36px] rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                        :class="statusFilter === 'all' ? 'bg-game text-on-primary' : 'text-text-muted hover:text-text'">
                    {{ __('games.filter_all') }}
                </button>
                <button type="button"
                        role="tab"
                        :aria-selected="(statusFilter === 'in_progress').toString()"
                        x-on:click="statusFilter = 'in_progress'"
                        class="min-h-[36px] rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                        :class="statusFilter === 'in_progress' ? 'bg-game text-on-primary' : 'text-text-muted hover:text-text'">
                    {{ __('games.filter_in_progress') }}
                </button>
                <button type="button"
                        role="tab"
                        :aria-selected="(statusFilter === 'solved').toString()"
                        x-on:click="statusFilter = 'solved'"
                        class="min-h-[36px] rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                        :class="statusFilter === 'solved' ? 'bg-success text-on-primary' : 'text-text-muted hover:text-text'">
                    {{ __('games.filter_solved') }}
                </button>
            </div>
        </div>

        {{-- Agent Career Stats Strip --}}
        <div class="relative mt-5 pt-4 border-t border-border/80 grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="rounded-xl border border-border bg-bg px-3.5 py-2.5 flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-text-muted">{{ __('games.rank_label') }}</span>
                <span class="font-display text-xs sm:text-sm font-extrabold text-game truncate">{{ $agencyStats['rankLabel'] }}</span>
            </div>
            <div class="rounded-xl border border-border bg-bg px-3.5 py-2.5 flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-text-muted">{{ __('games.cases_solved') }}</span>
                <span class="font-mono text-sm font-extrabold text-success tabular-nums">{{ $agencyStats['solvedCount'] }}/{{ $agencyStats['totalCases'] }}</span>
            </div>
            <div class="rounded-xl border border-border bg-bg px-3.5 py-2.5 flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-text-muted">{{ __('games.clues_cracked') }}</span>
                <span class="font-mono text-sm font-extrabold text-secondary tabular-nums">{{ $agencyStats['crackedClues'] }}/{{ $agencyStats['totalClues'] }}</span>
            </div>
            <div class="rounded-xl border border-border bg-bg px-3.5 py-2.5 flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-text-muted">{{ __('games.detective_xp') }}</span>
                <span class="font-mono text-sm font-extrabold text-xp tabular-nums">+{{ number_format($agencyStats['totalCaseXp']) }} XP</span>
            </div>
        </div>
    </header>

    {{-- Live Detective Cases --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @forelse ($detectiveCards as $card)
            @php
                $caseNum = str_pad((string) $card['id'], 2, '0', STR_PAD_LEFT);
                $isSolved = $card['status'] === 'completed';
            @endphp
            <article
                x-show="statusFilter === 'all' || (statusFilter === 'solved' && @js($isSolved)) || (statusFilter === 'in_progress' && !@js($isSolved))"
                class="group relative overflow-hidden rounded-2xl border border-game/45 bg-surface flex flex-col justify-between transition-[transform,border-color] duration-150 hover:-translate-y-0.5 hover:border-game"
            >
                <div class="pointer-events-none absolute inset-0 app-detective-glow" aria-hidden="true"></div>

                <div class="relative border-b border-border bg-game/[0.1] px-5 py-3 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 font-mono text-xs font-bold text-game">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><circle cx="11" cy="11" r="7.5"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <span>{{ __('games.dossier_case_label', ['num' => $caseNum]) }}</span>
                        </span>
                        @if ($card['level_title'])
                            <span class="rounded-md border border-border bg-bg px-2 py-0.5 text-xs font-semibold text-text-muted">
                                {{ $card['level_title'] }}
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($card['best_time_label'])
                            <span class="rounded-md border border-secondary/35 bg-secondary/10 px-2 py-0.5 font-mono text-xs font-semibold text-secondary tabular-nums">
                                {{ __('games.best_time', ['time' => $card['best_time_label']]) }}
                            </span>
                        @endif
                        <span class="rounded-md bg-xp/15 px-2 py-0.5 font-mono text-xs font-bold text-xp tabular-nums">+{{ $card['xp_reward'] }} XP</span>
                        @if ($isSolved)
                            <span class="inline-flex items-center gap-1 rounded-full bg-success px-2.5 py-0.5 text-xs font-semibold text-on-primary">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline class="pg-check-draw" points="20 6 9 17 4 12"/></svg>
                                {{ __('games.solved_badge') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="relative p-5 sm:p-6 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-3">
                        <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text">{{ $card['title'] }}</h2>
                        <p class="text-sm text-text-muted leading-relaxed">{!! $card['story_intro_html'] !!}</p>

                        {{-- Compact Live Mini SVG Schema Preview --}}
                        @if (! empty($card['mini_graph']['nodes']))
                            <div class="rounded-xl border border-border/80 bg-bg/75 p-2.5 space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-semibold text-text-muted">{{ __('games.tab_schema_map') }}</span>
                                    <span class="font-mono text-xs text-text-muted tabular-nums">{{ __('games.tables_badge', ['count' => $card['tables_count']]) }}</span>
                                </div>
                                <svg viewBox="0 0 280 56" class="w-full h-14 select-none" aria-hidden="true">
                                    @foreach ($card['mini_graph']['edges'] as $edgePath)
                                        <path d="{{ $edgePath }}" fill="none" stroke="var(--color-border)" stroke-width="1.4" class="group-hover:stroke-game transition-colors duration-200" />
                                    @endforeach
                                    @foreach ($card['mini_graph']['nodes'] as $node)
                                        <rect x="{{ $node['x'] }}" y="{{ $node['y'] }}" width="{{ $node['w'] }}" height="{{ $node['h'] }}" rx="7" fill="var(--color-surface)" stroke="var(--color-border)" stroke-width="1.2" class="group-hover:stroke-game/60 transition-colors duration-200" />
                                        <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 16 }}" text-anchor="middle" font-size="8.5" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace" fill="var(--color-text)" translate="no">{{ $node['label'] }}</text>
                                    @endforeach
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-4 pt-3 border-t border-border">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2 text-xs font-mono text-text-muted tabular-nums">
                                <span>{{ __('games.step_progress', ['current' => $card['current_step'], 'total' => $card['total_steps']]) }}</span>
                                <span class="font-bold text-game">{{ $card['solved_chapters'] }}/{{ $card['total_steps'] }}</span>
                            </div>
                            <div class="grid gap-1.5" style="grid-template-columns: repeat({{ $card['total_steps'] }}, minmax(0, 1fr));" aria-hidden="true">
                                @for ($pip = 1; $pip <= $card['total_steps']; $pip++)
                                    @php
                                        $pipDone = $isSolved || $pip <= $card['solved_chapters'];
                                        $pipActive = !$isSolved && $pip === $card['current_step'];
                                    @endphp
                                    <span class="h-2.5 rounded-full {{ $pipDone ? 'bg-success' : ($pipActive ? 'bg-game' : 'bg-surface-elevated') }}"></span>
                                @endfor
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <a href="{{ route('games.detective', $card['slug']) }}"
                               class="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-game px-5 py-2.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-border)] hover:opacity-90 transition-opacity duration-150">
                                <span>
                                    @if ($isSolved)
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
            </article>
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

    {{-- Compact Agency Roadmap Strip for Future Modes --}}
    <section class="rounded-2xl border border-border bg-surface/65 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-0.5">
            <h2 class="font-display text-sm font-bold text-text">{{ __('games.upcoming_modes') }}</h2>
            <p class="text-xs text-text-muted">{{ __('games.timed_desc') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <span class="inline-flex items-center gap-1.5 rounded-xl border border-border bg-bg px-3 py-1.5 text-xs font-semibold text-text-muted">
                <svg class="h-3.5 w-3.5 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
                <span>{{ __('games.timed_title') }}</span>
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-xl border border-border bg-bg px-3 py-1.5 text-xs font-semibold text-text-muted">
                <svg class="h-3.5 w-3.5 text-xp shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="12 2 15 9 22 9 16.5 14 18.5 21 12 17 5.5 21 7.5 14 2 9 9 9 12 2"/></svg>
                <span>{{ __('games.boss_title') }}</span>
            </span>
            <span class="rounded-full border border-border bg-bg px-2.5 py-1 text-xs font-medium text-text-muted">{{ __('games.coming_soon') }}</span>
        </div>
    </section>
</div>
