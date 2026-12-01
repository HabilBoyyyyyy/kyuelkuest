<div
    x-data="kyuelkuestPlayground({
        locale: @js(app()->getLocale()),
        setupSql: @js($dataset?->setup_sql ?? ''),
        starterSql: @js($initialSql),
        exercise: @js($exercise ? [
            'referenceSql' => $exercise->reference_solution_sql,
            'checkType' => $exercise->check_type->value,
            'verifyQuerySql' => $exercise->verify_query_sql,
            'orderSensitive' => (bool) $exercise->order_sensitive,
            'strictColumnNames' => (bool) $exercise->strict_column_names,
        ] : null),
        hints: @js($hints),
        labels: {
            resetDone: @js(__('playground.reset_done')),
            xpEarned: @js(__('playground.xp_earned_toast')),
            alreadySolved: @js(__('playground.already_solved_note')),
            badgeUnlocked: @js(__('playground.badge_unlocked')),
            guestPassNote: @js(__('playground.guest_pass_note')),
        },
    })"
    x-on:load-sql-example.window="loadExample($event.detail.sql)"
    x-on:switch-playground-tab.window="activeTab = $event.detail.tab"
    class="rounded-2xl border border-border bg-surface overflow-hidden flex flex-col shadow-sm"
>
    {{-- IDE Window Chrome & Action Toolbar --}}
    <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-border bg-surface-elevated px-4 py-2.5">
        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-1.5" aria-hidden="true">
                <span class="h-2.5 w-2.5 rounded-full bg-border"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-border"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-border"></span>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-bg px-2.5 py-1 font-mono text-xs font-semibold text-text" translate="no">
                <svg class="h-3.5 w-3.5 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                query.sql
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
            <button
                type="button"
                x-on:click="resetDatabase()"
                :disabled="!ready || running"
                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-border bg-bg px-3 py-1.5 text-xs font-semibold text-text hover:border-primary disabled:opacity-50 transition-colors duration-150 cursor-pointer"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                <span>{{ __('playground.reset_db') }}</span>
            </button>

            <button
                type="button"
                x-on:click="runQuery()"
                :disabled="!ready || running"
                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 disabled:opacity-50 transition-[transform,background-color] duration-150 cursor-pointer"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                <span x-text="running ? @js(__('playground.running')) : @js(__('playground.run_query'))"></span>
                <kbd x-data="{ isMac: /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent) }"
                     x-text="isMac ? '⌘+Enter' : 'Ctrl+Enter'"
                     class="hidden sm:inline rounded border border-current/25 bg-black/10 px-1.5 py-0.5 font-mono text-xs font-semibold"
                     translate="no">Ctrl+Enter</kbd>
            </button>

            @if ($exercise)
                <button
                    type="button"
                    x-on:click="checkAnswer()"
                    :disabled="!ready || running || checking"
                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-success px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-50 transition-opacity duration-150 cursor-pointer"
                >
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span x-text="checking ? @js(__('playground.checking')) : @js(__('playground.check_answer'))"></span>
                </button>
            @endif
        </div>
    </div>

    {{-- CodeMirror 6 Mount Container (wire:ignore prevents Livewire from destroying the editor) --}}
    <div wire:ignore x-ref="editorHost" class="sql-editor-host border-b border-border bg-bg"></div>

    {{-- Progressive 3-Tier Hint Stepper --}}
    <template x-if="hints.length > 0">
        <div class="border-b border-border bg-surface px-4 py-2.5 space-y-2" aria-live="polite">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-text-muted tabular-nums">
                        {{ __('playground.hints_label') }} (<span x-text="revealedHints"></span>/<span x-text="hints.length"></span>)
                    </span>
                    <div class="flex items-center gap-1" aria-hidden="true">
                        <template x-for="(hintText, dotIdx) in hints" :key="dotIdx">
                            <span class="h-1.5 w-3.5 rounded-full transition-colors duration-150"
                                  :class="dotIdx < revealedHints ? 'bg-warning' : 'bg-border'"></span>
                        </template>
                    </div>
                </div>
                <button
                    type="button"
                    x-show="revealedHints < hints.length"
                    x-on:click="revealNextHint()"
                    class="min-h-[32px] rounded-lg border border-warning/40 bg-bg px-2.5 py-1 text-xs font-semibold text-warning hover:border-warning transition-colors duration-150 cursor-pointer"
                    x-text="@js(__('playground.show_hint', ['num' => '__N__'])).replace('__N__', revealedHints + 1)"
                ></button>
            </div>

            <template x-for="(hintText, hIdx) in hints.slice(0, revealedHints)" :key="hIdx">
                <div class="rounded-xl border border-warning/35 bg-warning/[0.06] px-3.5 py-2.5 text-xs text-text leading-relaxed">
                    <span class="font-mono font-bold text-warning mr-1.5" x-text="@js(__('playground.hint_prefix', ['num' => '__N__'])).replace('__N__', hIdx + 1) + ':'"></span>
                    <span x-text="hintText"></span>
                </div>
            </template>
        </div>
    </template>

    {{-- Bottom Tab Strip: Query Output | Schema | Expected --}}
    <div class="flex items-center justify-between gap-2 border-b border-border bg-surface-elevated px-4">
        <div class="flex items-center gap-5" role="tablist" aria-label="{{ __('playground.results_tabs_label') }}">
            <button type="button"
                    role="tab"
                    :aria-selected="(activeTab === 'output').toString()"
                    x-on:click="activeTab = 'output'"
                    class="min-h-[42px] py-2.5 text-xs font-semibold border-b-2 transition-colors duration-150 cursor-pointer"
                    :class="activeTab === 'output' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text'">
                {{ __('playground.tab_output') }}
                <span x-show="columns.length > 0" class="ml-1 rounded bg-bg px-1.5 py-0.5 font-mono text-xs text-text-muted tabular-nums" x-text="rows.length"></span>
            </button>

            <button type="button"
                    role="tab"
                    :aria-selected="(activeTab === 'schema').toString()"
                    x-on:click="activeTab = 'schema'"
                    class="min-h-[42px] py-2.5 text-xs font-semibold border-b-2 transition-colors duration-150 cursor-pointer tabular-nums"
                    :class="activeTab === 'schema' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text'">
                {{ __('playground.tab_schema') }}
                <span class="ml-1 rounded bg-bg px-1.5 py-0.5 font-mono text-xs text-text-muted">{{ count($schemaTables) }}</span>
            </button>

            <button type="button"
                    role="tab"
                    :aria-selected="(activeTab === 'expected').toString()"
                    x-show="expectedColumns.length > 0"
                    x-on:click="activeTab = 'expected'"
                    class="min-h-[42px] py-2.5 text-xs font-semibold border-b-2 transition-colors duration-150 cursor-pointer"
                    :class="activeTab === 'expected' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text'">
                {{ __('playground.tab_expected') }}
            </button>
        </div>

        <span x-show="durationMs !== null" class="rounded-md bg-bg px-2 py-0.5 font-mono text-xs font-semibold text-secondary tabular-nums" x-text="durationMs + ' ms'"></span>
    </div>

    {{-- Output & Error Drawer --}}
    <div x-show="activeTab === 'output'" aria-live="polite" class="tab-panel-enter p-4 min-h-[200px] max-h-[min(420px,50vh)] overflow-auto bg-bg space-y-3">
        <template x-if="graderMessage">
            <div class="rounded-xl border p-3.5 space-y-1.5"
                 :class="graderPassed ? 'border-success/40 bg-success/[0.07] celebrate' : 'border-danger/40 bg-danger/[0.07]'">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-bold" :class="graderPassed ? 'text-success' : 'text-danger'" x-text="graderMessage"></p>
                    @if ($nextLessonSlug)
                        <a x-show="graderPassed" href="{{ route('lessons.show', $nextLessonSlug) }}"
                           class="inline-flex min-h-[34px] items-center gap-1 rounded-lg bg-primary px-3 py-1 text-xs font-semibold text-on-primary hover:bg-primary-hover transition-colors duration-150">
                            <span>{{ __('playground.next_lesson') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>
                <p x-show="xpNotice" class="font-mono text-xs font-bold text-xp tabular-nums" x-text="xpNotice"></p>
                <p x-show="badgeNotice" class="font-mono text-xs font-bold text-secondary" x-text="badgeNotice"></p>
            </div>
        </template>

        <template x-if="statusBanner">
            <div class="rounded-xl border border-secondary/35 bg-secondary/[0.07] px-3.5 py-2.5 text-xs font-medium text-text" x-text="statusBanner"></div>
        </template>

        <template x-if="errorRaw">
            <div class="space-y-2">
                <div class="rounded-xl border border-danger/35 bg-danger/[0.07] p-3 font-mono text-xs text-danger" translate="no" x-text="errorRaw"></div>
                <div class="rounded-xl border border-warning/35 bg-warning/[0.07] p-3 text-xs text-text leading-relaxed">
                    <span class="font-bold text-warning uppercase text-xs block mb-0.5">{{ __('playground.friendly_hint') }}</span>
                    <span x-text="errorHint"></span>
                </div>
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
                            <tr class="odd:bg-surface/45 even:bg-bg hover:bg-primary/[0.06] transition-colors duration-100">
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
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary/12 text-secondary" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                </span>
                <p class="text-xs text-text-muted max-w-[44ch] leading-relaxed">{{ __('playground.empty_prompt') }}</p>
            </div>
        </template>
    </div>

    {{-- ERD-Style Schema Explorer Tab --}}
    <div x-show="activeTab === 'schema'" class="tab-panel-enter p-4 bg-bg">
        @if (empty($schemaTables))
            <p class="text-xs text-text-muted">{{ __('playground.schema_empty') }}</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach ($schemaTables as $table)
                    <div class="rounded-xl border border-border bg-surface overflow-hidden">
                        <div class="flex items-center justify-between gap-2 border-b border-border bg-secondary/[0.08] px-3.5 py-2.5">
                            <p class="font-mono text-xs font-bold text-secondary truncate" translate="no">{{ $table['table'] }}</p>
                            <button type="button"
                                    x-on:click="loadExample(@js('SELECT * FROM ' . $table['table'] . ' LIMIT 10;')); activeTab = 'output';"
                                    class="shrink-0 rounded-lg border border-secondary/30 bg-bg px-2.5 py-1 font-mono text-xs font-bold text-secondary hover:bg-secondary hover:text-on-secondary transition-colors duration-150 cursor-pointer">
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
        @endif
    </div>

    {{-- Expected Output Tab --}}
    <div x-show="activeTab === 'expected'" class="tab-panel-enter p-4 bg-bg overflow-auto max-h-[min(420px,50vh)]">
        <template x-if="expectedColumns.length > 0">
            <div class="overflow-x-auto rounded-xl border border-border">
                <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                    <thead class="sticky top-0 z-10 bg-surface-elevated border-b border-border text-text-muted">
                        <tr>
                            <th class="w-10 px-3 py-2 font-semibold text-right border-r border-border">#</th>
                            <template x-for="col in expectedColumns" :key="col">
                                <th class="px-3 py-2 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <template x-for="(row, rIdx) in expectedRows" :key="rIdx">
                            <tr class="odd:bg-surface/45 even:bg-bg hover:bg-surface">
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
    </div>
</div>
