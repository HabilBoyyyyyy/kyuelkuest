<div class="space-y-5">
    {{-- Cobalt Case File Header Band --}}
    <header class="rounded-xl border border-game/40 bg-game/10 px-5 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-3">
                <a href="{{ route('games.index') }}" class="text-xs font-semibold text-text-muted hover:text-game">
                    &larr; {{ __('games.back_to_games') }}
                </a>
                <span class="font-mono text-xs font-bold text-game uppercase">CASE #01</span>
            </div>
            <h1 class="font-display text-xl sm:text-2xl font-extrabold text-text">{{ $caseTitle }}</h1>
        </div>

        <div class="flex items-center gap-3">
            <span class="rounded-full bg-surface px-3 py-1 font-mono text-xs font-semibold text-text">
                {{ __('games.step_progress', ['current' => $currentStepOrder, 'total' => $totalSteps]) }}
            </span>
            <span class="rounded-full bg-surface px-3 py-1 font-mono text-xs font-semibold text-xp">
                +{{ $case->xp_reward }} XP
            </span>
        </div>
    </header>

    {{-- Split-Pane Investigation Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Pane: Briefing, Clue Notebook & Active Chapter --}}
        <div class="lg:col-span-5 space-y-5">
            {{-- Case Briefing --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-2">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-game">{{ __('games.case_briefing') }}</p>
                <p class="text-sm text-text leading-6">{{ $storyIntro }}</p>
            </section>

            {{-- Clue Notebook --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">{{ __('games.clue_notebook') }}</p>
                    <span class="font-mono text-xs text-success">{{ count($unlockedClues) }}/{{ $totalSteps }}</span>
                </div>

                @if (empty($unlockedClues))
                    <p class="text-xs text-text-muted">{{ __('games.no_clues_yet') }}</p>
                @else
                    <ul class="space-y-2">
                        @foreach ($unlockedClues as $clue)
                            <li class="rounded-lg border-l-4 border-success bg-bg px-3 py-2 text-xs text-text space-y-0.5">
                                <span class="font-mono font-bold text-success block">{{ __('games.clue_unlocked', ['num' => $clue['order']]) }}</span>
                                <span>{{ $clue['narrative'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Active Chapter or Case Solved Celebration --}}
            @if ($isCompleted)
                <section class="rounded-xl border-2 border-success bg-surface p-5 space-y-3">
                    <h2 class="font-display text-xl font-extrabold text-success">{{ __('games.case_solved_title') }}</h2>
                    <p class="text-sm text-text leading-6">{{ __('games.case_solved_body') }}</p>
                    @if ($xpAwarded > 0)
                        <p class="font-mono text-xs font-semibold text-xp">+{{ $xpAwarded }} XP!</p>
                    @endif
                    @if (! empty($newBadges))
                        <p class="font-mono text-xs font-semibold text-secondary">
                            {{ __('playground.badge_unlocked', ['badges' => implode(', ', $newBadges)]) }}
                        </p>
                    @endif
                </section>
            @elseif ($activeStep)
                <section class="rounded-xl border border-game/40 bg-surface p-5 space-y-3">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-game">
                        {{ __('games.active_chapter', ['num' => $activeStep->step_order]) }}
                    </p>
                    <p class="text-sm text-text leading-6">{{ $activeNarrative }}</p>
                    <div class="rounded-lg bg-bg border border-border p-3 text-sm font-medium text-text">
                        {{ $activePrompt }}
                    </div>

                    @if ($activeStep->expected_answer_text !== null)
                        <form wire:submit="submitFinalVerdict" class="space-y-3 pt-2 border-t border-border">
                            <p class="font-mono text-xs font-bold uppercase text-game">{{ __('games.final_verdict_title') }}</p>
                            <label class="block space-y-1.5">
                                <span class="text-xs text-text-muted">{{ __('games.final_verdict_label') }}</span>
                                <input
                                    type="text"
                                    wire:model="verdictInput"
                                    placeholder="{{ __('games.final_verdict_placeholder') }}"
                                    class="w-full rounded-lg border border-border bg-bg px-3.5 py-2 text-sm text-text focus:border-game focus:outline-none"
                                >
                            </label>

                            @if ($verdictError)
                                <p class="text-xs font-semibold text-danger">{{ $verdictError }}</p>
                            @endif

                            <button type="submit"
                                    class="rounded-lg bg-game px-4 py-2 text-xs font-semibold text-on-primary hover:opacity-90 cursor-pointer">
                                {{ __('games.submit_verdict') }}
                            </button>
                        </form>
                    @endif
                </section>
            @endif
        </div>

        {{-- Right Pane: Browser SQL Playground Wired to Active Detective Chapter --}}
        <div class="lg:col-span-7 lg:sticky lg:top-16" wire:key="detective-step-{{ $currentStepOrder }}">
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
                class="rounded-xl border border-border bg-surface overflow-hidden flex flex-col"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated px-4 py-2.5">
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs font-semibold text-text">case_01.sql</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-surface px-2.5 py-0.5 font-mono text-[11px]"
                              :class="ready ? 'text-success' : 'text-text-muted'">
                            <span class="h-1.5 w-1.5 rounded-full" :class="ready ? 'bg-success' : 'bg-warning'"></span>
                            <span x-text="ready ? @js(__('playground.ready')) : @js(__('playground.booting'))"></span>
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" x-on:click="runQuery()" :disabled="!ready || running"
                                class="rounded-md bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:bg-primary-hover disabled:opacity-50 cursor-pointer">
                            {{ __('playground.run_query') }}
                        </button>

                        @if (! $isCompleted && $activeStep)
                            <button type="button" x-on:click="checkAnswer()" :disabled="!ready || running || checking"
                                    class="rounded-md bg-game px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-50 cursor-pointer">
                                {{ __('games.verify_clue') }}
                            </button>
                        @endif
                    </div>
                </div>

                <div wire:ignore x-ref="editorHost" class="border-b border-border bg-bg"></div>

                {{-- Hints --}}
                <template x-if="hints.length > 0">
                    <div class="border-b border-border bg-surface px-4 py-2.5 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-[11px] uppercase text-text-muted">{{ __('playground.hints_label') }} (<span x-text="revealedHints"></span>/<span x-text="hints.length"></span>)</span>
                            <button type="button" x-show="revealedHints < hints.length" x-on:click="revealNextHint()"
                                    class="rounded-md border border-border bg-surface-elevated px-2.5 py-1 text-xs font-medium text-warning cursor-pointer"
                                    x-text="@js(__('playground.show_hint', ['num' => '__N__'])).replace('__N__', revealedHints + 1)"></button>
                        </div>
                        <template x-for="(hintText, hIdx) in hints.slice(0, revealedHints)" :key="hIdx">
                            <div class="rounded-lg border-l-4 border-warning bg-bg px-3 py-2 text-xs text-text" x-text="hintText"></div>
                        </template>
                    </div>
                </template>

                {{-- Output / Schema Tabs --}}
                <div class="flex items-center justify-between border-b border-border bg-surface-elevated px-4">
                    <div class="flex items-center gap-4">
                        <button type="button" x-on:click="activeTab = 'output'" class="py-2.5 text-xs font-semibold border-b-2 cursor-pointer"
                                :class="activeTab === 'output' ? 'border-game text-game' : 'border-transparent text-text-muted'">
                            {{ __('playground.tab_output') }}
                        </button>
                        <button type="button" x-on:click="activeTab = 'schema'" class="py-2.5 text-xs font-semibold border-b-2 cursor-pointer"
                                :class="activeTab === 'schema' ? 'border-game text-game' : 'border-transparent text-text-muted'">
                            {{ __('playground.tab_schema') }} ({{ count($schemaTables) }})
                        </button>
                    </div>
                    <span x-show="durationMs !== null" class="font-mono text-[11px] text-text-muted" x-text="durationMs + ' ms'"></span>
                </div>

                <div x-show="activeTab === 'output'" class="p-4 min-h-[180px] max-h-[340px] overflow-auto bg-bg space-y-3">
                    <template x-if="graderMessage">
                        <div class="rounded-lg border-l-4 p-3 text-xs font-bold"
                             :class="graderPassed ? 'border-success bg-surface text-success' : 'border-danger bg-surface text-danger'"
                             x-text="graderMessage"></div>
                    </template>

                    <template x-if="errorRaw">
                        <div class="space-y-2">
                            <div class="rounded-lg border-l-4 border-danger bg-surface p-3 font-mono text-xs text-danger" x-text="errorRaw"></div>
                            <div class="rounded-lg border-l-4 border-warning bg-surface p-3 text-xs text-text" x-text="errorHint"></div>
                        </div>
                    </template>

                    <template x-if="!errorRaw && columns.length > 0">
                        <div class="overflow-x-auto rounded-lg border border-border">
                            <table class="w-full text-left border-collapse font-mono text-xs">
                                <thead class="bg-surface-elevated border-b border-border text-text-muted">
                                    <tr>
                                        <template x-for="col in columns" :key="col">
                                            <th class="px-3 py-2 font-semibold whitespace-nowrap" x-text="col"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <template x-for="(row, rIdx) in rows" :key="rIdx">
                                        <tr>
                                            <template x-for="(cell, cIdx) in row" :key="cIdx">
                                                <td class="px-3 py-2 whitespace-nowrap text-text" x-text="cell === null ? 'NULL' : cell"></td>
                                            </template>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>

                <div x-show="activeTab === 'schema'" class="p-4 bg-bg">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($schemaTables as $table)
                            <div class="rounded-lg border border-border bg-surface p-3 space-y-1.5">
                                <p class="font-mono text-xs font-bold text-secondary">{{ $table['table'] }}</p>
                                <ul class="space-y-0.5 font-mono text-[11px] text-text-muted">
                                    @foreach ($table['columns'] as $col)
                                        <li class="flex justify-between gap-2">
                                            <span class="text-text">{{ $col['name'] }} @if(!empty($col['key']))<span class="text-xp font-bold">[{{ $col['key'] }}]</span>@endif</span>
                                            <span>{{ $col['type'] }}</span>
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
