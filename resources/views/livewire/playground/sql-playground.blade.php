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
    class="rounded-xl border border-border bg-surface overflow-hidden flex flex-col"
>
    {{-- Top Editor Toolbar --}}
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated px-4 py-2.5">
        <div class="flex items-center gap-3">
            <span class="font-mono text-xs font-semibold text-text">query.sql</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-surface px-2.5 py-0.5 font-mono text-[11px]"
                  :class="ready ? 'text-success' : 'text-text-muted'">
                <span class="h-1.5 w-1.5 rounded-full" :class="ready ? 'bg-success' : 'bg-warning'"></span>
                <span x-text="ready ? @js(__('playground.ready')) : @js(__('playground.booting'))"></span>
            </span>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                x-on:click="resetDatabase()"
                :disabled="!ready || running"
                class="rounded-md border border-border bg-surface px-3 py-1.5 text-xs font-medium text-text hover:border-primary disabled:opacity-50 cursor-pointer"
            >
                {{ __('playground.reset_db') }}
            </button>

            <button
                type="button"
                x-on:click="runQuery()"
                :disabled="!ready || running"
                class="inline-flex items-center gap-1.5 rounded-md bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover disabled:opacity-50 cursor-pointer"
            >
                <span x-text="running ? @js(__('playground.running')) : @js(__('playground.run_query'))"></span>
                <kbd class="hidden sm:inline font-mono text-[10px] opacity-80">Ctrl+Enter</kbd>
            </button>

            @if ($exercise)
                <button
                    type="button"
                    x-on:click="checkAnswer()"
                    :disabled="!ready || running || checking"
                    class="rounded-md bg-success px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-50 cursor-pointer"
                >
                    <span x-text="checking ? @js(__('playground.checking')) : @js(__('playground.check_answer'))"></span>
                </button>
            @endif
        </div>
    </div>

    {{-- CodeMirror 6 Mount Container (wire:ignore prevents Livewire from destroying the editor) --}}
    <div wire:ignore x-ref="editorHost" class="border-b border-border bg-bg"></div>

    {{-- Progressive 3-Tier Hint Stepper --}}
    <template x-if="hints.length > 0">
        <div class="border-b border-border bg-surface px-4 py-2.5 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="font-mono text-[11px] uppercase tracking-wider text-text-muted">
                    {{ __('playground.hints_label') }} (<span x-text="revealedHints"></span>/<span x-text="hints.length"></span>)
                </span>
                <button
                    type="button"
                    x-show="revealedHints < hints.length"
                    x-on:click="revealNextHint()"
                    class="rounded-md border border-border bg-surface-elevated px-2.5 py-1 text-xs font-medium text-warning hover:border-warning cursor-pointer"
                    x-text="@js(__('playground.show_hint', ['num' => '__N__'])).replace('__N__', revealedHints + 1)"
                ></button>
            </div>

            <template x-for="(hintText, hIdx) in hints.slice(0, revealedHints)" :key="hIdx">
                <div class="rounded-lg border-l-4 border-warning bg-bg px-3 py-2 text-xs text-text">
                    <span class="font-mono font-bold text-warning mr-1.5" x-text="@js(__('playground.hint_prefix', ['num' => '__N__'])).replace('__N__', hIdx + 1) + ':'"></span>
                    <span x-text="hintText"></span>
                </div>
            </template>
        </div>
    </template>

    {{-- Bottom Tab Strip: Query Output | Schema --}}
    <div class="flex items-center justify-between border-b border-border bg-surface-elevated px-4">
        <div class="flex items-center gap-4">
            <button type="button" x-on:click="activeTab = 'output'"
                    class="py-2.5 text-xs font-semibold border-b-2 transition cursor-pointer"
                    :class="activeTab === 'output' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text'">
                {{ __('playground.tab_output') }}
                <span x-show="columns.length > 0" class="ml-1 font-mono text-[11px] text-text-muted" x-text="'(' + rows.length + ')'"></span>
            </button>

            <button type="button" x-on:click="activeTab = 'schema'"
                    class="py-2.5 text-xs font-semibold border-b-2 transition cursor-pointer"
                    :class="activeTab === 'schema' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text'">
                {{ __('playground.tab_schema') }} ({{ count($schemaTables) }})
            </button>

            <button type="button" x-show="expectedColumns.length > 0" x-on:click="activeTab = 'expected'"
                    class="py-2.5 text-xs font-semibold border-b-2 transition cursor-pointer"
                    :class="activeTab === 'expected' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text'">
                {{ __('playground.tab_expected') }}
            </button>
        </div>

        <span x-show="durationMs !== null" class="font-mono text-[11px] text-text-muted tabular-nums" x-text="durationMs + ' ms'"></span>
    </div>

    {{-- Output & Error Drawer --}}
    <div x-show="activeTab === 'output'" aria-live="polite" class="p-4 min-h-[180px] max-h-[340px] overflow-auto bg-bg space-y-3">
        <template x-if="graderMessage">
            <div class="rounded-lg border-l-4 p-3.5 space-y-1.5"
                 :class="graderPassed ? 'border-success bg-surface' : 'border-danger bg-surface'">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-bold" :class="graderPassed ? 'text-success' : 'text-danger'" x-text="graderMessage"></p>
                    @if ($nextLessonSlug)
                        <a x-show="graderPassed" href="{{ route('lessons.show', $nextLessonSlug) }}"
                           class="inline-flex items-center gap-1 rounded-md bg-primary px-3 py-1 text-xs font-semibold text-on-primary hover:bg-primary-hover">
                            {{ __('playground.next_lesson') }} →
                        </a>
                    @endif
                </div>
                <p x-show="xpNotice" class="font-mono text-xs font-semibold text-xp" x-text="xpNotice"></p>
                <p x-show="badgeNotice" class="font-mono text-xs font-semibold text-secondary" x-text="badgeNotice"></p>
            </div>
        </template>

        <template x-if="statusBanner">
            <div class="rounded-lg border-l-4 border-secondary bg-surface px-3.5 py-2.5 text-xs text-text" x-text="statusBanner"></div>
        </template>

        <template x-if="errorRaw">
            <div class="space-y-2">
                <div class="rounded-lg border-l-4 border-danger bg-surface p-3 font-mono text-xs text-danger" x-text="errorRaw"></div>
                <div class="rounded-lg border-l-4 border-warning bg-surface p-3 text-xs text-text">
                    <span class="font-bold text-warning uppercase text-[10px] block mb-0.5">{{ __('playground.friendly_hint') }}</span>
                    <span x-text="errorHint"></span>
                </div>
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
                            <tr class="hover:bg-surface">
                                <template x-for="(cell, cIdx) in row" :key="cIdx">
                                    <td class="px-3 py-2 whitespace-nowrap text-text">
                                        <template x-if="cell === null">
                                            <span class="rounded bg-surface-elevated px-1.5 py-0.5 italic text-[11px] text-xp">NULL</span>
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
            <p class="text-xs font-mono text-success"
               x-text="affectedRows > 0 ? @js(__('playground.dml_ok', ['count' => '__N__'])).replace('__N__', affectedRows) : @js(__('playground.no_rows'))"></p>
        </template>

        <template x-if="!errorRaw && columns.length === 0 && durationMs === null && !statusBanner">
            <p class="text-xs text-text-muted">{{ __('playground.empty_prompt') }}</p>
        </template>
    </div>

    {{-- Schema Explorer Tab --}}
    <div x-show="activeTab === 'schema'" class="p-4 bg-bg">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach ($schemaTables as $table)
                <div class="rounded-lg border border-border bg-surface p-3 space-y-1.5">
                    <p class="font-mono text-xs font-bold text-secondary">{{ $table['table'] }}</p>
                    <ul class="space-y-0.5 font-mono text-[11px] text-text-muted">
                        @foreach ($table['columns'] as $col)
                            <li class="flex justify-between gap-2">
                                <span class="text-text">
                                    {{ $col['name'] }}
                                    @if (! empty($col['key']))
                                        <span class="text-xp font-bold">[{{ $col['key'] }}]</span>
                                    @endif
                                </span>
                                <span>{{ $col['type'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Expected Output Tab --}}
    <div x-show="activeTab === 'expected'" class="p-4 bg-bg overflow-auto max-h-[340px]">
        <template x-if="expectedColumns.length > 0">
            <div class="overflow-x-auto rounded-lg border border-border">
                <table class="w-full text-left border-collapse font-mono text-xs">
                    <thead class="bg-surface-elevated border-b border-border text-text-muted">
                        <tr>
                            <template x-for="col in expectedColumns" :key="col">
                                <th class="px-3 py-2 font-semibold whitespace-nowrap" x-text="col"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <template x-for="(row, rIdx) in expectedRows" :key="rIdx">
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
</div>
