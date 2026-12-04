@php
    $caseNum = str_pad((string) ($case->id ?? 1), 2, '0', STR_PAD_LEFT);
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-5 space-y-5"
     x-data="{
         mobileGameTab: 'briefing',
         dossierTab: 'mission',
         briefingOpen: @js($currentStepOrder === 1 && ! $caseClosed),
         activeTables: [],
         activeClauses: {},
         pipelineState: 'idle',
         suspectMarks: {},
         elapsedSeconds: 0,
         isClosed: @js($caseClosed),
         timerId: null,
         init() {
             this.startClock();
         },
         startClock() {
             if (this.timerId) clearInterval(this.timerId);
             this.timerId = setInterval(() => {
                 if (!this.isClosed) this.elapsedSeconds++;
             }, 1000);
         },
         formatClock(sec) {
             const m = String(Math.floor((sec || 0) / 60)).padStart(2, '0');
             const s = String((sec || 0) % 60).padStart(2, '0');
             return `${m}:${s}`;
         },
         cycleSuspect(name) {
             const cur = this.suspectMarks[name] || 'neutral';
             const next = cur === 'neutral' ? 'cleared' : (cur === 'cleared' ? 'prime' : 'neutral');
             this.suspectMarks = { ...this.suspectMarks, [name]: next };
         },
         nominateSuspect(name) {
             if (this.$wire) {
                 this.$wire.verdictInput = name;
             }
             this.dossierTab = 'mission';
             this.mobileGameTab = 'briefing';
         }
     }"
     x-on:playground-sql-context.window="
         activeTables = $event.detail?.tables || [];
         activeClauses = $event.detail?.clauses || {};
         pipelineState = $event.detail?.pipelineState || 'idle';
     "
     x-on:set-verdict-name.window="nominateSuspect($event.detail?.name || '')"
     x-on:detective-step-changed.window="
         if ($event.detail?.stepOrder === 1 && isClosed) {
             isClosed = false;
             elapsedSeconds = 0;
         }
     ">

    {{-- Top Dossier Strip & Live Case Clock --}}
    <header class="relative overflow-hidden rounded-2xl border border-game/40 bg-surface px-5 py-4">
        <div class="pointer-events-none absolute inset-0 app-detective-glow" aria-hidden="true"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-md border border-game/30 bg-game/15 px-2.5 py-0.5 font-mono text-xs font-bold text-game uppercase">
                        {{ __('games.dossier_case_label', ['num' => $caseNum]) }}
                    </span>
                    <span class="inline-flex items-center rounded border-2 border-danger/45 bg-danger/10 px-2 py-0.5 font-mono text-xs font-extrabold tracking-widest text-danger uppercase select-none">
                        {{ __('games.dossier_classified') }}
                    </span>
                    @if ($isReplaying)
                        <span class="rounded-md border border-secondary/35 bg-secondary/10 px-2.5 py-0.5 text-xs font-semibold text-secondary">
                            {{ __('games.replay_banner') }}
                        </span>
                    @endif
                </div>
                <h1 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight text-text">{{ $caseTitle }}</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-bg px-3 py-1 font-mono text-xs font-bold text-text tabular-nums"
                      title="{{ __('games.case_timer') }}">
                    <svg class="h-3.5 w-3.5 text-game shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
                    <span x-text="formatClock(elapsedSeconds)">00:00</span>
                </span>
                <span class="rounded-full border border-border bg-bg px-3 py-1 font-mono text-xs font-bold text-text tabular-nums">
                    {{ __('games.step_progress', ['current' => $currentStepOrder, 'total' => $totalSteps]) }}
                </span>
                <span class="rounded-full border border-xp/30 bg-xp/10 px-3 py-1 font-mono text-xs font-bold text-xp tabular-nums">
                    +{{ $case->xp_reward }} XP
                </span>
            </div>
        </div>
    </header>

    {{-- Mobile Tab Switcher --}}
    <div class="lg:hidden grid grid-cols-2 gap-1 rounded-xl border border-border bg-surface p-1 sticky top-14 z-10 shadow-sm"
         role="tablist"
         aria-label="{{ $caseTitle }}">
        <button type="button"
                role="tab"
                :aria-selected="(mobileGameTab === 'briefing').toString()"
                x-on:click="mobileGameTab = 'briefing'"
                class="min-h-[42px] rounded-lg px-3 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer"
                :class="mobileGameTab === 'briefing' ? 'bg-game text-on-primary shadow-sm' : 'text-text-muted hover:text-text'">
            {{ __('games.tab_briefing') }}
        </button>
        <button type="button"
                role="tab"
                :aria-selected="(mobileGameTab === 'console').toString()"
                x-on:click="mobileGameTab = 'console'"
                class="min-h-[42px] rounded-lg px-3 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer"
                :class="mobileGameTab === 'console' ? 'bg-game text-on-primary shadow-sm' : 'text-text-muted hover:text-text'">
            {{ __('games.tab_console') }}
        </button>
    </div>

    {{-- Focus Mode Investigation Studio Split Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Pane: Animated SVG Red-String Caseboard + Tabbed Dossier --}}
        <div class="lg:col-span-5 space-y-4"
             :class="mobileGameTab === 'briefing' ? 'block tab-panel-enter' : 'hidden lg:block'">

            {{-- Animated SVG Red-String Evidence Caseboard --}}
            <section class="rounded-2xl border border-border bg-surface p-3.5 space-y-2">
                <svg viewBox="0 0 520 108" class="w-full h-[98px] select-none overflow-visible" role="img" aria-label="{{ $caseTitle }}">
                    @for ($i = 0; $i < count($stepsSummary) - 1; $i++)
                        @php
                            $fromPin = $stepsSummary[$i];
                            $toPin = $stepsSummary[$i + 1];
                            $ctrlY = ($i % 2 === 0) ? 26 : 82;
                            $edgeUnlocked = $toPin['unlocked'];
                            $edgeSolved = $toPin['solved'];
                        @endphp
                        <path d="M {{ $fromPin['x'] }} {{ $fromPin['y'] }} Q {{ (int) round(($fromPin['x'] + $toPin['x']) / 2) }} {{ $ctrlY }} {{ $toPin['x'] }} {{ $toPin['y'] }}"
                              fill="none"
                              stroke="{{ $edgeSolved ? 'var(--color-success)' : ($edgeUnlocked ? 'var(--color-game)' : 'var(--color-border)') }}"
                              stroke-width="{{ $edgeUnlocked ? '2.2' : '1.5' }}"
                              class="{{ $edgeUnlocked && ! $edgeSolved ? 'svg-case-string' : '' }}" />
                    @endfor

                    @foreach ($stepsSummary as $pin)
                        <g @if ($pin['unlocked'])
                               wire:click="jumpToStep({{ $pin['order'] }})"
                               x-on:click="dossierTab = 'mission'"
                               class="cursor-pointer"
                               role="button"
                               tabindex="0"
                               aria-label="{{ __('games.chapter_short', ['num' => $pin['order']]) }}"
                           @else
                               class="opacity-55"
                           @endif>
                            @if ($pin['current'])
                                <circle cx="{{ $pin['x'] }}" cy="{{ $pin['y'] }}" r="22"
                                        fill="none"
                                        stroke="var(--color-game)"
                                        stroke-width="2"
                                        class="svg-case-pulse" />
                            @endif
                            <circle cx="{{ $pin['x'] }}" cy="{{ $pin['y'] }}" r="16"
                                    fill="{{ $pin['solved'] ? 'var(--color-success)' : ($pin['current'] ? 'var(--color-game)' : 'var(--color-bg)') }}"
                                    stroke="{{ $pin['solved'] ? 'var(--color-success)' : ($pin['current'] ? 'var(--color-game)' : 'var(--color-border)') }}"
                                    stroke-width="2" />
                            @if ($pin['solved'])
                                <polyline class="pg-check-draw"
                                          points="{{ $pin['x'] - 6 }} {{ $pin['y'] }} {{ $pin['x'] - 1 }} {{ $pin['y'] + 5 }} {{ $pin['x'] + 7 }} {{ $pin['y'] - 5 }}"
                                          fill="none"
                                          stroke="var(--color-on-primary)"
                                          stroke-width="2.4"
                                          stroke-linecap="round"
                                          stroke-linejoin="round" />
                            @else
                                <text x="{{ $pin['x'] }}" y="{{ $pin['y'] + 4 }}" text-anchor="middle" font-size="11.5" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace"
                                      fill="{{ $pin['current'] ? 'var(--color-on-primary)' : 'var(--color-text-muted)' }}" translate="no">{{ $pin['order'] }}</text>
                            @endif
                            <text x="{{ $pin['x'] }}" y="{{ $pin['y'] + 31 }}" text-anchor="middle" font-size="10" font-weight="700"
                                  fill="{{ $pin['current'] ? 'var(--color-game)' : 'var(--color-text-muted)' }}">
                                {{ __('games.chapter_short', ['num' => $pin['order']]) }}
                            </text>
                        </g>
                    @endforeach

                    @if ($caseClosed)
                        <g class="svg-stamp-in" transform="translate(414, 10)">
                            <rect x="0" y="0" width="96" height="26" rx="6" fill="color-mix(in srgb, var(--color-success) 16%, var(--color-bg))" stroke="var(--color-success)" stroke-width="2" />
                            <text x="48" y="16.5" text-anchor="middle" font-size="9.5" font-weight="900" font-family="ui-monospace, SFMono-Regular, monospace" fill="var(--color-success)">{{ __('games.case_closed_stamp') }}</text>
                        </g>
                    @endif
                </svg>
            </section>

            {{-- Collapsible Case Briefing --}}
            <section class="rounded-2xl border border-border bg-surface overflow-hidden">
                <button type="button"
                        x-on:click="briefingOpen = !briefingOpen"
                        :aria-expanded="briefingOpen.toString()"
                        class="w-full px-4 py-3 flex items-center justify-between gap-2 text-left hover:bg-bg/50 transition-colors cursor-pointer">
                    <span class="font-display text-sm font-bold text-game">{{ __('games.briefing_toggle') }}</span>
                    <svg class="h-4 w-4 text-text-muted transition-transform duration-150" :class="briefingOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div x-show="briefingOpen" x-cloak class="px-4 pb-4 pt-1 border-t border-border/70">
                    <p class="text-sm text-text leading-relaxed">{!! $storyIntroHtml !!}</p>
                </div>
            </section>

            {{-- 3-Tab Dossier Switcher --}}
            <div class="rounded-2xl border border-border bg-surface overflow-hidden">
                <div class="grid grid-cols-3 border-b border-border bg-surface-elevated p-1 gap-1" role="tablist" aria-label="{{ $caseTitle }}">
                    <button type="button"
                            role="tab"
                            :aria-selected="(dossierTab === 'mission').toString()"
                            x-on:click="dossierTab = 'mission'"
                            class="min-h-[38px] rounded-xl px-2.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                            :class="dossierTab === 'mission' ? 'bg-game text-on-primary shadow-sm' : 'text-text-muted hover:text-text'">
                        {{ __('games.tab_mission') }}
                    </button>
                    <button type="button"
                            role="tab"
                            :aria-selected="(dossierTab === 'evidence').toString()"
                            x-on:click="dossierTab = 'evidence'"
                            class="min-h-[38px] rounded-xl px-2.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                            :class="dossierTab === 'evidence' ? 'bg-game text-on-primary shadow-sm' : 'text-text-muted hover:text-text'">
                        {{ __('games.tab_evidence') }} ({{ count($unlockedClues) }})
                    </button>
                    <button type="button"
                            role="tab"
                            :aria-selected="(dossierTab === 'schema').toString()"
                            x-on:click="dossierTab = 'schema'"
                            class="min-h-[38px] rounded-xl px-2.5 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                            :class="dossierTab === 'schema' ? 'bg-game text-on-primary shadow-sm' : 'text-text-muted hover:text-text'">
                        {{ __('games.tab_schema_map') }}
                    </button>
                </div>

                {{-- Tab 1: Active Mission or Case Closed Celebration --}}
                <div x-show="dossierTab === 'mission'" class="p-5 space-y-4">
                    @if ($caseClosed)
                        <div class="celebrate rounded-2xl border-2 border-success bg-success/[0.08] p-5 space-y-4" aria-live="polite">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success text-on-primary" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline class="pg-check-draw" points="20 6 9 17 4 12"/></svg>
                                </span>
                                <h2 class="font-display text-xl font-extrabold text-success">{{ __('games.case_solved_title') }}</h2>
                            </div>
                            <p class="text-sm text-text leading-relaxed">{{ __('games.case_solved_body') }}</p>
                            @if ($xpAwarded > 0)
                                <p class="font-mono text-xs font-bold text-xp tabular-nums">+{{ $xpAwarded }} XP!</p>
                            @endif
                            @if (! empty($newBadges))
                                <p class="font-mono text-xs font-bold text-secondary">
                                    {{ __('playground.badge_unlocked', ['badges' => implode(', ', $newBadges)]) }}
                                </p>
                            @endif
                            <div class="flex flex-wrap items-center gap-2.5 pt-2">
                                <button type="button"
                                        wire:click="replayCase"
                                        x-on:click="isClosed = false; elapsedSeconds = 0;"
                                        class="min-h-[40px] rounded-xl border border-game bg-bg px-4 py-2 text-xs font-semibold text-game hover:bg-game hover:text-on-primary transition-colors cursor-pointer">
                                    {{ __('games.replay_case') }}
                                </button>
                                <a href="{{ route('games.index') }}"
                                   class="min-h-[40px] inline-flex items-center rounded-xl bg-game px-4 py-2 text-xs font-semibold text-on-primary hover:opacity-90 transition-opacity">
                                    {{ __('games.back_to_games') }}
                                </a>
                            </div>
                        </div>
                    @elseif ($activeStep)
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="inline-flex items-center gap-2 font-display text-sm font-extrabold text-game">
                                <span class="h-2 w-2 rounded-full bg-game" aria-hidden="true"></span>
                                <span>{{ __('games.active_chapter', ['num' => $activeStep->step_order]) }}</span>
                            </h2>
                            <button type="button"
                                    x-on:click="mobileGameTab = 'console'"
                                    class="lg:hidden rounded-lg bg-game px-3 py-1.5 text-xs font-semibold text-on-primary cursor-pointer">
                                {{ __('games.tab_console') }} &rarr;
                            </button>
                        </div>

                        <p class="text-sm text-text leading-relaxed">{!! $activeNarrativeHtml !!}</p>

                        <div class="rounded-xl bg-bg border border-border p-4 space-y-2">
                            <p class="text-sm font-semibold text-text leading-relaxed">{!! $activePromptHtml !!}</p>
                            <p class="text-xs text-text-muted">{{ __('games.click_token_hint') }}</p>
                        </div>

                        @if ($activeStep->expected_answer_text !== null)
                            <form x-on:submit.prevent="$wire.submitFinalVerdict(elapsedSeconds)" class="space-y-3 pt-3 border-t border-border">
                                <p class="font-display text-sm font-bold text-game">{{ __('games.final_verdict_title') }}</p>

                                {{-- Two-step verdict checklist --}}
                                <div class="space-y-2 rounded-xl border border-border bg-bg p-3 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-text font-medium">{{ __('games.verdict_step_query') }}</span>
                                        @if ($finalStepQueryVerified)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-success/15 px-2.5 py-0.5 font-semibold text-success">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline class="pg-check-draw" points="20 6 9 17 4 12"/></svg>
                                                {{ __('games.query_verified_badge') }}
                                            </span>
                                        @else
                                            <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 text-text-muted font-medium">
                                                {{ __('games.query_pending_badge') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-text-muted">{{ __('games.verdict_step_submit') }}</div>
                                </div>

                                <label class="block space-y-1.5">
                                    <span class="text-xs font-semibold text-text-muted">{{ __('games.final_verdict_label') }}</span>
                                    <input
                                        type="text"
                                        name="verdictInput"
                                        autocomplete="off"
                                        spellcheck="false"
                                        wire:model="verdictInput"
                                        aria-invalid="{{ $verdictError ? 'true' : 'false' }}"
                                        @if ($verdictError) aria-describedby="verdict-error" @endif
                                        placeholder="{{ __('games.final_verdict_placeholder') }}"
                                        class="w-full min-h-[42px] rounded-xl border border-border bg-bg px-3.5 py-2 text-sm text-text focus:border-game focus-visible:ring-2 focus-visible:ring-game"
                                    >
                                </label>

                                @if ($verdictError)
                                    <p id="verdict-error" role="alert" class="text-xs font-semibold text-danger">{{ $verdictError }}</p>
                                @endif

                                <button type="submit"
                                        wire:loading.attr="disabled"
                                        class="min-h-[42px] rounded-xl bg-game px-4 py-2 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-60 transition-opacity duration-150 cursor-pointer">
                                    <span wire:loading.remove wire:target="submitFinalVerdict">{{ __('games.submit_verdict') }}</span>
                                    <span wire:loading wire:target="submitFinalVerdict">{{ __('games.verifying_verdict') }}</span>
                                </button>
                            </form>
                        @endif
                    @endif
                </div>

                {{-- Tab 2: Evidence Board & Interactive Suspect Pinboard --}}
                <div x-show="dossierTab === 'evidence'" x-cloak class="p-5 space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-display text-sm font-bold text-text">{{ __('games.clue_notebook') }}</h2>
                            <span class="rounded-full bg-success/15 px-2.5 py-0.5 font-mono text-xs font-bold text-success tabular-nums">{{ count($unlockedClues) }}/{{ $totalSteps }}</span>
                        </div>

                        @if (empty($unlockedClues))
                            <p class="text-xs text-text-muted leading-relaxed">{{ __('games.no_clues_yet') }}</p>
                        @endif

                        <ul class="space-y-2.5">
                            @foreach ($unlockedClues as $clue)
                                <li class="rounded-xl border border-success/35 bg-success/[0.06] px-4 py-3 text-xs text-text space-y-1">
                                    <span class="inline-flex items-center gap-1.5 font-mono font-bold text-success">
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ __('games.clue_unlocked', ['num' => $clue['order']]) }}
                                    </span>
                                    <p class="leading-relaxed">{!! $clue['narrativeHtml'] !!}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if (! empty($suspects))
                        <div class="border-t border-border pt-4 space-y-3">
                            <div>
                                <h3 class="font-display text-sm font-bold text-text">{{ __('games.suspect_pinboard') }}</h3>
                                <p class="text-xs text-text-muted">{{ __('games.suspect_hint') }}</p>
                            </div>
                            <div class="space-y-2">
                                @foreach ($suspects as $person)
                                    @php $pName = $person['name']; @endphp
                                    <div class="rounded-xl border bg-bg p-3 flex flex-wrap items-center justify-between gap-2 transition-colors"
                                         :class="(suspectMarks[@js($pName)] || 'neutral') === 'prime' ? 'border-danger/60 bg-danger/[0.05]' : ((suspectMarks[@js($pName)] || 'neutral') === 'cleared' ? 'border-border/60 opacity-65' : 'border-border')">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-text truncate">{{ $pName }}</p>
                                            @if ($person['meta'] !== '')
                                                <p class="text-xs text-text-muted truncate">{{ $person['meta'] }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button"
                                                    x-on:click="cycleSuspect(@js($pName))"
                                                    class="rounded-lg border px-2.5 py-1 text-xs font-semibold cursor-pointer transition-colors"
                                                    :class="(suspectMarks[@js($pName)] || 'neutral') === 'prime' ? 'border-danger/45 bg-danger/12 text-danger' : ((suspectMarks[@js($pName)] || 'neutral') === 'cleared' ? 'border-success/40 bg-success/10 text-success' : 'border-border bg-surface text-text-muted hover:text-text')"
                                                    x-text="(suspectMarks[@js($pName)] || 'neutral') === 'prime' ? @js(__('games.suspect_prime')) : ((suspectMarks[@js($pName)] || 'neutral') === 'cleared' ? @js(__('games.suspect_cleared')) : @js(__('games.suspect_neutral')))"></button>
                                            @if ($activeStep && $activeStep->expected_answer_text !== null && ! $caseClosed)
                                                <button type="button"
                                                        x-on:click="nominateSuspect(@js($pName))"
                                                        class="rounded-lg bg-game/12 border border-game/35 px-2.5 py-1 text-xs font-semibold text-game hover:bg-game hover:text-on-primary transition-colors cursor-pointer">
                                                    {{ __('games.nominate_suspect') }}
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Tab 3: Interactive Live SVG ERD Schema Map --}}
                <div x-show="dossierTab === 'schema'" x-cloak class="p-5 space-y-3">
                    <div>
                        <h2 class="font-display text-sm font-bold text-text">{{ __('playground.erd_heading') }}</h2>
                        <p class="text-xs text-text-muted">{{ __('playground.erd_hint') }}</p>
                    </div>

                    <svg viewBox="0 0 560 {{ $erdHeight }}" class="w-full h-auto select-none" role="img" aria-label="{{ __('playground.erd_heading') }}">
                        <defs>
                            <marker id="detective-erd-arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-border)" />
                            </marker>
                            <marker id="detective-erd-arrow-active" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-game)" />
                            </marker>
                        </defs>

                        @foreach ($erdEdges as $edge)
                            @php
                                $fromT = $edge['fromTable'];
                                $toT = $edge['toTable'];
                            @endphp
                            <g class="svg-erd-edge cursor-pointer"
                               role="button"
                               tabindex="0"
                               aria-label="{{ __('playground.erd_join_label', ['from' => $fromT, 'to' => $toT]) }}"
                               x-on:click="$dispatch('load-and-run-sql', { sql: @js($edge['joinSql']) }); mobileGameTab = 'console';">
                                <path d="{{ $edge['path'] }}"
                                      fill="none"
                                      stroke-width="2"
                                      :stroke="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-game)' : 'var(--color-border)'"
                                      :marker-end="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'url(#detective-erd-arrow-active)' : 'url(#detective-erd-arrow)'"
                                      :class="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'svg-pipe-flow-slow' : ''" />
                                <rect x="{{ $edge['midX'] - 20 }}" y="{{ $edge['midY'] - 10 }}" width="40" height="20" rx="6"
                                      fill="var(--color-surface)"
                                      :stroke="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-game)' : 'var(--color-border)'"
                                      stroke-width="1.2" />
                                <text x="{{ $edge['midX'] }}" y="{{ $edge['midY'] + 3.5 }}" text-anchor="middle" font-size="9.5" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                                      :fill="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-game)' : 'var(--color-text-muted)'" translate="no">JOIN</text>
                            </g>
                        @endforeach

                        @foreach ($erdNodes as $node)
                            @php
                                $tbl = $node['table'];
                                $previewSql = "SELECT * FROM {$tbl} LIMIT 10;\n";
                            @endphp
                            <g class="svg-erd-node cursor-pointer"
                               role="button"
                               tabindex="0"
                               aria-label="{{ $tbl }}"
                               x-on:click="$dispatch('load-and-run-sql', { sql: @js($previewSql) }); mobileGameTab = 'console';">
                                <rect x="{{ $node['x'] }}" y="{{ $node['y'] }}" width="{{ $node['w'] }}" height="{{ $node['h'] }}" rx="12"
                                      :fill="activeTables.includes(@js($tbl)) ? 'color-mix(in srgb, var(--color-game) 10%, var(--color-bg))' : 'var(--color-bg)'"
                                      :stroke="activeTables.includes(@js($tbl)) ? 'var(--color-game)' : 'var(--color-border)'"
                                      :stroke-width="activeTables.includes(@js($tbl)) ? '2.2' : '1.4'" />
                                <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 22 }}" text-anchor="middle" font-size="11.5" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace"
                                      :fill="activeTables.includes(@js($tbl)) ? 'var(--color-game)' : 'var(--color-text)'" translate="no">{{ \Illuminate\Support\Str::limit($tbl, 15, '...') }}</text>
                                <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 40 }}" text-anchor="middle" font-size="9.5"
                                      fill="var(--color-text-muted)" translate="no">{{ $node['colCount'] }} cols</text>
                            </g>
                        @endforeach
                    </svg>
                </div>
            </div>
        </div>

        {{-- Right Pane: Zero-Reboot Browser SQL Investigation Workbench --}}
        <div class="lg:col-span-7 lg:sticky lg:top-[4.5rem]"
             :class="mobileGameTab === 'console' ? 'block tab-panel-enter' : 'hidden lg:block'"
             wire:key="detective-case-{{ $case->id }}">
            <div
                x-data="kyuelkuestPlayground({
                    locale: @js(app()->getLocale()),
                    setupSql: @js($case->dataset->setup_sql),
                    starterSql: @js($starterSql),
                    schemaTables: @js($schemaTables),
                    exercise: @js($activeStep && $activeStep->reference_solution_sql ? [
                        'referenceSql' => $activeStep->reference_solution_sql,
                        'checkType' => 'select_result',
                        'verifyQuerySql' => $activeStep->verify_query_sql,
                        'orderSensitive' => (bool) $activeStep->order_sensitive,
                        'strictColumnNames' => false,
                    ] : null),
                    hints: @js($activeHints),
                    onPassWireMethod: 'completeCurrentStep',
                    labels: {
                        resetDone: @js(__('playground.reset_done')),
                        insertedToast: @js(__('playground.inserted_toast')),
                    },
                })"
                x-on:detective-step-changed.window="switchExercise($event.detail)"
                x-on:insert-sql-token.window="insertSnippet($event.detail?.token || '', $event.detail?.token || null)"
                x-on:load-and-run-sql.window="loadAndRun($event.detail?.sql || '')"
                class="rounded-2xl border border-border bg-surface overflow-hidden flex flex-col shadow-sm"
            >
                {{-- Toolbar --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated px-3.5 py-2.5">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-bg px-2.5 py-1 font-mono text-xs font-semibold text-text" translate="no">
                            <svg class="h-3.5 w-3.5 text-game shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                            case_{{ $caseNum }}.sql
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-bg px-2.5 py-0.5 font-mono text-xs"
                              role="status"
                              aria-live="polite"
                              :class="ready ? 'text-success' : 'text-text-muted'">
                            <span class="h-1.5 w-1.5 rounded-full" :class="ready ? 'bg-success' : 'bg-warning'" aria-hidden="true"></span>
                            <span x-text="ready ? @js(__('playground.ready')) : @js(__('playground.booting'))"></span>
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button"
                                x-on:click="showClauses = !showClauses"
                                :aria-expanded="showClauses.toString()"
                                class="inline-flex min-h-[36px] items-center gap-1 rounded-xl border px-2.5 py-1 text-xs font-semibold transition-colors duration-150 cursor-pointer"
                                :class="showClauses ? 'border-game bg-game/12 text-game' : 'border-border bg-bg text-text-muted hover:text-text'">
                            <span>{{ __('playground.clauses_toggle') }}</span>
                        </button>

                        <button type="button"
                                x-on:click="formatSql()"
                                class="inline-flex min-h-[36px] items-center gap-1 rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-secondary hover:text-secondary transition-colors duration-150 cursor-pointer">
                            <span>{{ __('playground.format_sql') }}</span>
                        </button>

                        <div class="relative" x-on:click.outside="showHistory = false">
                            <button type="button"
                                    x-on:click="showHistory = !showHistory"
                                    :aria-expanded="showHistory.toString()"
                                    class="inline-flex min-h-[36px] items-center gap-1 rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-game hover:text-text transition-colors duration-150 cursor-pointer">
                                <span>{{ __('playground.history_label') }}</span>
                                <span x-show="queryHistory.length > 0" class="rounded bg-surface-elevated px-1 font-mono text-xs tabular-nums" x-text="queryHistory.length"></span>
                            </button>
                            <div x-show="showHistory"
                                 x-cloak
                                 class="absolute right-0 top-full mt-1.5 z-30 w-72 rounded-xl border border-border bg-bg p-2 shadow-xl space-y-1">
                                <template x-if="queryHistory.length === 0">
                                    <p class="px-2 py-2 text-xs text-text-muted">{{ __('playground.history_empty') }}</p>
                                </template>
                                <template x-for="(item, hIdx) in queryHistory" :key="hIdx">
                                    <button type="button"
                                            x-on:click="useHistoryQuery(item)"
                                            class="w-full text-left rounded-lg px-2.5 py-2 font-mono text-xs text-text hover:bg-surface truncate transition-colors cursor-pointer"
                                            translate="no"
                                            x-text="item"></button>
                                </template>
                            </div>
                        </div>

                        <button type="button"
                                x-on:click="resetDatabase()"
                                :disabled="!ready || running"
                                title="{{ __('playground.reset_db') }}"
                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text hover:border-game disabled:opacity-50 transition-colors duration-150 cursor-pointer">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                            <span class="hidden xl:inline">{{ __('playground.reset_db') }}</span>
                        </button>

                        <button type="button"
                                x-on:click="runQuery()"
                                :disabled="!ready || running"
                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 disabled:opacity-50 transition-[transform,background-color] duration-150 cursor-pointer">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            <span x-text="running ? @js(__('playground.running')) : @js(__('playground.run_query'))"></span>
                        </button>

                        <button type="button"
                                x-show="exercise && !isClosed"
                                x-on:click="checkAnswer()"
                                :disabled="!ready || running || checking"
                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl bg-game px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-50 transition-opacity duration-150 cursor-pointer">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <span x-text="checking ? @js(__('playground.checking')) : @js(__('games.verify_clue'))"></span>
                        </button>
                    </div>
                </div>

                {{-- Toggleable SQL Clause Helper Strip --}}
                <div x-show="showClauses" x-cloak class="flex flex-wrap items-center gap-1.5 border-b border-border bg-surface px-3.5 py-2" translate="no">
                    @foreach (['SELECT ', 'FROM ', 'WHERE ', 'INNER JOIN ', 'GROUP BY ', 'HAVING ', 'ORDER BY ', 'LIMIT '] as $clause)
                        <button type="button"
                                x-on:click="insertSnippet(@js($clause))"
                                class="rounded-md border border-border bg-bg px-2 py-0.5 font-mono text-xs font-semibold text-game hover:border-game transition-colors duration-100 cursor-pointer">
                            {{ trim($clause) }}
                        </button>
                    @endforeach
                </div>

                <div wire:ignore x-ref="editorHost" class="sql-editor-host border-b border-border bg-bg"></div>

                <div class="playground-beam-track" aria-hidden="true">
                    <div class="playground-beam-bar" :class="isBeaming ? 'is-active' : ''"></div>
                </div>

                {{-- Live Interactive SVG Query Execution Pipeline --}}
                <div class="border-b border-border bg-surface/70 px-3.5 py-2 space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-text-muted">{{ __('playground.pipeline_label') }}</span>
                        <span class="font-medium transition-colors duration-150"
                              :class="pipelineStageTip ? 'text-game' : 'text-text-muted'"
                              x-text="pipelineStageTip ? ({
                                  from: @js(__('playground.stage_tip_from')),
                                  join: @js(__('playground.stage_tip_join')),
                                  where: @js(__('playground.stage_tip_where')),
                                  group: @js(__('playground.stage_tip_group')),
                                  select: @js(__('playground.stage_tip_select')),
                                  output: @js(__('playground.stage_tip_output'))
                              }[pipelineStageTip] || @js(__('playground.pipeline_ready'))) : @js(__('playground.pipeline_ready'))"></span>
                    </div>

                    <svg viewBox="0 0 760 66" class="w-full h-[54px] select-none overflow-visible" role="group" aria-label="{{ __('playground.pipeline_label') }}">
                        <defs>
                            <marker id="det-pipe-arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-border)" />
                            </marker>
                            <marker id="det-pipe-arrow-active" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-game)" />
                            </marker>
                        </defs>

                        <path d="M 110 33 L 136 33" fill="none" stroke-width="2"
                              :stroke="(pipelineState === 'running' || activeClauses.join) ? 'var(--color-game)' : 'var(--color-border)'"
                              :marker-end="(pipelineState === 'running' || activeClauses.join) ? 'url(#det-pipe-arrow-active)' : 'url(#det-pipe-arrow)'"
                              :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.from ? 'svg-pipe-flow-slow' : '')" />
                        <path d="M 234 33 L 260 33" fill="none" stroke-width="2"
                              :stroke="(pipelineState === 'running' || activeClauses.where) ? 'var(--color-game)' : 'var(--color-border)'"
                              :marker-end="(pipelineState === 'running' || activeClauses.where) ? 'url(#det-pipe-arrow-active)' : 'url(#det-pipe-arrow)'"
                              :class="pipelineState === 'running' ? 'svg-pipe-flow' : ((activeClauses.join || activeClauses.where) ? 'svg-pipe-flow-slow' : '')" />
                        <path d="M 358 33 L 384 33" fill="none" stroke-width="2"
                              :stroke="(pipelineState === 'running' || activeClauses.group) ? 'var(--color-game)' : 'var(--color-border)'"
                              :marker-end="(pipelineState === 'running' || activeClauses.group) ? 'url(#det-pipe-arrow-active)' : 'url(#det-pipe-arrow)'"
                              :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.group ? 'svg-pipe-flow-slow' : '')" />
                        <path d="M 482 33 L 508 33" fill="none" stroke-width="2"
                              :stroke="(pipelineState === 'running' || activeClauses.select) ? 'var(--color-game)' : 'var(--color-border)'"
                              :marker-end="(pipelineState === 'running' || activeClauses.select) ? 'url(#det-pipe-arrow-active)' : 'url(#det-pipe-arrow)'"
                              :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.select ? 'svg-pipe-flow-slow' : '')" />
                        <path d="M 606 33 L 632 33" fill="none" stroke-width="2"
                              :stroke="(pipelineState === 'running' || pipelineState === 'success') ? 'var(--color-game)' : 'var(--color-border)'"
                              :marker-end="(pipelineState === 'running' || pipelineState === 'success') ? 'url(#det-pipe-arrow-active)' : 'url(#det-pipe-arrow)'"
                              :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.output ? 'svg-pipe-flow-slow' : '')" />

                        <template x-if="pipelineState === 'running'">
                            <g aria-hidden="true">
                                <circle r="4" fill="var(--color-xp)">
                                    <animateMotion dur="0.8s" repeatCount="indefinite" path="M 60 33 L 688 33" />
                                </circle>
                                <circle r="3.5" fill="var(--color-game)">
                                    <animateMotion dur="0.8s" begin="0.4s" repeatCount="indefinite" path="M 60 33 L 688 33" />
                                </circle>
                            </g>
                        </template>

                        @foreach ([
                            ['key' => 'from', 'label' => 'FROM', 'x' => 12, 'cx' => 61, 'sub' => "referencedTables[0] ? referencedTables[0].slice(0, 12) : 'source'"],
                            ['key' => 'join', 'label' => 'JOIN', 'x' => 136, 'cx' => 185, 'sub' => "activeClauses.join ? (referencedTables.length + ' tbl') : '—'"],
                            ['key' => 'where', 'label' => 'WHERE', 'x' => 260, 'cx' => 309, 'sub' => "activeClauses.where ? 'filter' : 'all rows'"],
                            ['key' => 'group', 'label' => 'GROUP', 'x' => 384, 'cx' => 433, 'sub' => "activeClauses.group ? 'bucket' : '—'"],
                            ['key' => 'select', 'label' => 'SELECT', 'x' => 508, 'cx' => 557, 'sub' => "columns.length > 0 ? (columns.length + ' cols') : 'project'"],
                        ] as $st)
                            <g class="cursor-pointer"
                               :class="pipelineState === 'success' && activeClauses.{{ $st['key'] }} ? 'svg-node-pop' : ''"
                               role="button"
                               tabindex="0"
                               aria-label="{{ $st['label'] }}"
                               x-on:click="selectPipelineStage('{{ $st['key'] }}')">
                                <rect x="{{ $st['x'] }}" y="11" width="98" height="44" rx="11"
                                      :fill="activeClauses.{{ $st['key'] }} ? 'var(--color-surface-elevated)' : 'var(--color-bg)'"
                                      :stroke="pipelineStageTip === '{{ $st['key'] }}' ? 'var(--color-secondary)' : (activeClauses.{{ $st['key'] }} ? 'var(--color-game)' : 'var(--color-border)')"
                                      :stroke-width="pipelineStageTip === '{{ $st['key'] }}' || activeClauses.{{ $st['key'] }} ? '2' : '1.4'" />
                                <text x="{{ $st['cx'] }}" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                                      :fill="activeClauses.{{ $st['key'] }} ? 'var(--color-game)' : 'var(--color-text-muted)'" translate="no">{{ $st['label'] }}</text>
                                <text x="{{ $st['cx'] }}" y="45" text-anchor="middle" font-size="10"
                                      :fill="activeClauses.{{ $st['key'] }} ? 'var(--color-text)' : 'var(--color-text-muted)'"
                                      x-text="{{ $st['sub'] }}"></text>
                            </g>
                        @endforeach

                        <g class="cursor-pointer"
                           :class="pipelineState === 'success' ? 'svg-node-pop' : ''"
                           role="button"
                           tabindex="0"
                           aria-label="OUTPUT"
                           x-on:click="selectPipelineStage('output')">
                            <rect x="632" y="11" width="116" height="44" rx="11"
                                  :fill="pipelineState === 'error' ? 'color-mix(in srgb, var(--color-danger) 12%, var(--color-bg))' : (pipelineState === 'success' ? 'color-mix(in srgb, var(--color-success) 12%, var(--color-bg))' : 'var(--color-bg)')"
                                  :stroke="pipelineState === 'error' ? 'var(--color-danger)' : (pipelineState === 'success' ? 'var(--color-success)' : (pipelineStageTip === 'output' ? 'var(--color-secondary)' : 'var(--color-border)'))"
                                  :stroke-width="pipelineState !== 'idle' || pipelineStageTip === 'output' ? '2' : '1.4'" />
                            <text x="690" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                                  :fill="pipelineState === 'error' ? 'var(--color-danger)' : (pipelineState === 'success' ? 'var(--color-success)' : 'var(--color-text-muted)')" translate="no">OUTPUT</text>
                            <text x="690" y="45" text-anchor="middle" font-size="10" font-weight="600"
                                  :fill="pipelineState === 'error' ? 'var(--color-danger)' : (pipelineState === 'success' ? 'var(--color-success)' : 'var(--color-text-muted)')"
                                  x-text="pipelineState === 'error' ? 'error' : (pipelineState === 'running' ? 'running...' : (durationMs !== null ? (rows.length + ' rows') : 'ready'))"></text>
                        </g>
                    </svg>
                </div>

                {{-- Progressive Hints --}}
                <template x-if="hints.length > 0">
                    <div class="border-b border-border bg-surface px-4 py-2.5 space-y-2" aria-live="polite">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold uppercase text-text-muted tabular-nums">
                                {{ __('playground.hints_label') }} (<span x-text="revealedHints"></span>/<span x-text="hints.length"></span>)
                            </span>
                            <button type="button"
                                    x-show="revealedHints < hints.length"
                                    x-on:click="revealNextHint()"
                                    class="min-h-[32px] rounded-lg border border-warning/40 bg-bg px-2.5 py-1 text-xs font-semibold text-warning hover:border-warning transition-colors duration-150 cursor-pointer"
                                    x-text="@js(__('playground.show_hint', ['num' => '__N__'])).replace('__N__', revealedHints + 1)"></button>
                        </div>
                        <template x-for="(hintText, hIdx) in hints.slice(0, revealedHints)" :key="hIdx">
                            <div class="rounded-xl border border-warning/35 bg-warning/[0.06] px-3.5 py-2.5 text-xs text-text leading-relaxed" x-text="hintText"></div>
                        </template>
                    </div>
                </template>

                {{-- Output / Schema / Expected Tabs --}}
                <div class="flex items-center justify-between gap-2 border-b border-border bg-surface-elevated px-4">
                    <div class="flex items-center gap-5" role="tablist" aria-label="{{ __('playground.results_tabs_label') }}">
                        <button type="button"
                                role="tab"
                                :aria-selected="(activeTab === 'output').toString()"
                                x-on:click="activeTab = 'output'"
                                class="min-h-[42px] py-2.5 text-xs font-semibold border-b-2 transition-colors duration-150 cursor-pointer"
                                :class="activeTab === 'output' ? 'border-game text-game' : 'border-transparent text-text-muted hover:text-text'">
                            {{ __('playground.tab_output') }}
                            <span x-show="columns.length > 0" class="ml-1 rounded bg-bg px-1.5 py-0.5 font-mono text-xs text-text-muted tabular-nums" x-text="rows.length"></span>
                        </button>
                        <button type="button"
                                role="tab"
                                :aria-selected="(activeTab === 'schema').toString()"
                                x-on:click="activeTab = 'schema'"
                                class="min-h-[42px] py-2.5 text-xs font-semibold border-b-2 transition-colors duration-150 cursor-pointer tabular-nums"
                                :class="activeTab === 'schema' ? 'border-game text-game' : 'border-transparent text-text-muted hover:text-text'">
                            {{ __('playground.tab_schema') }}
                            <span class="ml-1 rounded bg-bg px-1.5 py-0.5 font-mono text-xs text-text-muted" x-text="schemaTables.length">{{ count($schemaTables) }}</span>
                        </button>
                        <button type="button"
                                role="tab"
                                :aria-selected="(activeTab === 'expected').toString()"
                                x-show="expectedColumns.length > 0"
                                x-on:click="activeTab = 'expected'"
                                class="min-h-[42px] py-2.5 text-xs font-semibold border-b-2 transition-colors duration-150 cursor-pointer"
                                :class="activeTab === 'expected' ? 'border-game text-game' : 'border-transparent text-text-muted hover:text-text'">
                            {{ __('playground.tab_expected') }}
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <span x-show="insertedNotice" x-cloak class="rounded-md bg-game/15 px-2 py-0.5 font-mono text-xs font-semibold text-game" x-text="insertedNotice"></span>
                        <span x-show="durationMs !== null" class="rounded-md bg-bg px-2 py-0.5 font-mono text-xs font-semibold text-game tabular-nums" x-text="durationMs + ' ms'"></span>
                    </div>
                </div>

                <div x-show="activeTab === 'output'" aria-live="polite" class="tab-panel-enter p-4 min-h-[210px] max-h-[min(450px,52vh)] overflow-auto bg-bg space-y-3">
                    <template x-if="graderMessage">
                        <div class="rounded-xl border p-3.5 space-y-2"
                             :class="graderPassed ? 'border-success/40 bg-success/[0.07] celebrate' : 'border-danger/40 bg-danger/[0.07]'">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-bold" :class="graderPassed ? 'text-success' : 'text-danger'" x-text="graderMessage"></p>
                                <template x-if="!graderPassed && expectedColumns.length > 0">
                                    <button type="button"
                                            x-on:click="showCompare = !showCompare"
                                            class="rounded-lg border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text hover:border-game cursor-pointer"
                                            x-text="showCompare ? @js(__('playground.hide_compare')) : @js(__('playground.compare_expected'))"></button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <template x-if="showCompare && graderPassed === false && expectedColumns.length > 0">
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-3 rounded-xl border border-border bg-surface p-3">
                            <div class="space-y-1.5 min-w-0">
                                <span class="text-xs font-bold text-danger">{{ __('playground.your_output') }}</span>
                                <div class="overflow-x-auto rounded-lg border border-border bg-bg max-h-40">
                                    <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                                        <thead class="bg-surface-elevated border-b border-border text-text-muted">
                                            <tr>
                                                <template x-for="col in columns" :key="'dc-y-' + col">
                                                    <th class="px-2 py-1 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border">
                                            <template x-for="(row, rIdx) in rows.slice(0, 6)" :key="'dc-yr-' + rIdx">
                                                <tr>
                                                    <template x-for="(cell, cIdx) in row" :key="'dc-yc-' + cIdx">
                                                        <td class="px-2 py-1 whitespace-nowrap text-text" translate="no" x-text="cell === null ? 'NULL' : cell"></td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="space-y-1.5 min-w-0">
                                <span class="text-xs font-bold text-success">{{ __('playground.tab_expected') }}</span>
                                <div class="overflow-x-auto rounded-lg border border-border bg-bg max-h-40">
                                    <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                                        <thead class="bg-surface-elevated border-b border-border text-text-muted">
                                            <tr>
                                                <template x-for="col in expectedColumns" :key="'dc-e-' + col">
                                                    <th class="px-2 py-1 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border">
                                            <template x-for="(row, rIdx) in expectedRows.slice(0, 6)" :key="'dc-er-' + rIdx">
                                                <tr>
                                                    <template x-for="(cell, cIdx) in row" :key="'dc-ec-' + cIdx">
                                                        <td class="px-2 py-1 whitespace-nowrap text-text" translate="no" x-text="cell === null ? 'NULL' : cell"></td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-if="statusBanner">
                        <div class="rounded-xl border border-secondary/35 bg-secondary/[0.07] px-3.5 py-2.5 text-xs font-medium text-text" x-text="statusBanner"></div>
                    </template>

                    <template x-if="errorRaw">
                        <div class="space-y-2">
                            <div class="rounded-xl border border-danger/35 bg-danger/[0.07] p-3 font-mono text-xs text-danger" translate="no" x-text="errorRaw"></div>
                            <div class="rounded-xl border border-warning/35 bg-warning/[0.07] p-3 text-xs text-text leading-relaxed" x-text="errorHint"></div>
                        </div>
                    </template>

                    <template x-if="!errorRaw && columns.length > 0">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <input type="search"
                                       x-model="resultFilter"
                                       placeholder="{{ __('playground.filter_results') }}"
                                       aria-label="{{ __('playground.filter_results') }}"
                                       class="w-full sm:max-w-xs min-h-[32px] rounded-lg border border-border bg-surface px-2.5 py-1 text-xs text-text placeholder:text-text-muted focus:border-game focus:outline-none" />
                                <span class="font-mono text-xs text-text-muted tabular-nums"
                                      x-text="@js(__('playground.showing_rows', ['shown' => '__S__', 'total' => '__T__'])).replace('__S__', displayedRows.length).replace('__T__', rows.length)"></span>
                            </div>

                            <div class="overflow-auto max-h-[min(340px,40vh)] rounded-xl border border-border">
                                <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                                    <thead class="sticky top-0 z-10 bg-surface-elevated border-b border-border text-text-muted">
                                        <tr>
                                            <th class="w-10 px-3 py-2 font-semibold text-right border-r border-border">#</th>
                                            <template x-for="(col, colIdx) in columns" :key="col">
                                                <th class="px-3 py-2 font-semibold whitespace-nowrap" translate="no">
                                                    <button type="button"
                                                            x-on:click="toggleSort(colIdx)"
                                                            class="inline-flex items-center gap-1 hover:text-text cursor-pointer">
                                                        <span x-text="col"></span>
                                                        <span class="text-xs opacity-70" x-text="sortCol === colIdx ? (sortDir === 'asc' ? '▲' : '▼') : '↕'"></span>
                                                    </button>
                                                </th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-border">
                                        <template x-for="(row, rIdx) in displayedRows" :key="resultRev + '-' + row._idx">
                                            <tr class="pg-row-reveal odd:bg-surface/45 even:bg-bg hover:bg-game/[0.06] transition-colors duration-100"
                                                :style="'--row-i:' + Math.min(rIdx, 14)">
                                                <td class="px-3 py-2 text-right text-text-muted border-r border-border select-none" x-text="row._idx + 1"></td>
                                                <template x-for="(cell, cIdx) in row.cells" :key="cIdx">
                                                    <td class="group/cell px-3 py-2 whitespace-nowrap text-text cursor-pointer"
                                                        x-on:click="copyCell(cell, resultRev + '-' + row._idx + '-' + cIdx)"
                                                        translate="no">
                                                        <div class="inline-flex items-center gap-2">
                                                            <template x-if="copiedCellKey === (resultRev + '-' + row._idx + '-' + cIdx)">
                                                                <span class="rounded bg-success/15 px-1.5 py-0.5 font-sans text-xs font-semibold text-success">{{ __('playground.copied') }}</span>
                                                            </template>
                                                            <template x-if="copiedCellKey !== (resultRev + '-' + row._idx + '-' + cIdx) && cell === null">
                                                                <span class="rounded border border-border/60 bg-surface-elevated px-1.5 py-0.5 italic text-xs font-semibold text-xp">NULL</span>
                                                            </template>
                                                            <template x-if="copiedCellKey !== (resultRev + '-' + row._idx + '-' + cIdx) && cell !== null">
                                                                <span x-text="cell"></span>
                                                            </template>
                                                            @if ($activeStep && $activeStep->expected_answer_text !== null && ! $caseClosed)
                                                                <template x-if="typeof cell === 'string' && cell.trim().includes(' ')">
                                                                    <button type="button"
                                                                            x-on:click.stop="$dispatch('set-verdict-name', { name: cell })"
                                                                            class="opacity-0 group-hover/cell:opacity-100 focus:opacity-100 rounded border border-game/40 bg-game/12 px-1.5 py-0.5 font-sans text-xs font-semibold text-game hover:bg-game hover:text-on-primary transition-all cursor-pointer">
                                                                        {{ __('games.send_to_verdict') }}
                                                                    </button>
                                                                </template>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </template>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>

                    <template x-if="!errorRaw && columns.length === 0 && durationMs !== null">
                        <p class="text-xs font-mono font-semibold text-success tabular-nums"
                           x-text="affectedRows > 0 ? @js(__('playground.dml_ok', ['count' => '__N__'])).replace('__N__', affectedRows) : @js(__('playground.no_rows'))"></p>
                    </template>

                    <template x-if="!errorRaw && columns.length === 0 && durationMs === null && !statusBanner">
                        <div class="flex flex-col items-center justify-center text-center rounded-xl border border-border/75 bg-surface/40 px-6 py-7 gap-3">
                            <svg viewBox="0 0 128 84" class="h-20 w-32 select-none" aria-hidden="true">
                                <path d="M 16 42 C 30 22, 42 22, 52 42" fill="none" stroke="var(--color-border)" stroke-width="1.6" class="svg-pipe-flow-slow" />
                                <path d="M 76 42 C 86 22, 98 22, 112 42" fill="none" stroke="var(--color-border)" stroke-width="1.6" class="svg-pipe-flow-slow" />
                                <circle cx="16" cy="42" r="5" fill="var(--color-surface)" stroke="var(--color-game)" stroke-width="1.6" />
                                <circle cx="112" cy="42" r="5" fill="var(--color-surface)" stroke="var(--color-secondary)" stroke-width="1.6" />
                                <circle cx="64" cy="42" r="28" fill="none"
                                        :stroke="ready ? 'var(--color-game)' : 'var(--color-secondary)'"
                                        stroke-width="1.8"
                                        stroke-dasharray="6 5"
                                        :class="ready ? 'opacity-65' : 'svg-engine-orbit'" />
                                <circle cx="64" cy="42" r="20" fill="var(--color-surface)" stroke="var(--color-border)" stroke-width="1.5" />
                                <polygon points="64,28 76,35 76,49 64,56 52,49 52,35" fill="color-mix(in srgb, var(--color-game) 16%, transparent)" stroke="var(--color-game)" stroke-width="1.7" />
                                <text x="64" y="45" text-anchor="middle" font-size="9" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace" fill="var(--color-text)" translate="no">PG17</text>
                            </svg>
                            <p class="text-xs text-text-muted max-w-[44ch] leading-relaxed" x-text="ready ? @js(__('playground.empty_prompt')) : @js(__('playground.booting_banner'))"></p>
                            <button type="button"
                                    x-on:click="runQuery()"
                                    :disabled="!ready || running"
                                    class="inline-flex min-h-[38px] items-center gap-2 rounded-xl border border-game bg-game px-4 py-1.5 text-xs font-bold text-on-primary disabled:opacity-50 cursor-pointer">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                <span>{{ __('playground.run_starter_query') }}</span>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Interactive Click-to-Insert Schema Explorer Tab --}}
                <div x-show="activeTab === 'schema'" class="tab-panel-enter p-4 bg-bg space-y-3">
                    <p class="text-xs text-text-muted">{{ __('playground.click_to_insert') }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <template x-for="table in schemaTables" :key="table.table">
                            <div class="rounded-xl border border-border bg-surface overflow-hidden">
                                <div class="flex items-center justify-between gap-2 border-b border-border bg-game/[0.08] px-3.5 py-2.5">
                                    <button type="button"
                                            x-on:click="insertSnippet(table.table, table.table)"
                                            class="font-mono text-xs font-bold text-game hover:underline truncate cursor-pointer"
                                            translate="no"
                                            x-text="table.table"></button>
                                    <button type="button"
                                            x-on:click="loadAndRun('SELECT * FROM ' + table.table + ' LIMIT 10;')"
                                            class="shrink-0 rounded-lg border border-game/30 bg-bg px-2.5 py-1 font-mono text-xs font-bold text-game hover:bg-game hover:text-on-primary transition-colors duration-150 cursor-pointer">
                                        {{ __('playground.preview_table') }}
                                    </button>
                                </div>
                                <ul class="divide-y divide-border/60 px-3.5 py-1 font-mono text-xs text-text-muted">
                                    <template x-for="col in (table.columns || [])" :key="table.table + '-' + col.name">
                                        <li class="flex items-center justify-between gap-2 py-1.5">
                                            <button type="button"
                                                    x-on:click="insertSnippet(col.name, col.name)"
                                                    class="text-text hover:text-game truncate text-left cursor-pointer"
                                                    translate="no">
                                                <span x-text="col.name"></span>
                                                <template x-if="col.key">
                                                    <span class="ml-1 rounded bg-xp/15 px-1.5 py-0.5 text-xs text-xp font-bold" x-text="col.key"></span>
                                                </template>
                                            </button>
                                            <span class="shrink-0 text-xs uppercase text-text-muted" translate="no" x-text="col.type"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Expected Output Tab --}}
                <div x-show="activeTab === 'expected'" class="tab-panel-enter p-4 bg-bg overflow-auto max-h-[min(420px,50vh)]">
                    <template x-if="expectedColumns.length > 0">
                        <div class="overflow-x-auto rounded-xl border border-border">
                            <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                                <thead class="sticky top-0 z-10 bg-surface-elevated border-b border-border text-text-muted">
                                    <tr>
                                        <th class="w-10 px-3 py-2 font-semibold text-right border-r border-border">#</th>
                                        <template x-for="col in expectedColumns" :key="'exp-' + col">
                                            <th class="px-3 py-2 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <template x-for="(row, rIdx) in expectedRows" :key="'exr-' + rIdx">
                                        <tr class="odd:bg-surface/45 even:bg-bg hover:bg-surface">
                                            <td class="px-3 py-2 text-right text-text-muted border-r border-border select-none" x-text="rIdx + 1"></td>
                                            <template x-for="(cell, cIdx) in row" :key="'exc-' + cIdx">
                                                <td class="px-3 py-2 whitespace-nowrap text-text" translate="no" x-text="cell === null ? 'NULL' : cell"></td>
                                            </template>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
