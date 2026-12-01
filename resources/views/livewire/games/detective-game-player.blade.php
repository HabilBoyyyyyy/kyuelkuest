@php
    $caseNum = str_pad((string) ($case->id ?? 1), 2, '0', STR_PAD_LEFT);
@endphp

<div class="space-y-6" x-data="{ mobileGameTab: 'briefing' }">
    {{-- Cobalt Investigation Dossier Header --}}
    <header class="relative overflow-hidden rounded-2xl border border-game/40 bg-surface px-5 py-5">
        <div class="pointer-events-none absolute inset-0 app-detective-glow" aria-hidden="true"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('games.index') }}"
                       class="inline-flex min-h-[32px] items-center gap-1.5 text-xs font-semibold text-text-muted hover:text-game transition-colors duration-150">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        <span>{{ __('games.back_to_games') }}</span>
                    </a>
                    <span class="rounded-md border border-game/30 bg-game/15 px-2.5 py-0.5 font-mono text-xs font-bold text-game uppercase">
                        {{ __('games.dossier_case_label', ['num' => $caseNum]) }}
                    </span>
                    <span class="-rotate-2 inline-flex items-center rounded border-2 border-danger/45 bg-danger/10 px-2 py-0.5 font-mono text-xs font-extrabold tracking-widest text-danger uppercase select-none">
                        {{ __('games.dossier_classified') }}
                    </span>
                </div>
                <h1 class="font-display text-xl sm:text-3xl font-extrabold tracking-tight text-text">{{ $caseTitle }}</h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                {{-- Chapter Mini-Timeline --}}
                <div class="hidden sm:flex items-center" aria-hidden="true">
                    @for ($stepPip = 1; $stepPip <= $totalSteps; $stepPip++)
                        @php
                            $pipDone = $isCompleted || $stepPip < $currentStepOrder;
                            $pipCurrent = !$isCompleted && $stepPip === $currentStepOrder;
                        @endphp
                        <span class="flex h-7 w-7 items-center justify-center rounded-full font-mono text-xs font-bold tabular-nums transition-colors duration-150
                            {{ $pipDone ? 'bg-success text-on-primary' : ($pipCurrent ? 'bg-game text-on-primary ring-2 ring-game/30' : 'bg-bg text-text-muted border border-border') }}">
                            @if ($pipDone)
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            @else
                                {{ $stepPip }}
                            @endif
                        </span>
                        @if ($stepPip < $totalSteps)
                            <span class="h-0.5 w-4 {{ $pipDone ? 'bg-success' : 'bg-border' }}"></span>
                        @endif
                    @endfor
                </div>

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

    {{-- Split-Pane Investigation Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        {{-- Left Pane: Briefing, Evidence Notebook & Active Chapter --}}
        <div class="lg:col-span-5 space-y-6"
             :class="mobileGameTab === 'briefing' ? 'block tab-panel-enter' : 'hidden lg:block'">
            {{-- Case Briefing --}}
            <section class="rounded-r-2xl border-l-4 border-game bg-game/[0.06] px-5 py-4 space-y-2 max-w-[68ch]">
                <h2 class="section-label text-game">{{ __('games.case_briefing') }}</h2>
                <p class="text-sm text-text leading-relaxed">{{ $storyIntro }}</p>
            </section>

            {{-- Clue Evidence Notebook --}}
            <section class="space-y-3 border-t border-border pt-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="section-label text-text-muted">{{ __('games.clue_notebook') }}</h2>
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
                            <p class="leading-relaxed">{{ $clue['narrative'] }}</p>
                        </li>
                    @endforeach

                    @for ($lockedIdx = count($unlockedClues) + 1; $lockedIdx <= $totalSteps; $lockedIdx++)
                        <li class="rounded-xl border border-border/75 bg-surface/50 px-4 py-3 text-xs text-text-muted flex items-center gap-2.5">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span>{{ __('games.clue_locked', ['num' => $lockedIdx]) }}</span>
                        </li>
                    @endfor
                </ul>
            </section>

            {{-- Active Chapter or Case Solved Celebration --}}
            @if ($isCompleted)
                <section class="celebrate rounded-2xl border-2 border-success bg-success/[0.08] p-5 space-y-3" aria-live="polite">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success text-on-primary" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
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
                </section>
            @elseif ($activeStep)
                <section class="rounded-2xl border-2 border-game/60 bg-surface p-5 space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="inline-flex items-center gap-2 section-label text-game">
                            <span class="h-2 w-2 rounded-full bg-game" aria-hidden="true"></span>
                            {{ __('games.active_chapter', ['num' => $activeStep->step_order]) }}
                        </h2>
                        <button type="button"
                                x-on:click="mobileGameTab = 'console'"
                                class="lg:hidden rounded-lg bg-game px-3 py-1.5 text-xs font-semibold text-on-primary cursor-pointer">
                            {{ __('games.tab_console') }} &rarr;
                        </button>
                    </div>
                    <p class="text-sm text-text leading-relaxed">{{ $activeNarrative }}</p>
                    <div class="rounded-xl bg-bg border border-border p-3.5 text-sm font-semibold text-text leading-relaxed">
                        {{ $activePrompt }}
                    </div>

                    @if ($activeStep->expected_answer_text !== null)
                        <form wire:submit="submitFinalVerdict" class="space-y-3 pt-3 border-t border-border">
                            <p class="font-mono text-xs font-bold uppercase tracking-wider text-game">{{ __('games.final_verdict_title') }}</p>
                            <label class="block space-y-1.5">
                                <span class="text-xs font-medium text-text-muted">{{ __('games.final_verdict_label') }}</span>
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
                </section>
            @endif
        </div>

        {{-- Right Pane: Browser SQL Investigation Workbench --}}
        <div class="lg:col-span-7 lg:sticky lg:top-[4.5rem]"
             :class="mobileGameTab === 'console' ? 'block tab-panel-enter' : 'hidden lg:block'"
             wire:key="detective-step-{{ $currentStepOrder }}">
            <div
                x-data="kyuelkuestPlayground({
                    locale: @js(app()->getLocale()),
                    setupSql: @js($case->dataset->setup_sql),
                    starterSql: @js("-- Chapter {$currentStepOrder} query\nSELECT "),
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
                    },
                })"
                class="rounded-2xl border border-border bg-surface overflow-hidden flex flex-col shadow-sm"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated px-4 py-2.5">
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex items-center gap-1.5" aria-hidden="true">
                            <span class="h-2.5 w-2.5 rounded-full bg-border"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-border"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-border"></span>
                        </div>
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

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                x-on:click="resetDatabase()"
                                :disabled="!ready || running"
                                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-border bg-bg px-3 py-1.5 text-xs font-semibold text-text hover:border-game disabled:opacity-50 transition-colors duration-150 cursor-pointer">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                            <span>{{ __('playground.reset_db') }}</span>
                        </button>

                        <button type="button"
                                x-on:click="runQuery()"
                                :disabled="!ready || running"
                                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 disabled:opacity-50 transition-[transform,background-color] duration-150 cursor-pointer">
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            <span x-text="running ? @js(__('playground.running')) : @js(__('playground.run_query'))"></span>
                            <kbd x-data="{ isMac: /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent) }"
                                 x-text="isMac ? '⌘+Enter' : 'Ctrl+Enter'"
                                 class="hidden sm:inline rounded border border-current/25 bg-black/10 px-1.5 py-0.5 font-mono text-xs font-semibold"
                                 translate="no">Ctrl+Enter</kbd>
                        </button>

                        @if (! $isCompleted && $activeStep)
                            <button type="button"
                                    x-on:click="checkAnswer()"
                                    :disabled="!ready || running || checking"
                                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-game px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-50 transition-opacity duration-150 cursor-pointer">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span x-text="checking ? @js(__('playground.checking')) : @js(__('games.verify_clue'))"></span>
                            </button>
                        @endif
                    </div>
                </div>

                <div wire:ignore x-ref="editorHost" class="sql-editor-host border-b border-border bg-bg"></div>

                {{-- Hints --}}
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

                {{-- Output / Schema Tabs --}}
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
                            <span class="ml-1 rounded bg-bg px-1.5 py-0.5 font-mono text-xs text-text-muted">{{ count($schemaTables) }}</span>
                        </button>
                    </div>
                    <span x-show="durationMs !== null" class="rounded-md bg-bg px-2 py-0.5 font-mono text-xs font-semibold text-game tabular-nums" x-text="durationMs + ' ms'"></span>
                </div>

                <div x-show="activeTab === 'output'" aria-live="polite" class="tab-panel-enter p-4 min-h-[200px] max-h-[min(420px,50vh)] overflow-auto bg-bg space-y-3">
                    <template x-if="graderMessage">
                        <div class="rounded-xl border p-3.5 text-xs font-bold"
                             :class="graderPassed ? 'border-success/40 bg-success/[0.07] text-success celebrate' : 'border-danger/40 bg-danger/[0.07] text-danger'"
                             x-text="graderMessage"></div>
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
                        <div class="overflow-auto max-h-[min(360px,42vh)] rounded-xl border border-border">
                            <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                                <thead class="sticky top-0 z-10 bg-surface-elevated border-b border-border text-text-muted">
                                    <tr>
                                        <th class="w-10 px-3 py-2 font-semibold text-right border-r border-border">#</th>
                                        <template x-for="col in columns" :key="col">
                                            <th class="px-3 py-2 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <template x-for="(row, rIdx) in rows" :key="rIdx">
                                        <tr class="odd:bg-surface/45 even:bg-bg hover:bg-game/[0.06] transition-colors duration-100">
                                            <td class="px-3 py-2 text-right text-text-muted border-r border-border select-none" x-text="rIdx + 1"></td>
                                            <template x-for="(cell, cIdx) in row" :key="cIdx">
                                                <td class="px-3 py-2 whitespace-nowrap text-text" translate="no">
                                                    <template x-if="cell === null">
                                                        <span class="rounded border border-border/60 bg-surface-elevated px-1.5 py-0.5 italic text-xs font-semibold text-xp">NULL</span>
                                                    </template>
                                                    <template x-if="cell !== null">
                                                        <span x-text="cell"></span>
                                                    </template>
                                                </td>
                                            </template>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>

                    <template x-if="!errorRaw && columns.length === 0 && durationMs !== null">
                        <p class="text-xs font-mono font-semibold text-success tabular-nums"
                           x-text="affectedRows > 0 ? @js(__('playground.dml_ok', ['count' => '__N__'])).replace('__N__', affectedRows) : @js(__('playground.no_rows'))"></p>
                    </template>

                    <template x-if="!errorRaw && columns.length === 0 && durationMs === null && !statusBanner">
                        <div class="flex flex-col items-center justify-center text-center rounded-xl border border-border/75 bg-surface/40 px-6 py-8 gap-2.5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-game/12 text-game" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                            </span>
                            <p class="text-xs text-text-muted max-w-[44ch] leading-relaxed">{{ __('playground.empty_prompt') }}</p>
                        </div>
                    </template>
                </div>

                <div x-show="activeTab === 'schema'" class="tab-panel-enter p-4 bg-bg">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach ($schemaTables as $table)
                            <div class="rounded-xl border border-border bg-surface overflow-hidden">
                                <div class="flex items-center justify-between gap-2 border-b border-border bg-game/[0.08] px-3.5 py-2.5">
                                    <p class="font-mono text-xs font-bold text-game truncate" translate="no">{{ $table['table'] }}</p>
                                    <button type="button"
                                            x-on:click="loadExample(@js('SELECT * FROM ' . $table['table'] . ' LIMIT 10;')); activeTab = 'output';"
                                            class="shrink-0 rounded-lg border border-game/30 bg-bg px-2.5 py-1 font-mono text-xs font-bold text-game hover:bg-game hover:text-on-primary transition-colors duration-150 cursor-pointer">
                                        {{ __('playground.preview_table') }}
                                    </button>
                                </div>
                                <ul class="divide-y divide-border/60 px-3.5 py-1 font-mono text-xs text-text-muted">
                                    @foreach ($table['columns'] as $col)
                                        <li class="flex items-center justify-between gap-2 py-1.5">
                                            <span class="text-text truncate" translate="no">
                                                {{ $col['name'] }}
                                                @if (! empty($col['key']))
                                                    <span class="ml-1 rounded bg-xp/15 px-1.5 py-0.5 text-xs text-xp font-bold">{{ $col['key'] }}</span>
                                                @endif
                                            </span>
                                            <span class="shrink-0 text-xs uppercase text-text-muted" translate="no">{{ $col['type'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
