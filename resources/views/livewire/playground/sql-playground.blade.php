<div
    x-data="kyuelkuestPlayground({
        locale: @js(app()->getLocale()),
        setupSql: @js($dataset?->setup_sql ?? ''),
        starterSql: @js($initialSql),
        schemaTables: @js($schemaTables),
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
            insertedToast: @js(__('playground.inserted_toast')),
        },
    })"
    x-on:load-sql-example.window="loadExample($event.detail.sql)"
    x-on:load-and-run-sql.window="loadAndRun($event.detail.sql)"
    x-on:restore-starter-sql.window="restoreStarterSql()"
    x-on:switch-playground-tab.window="activeTab = $event.detail.tab"
    class="rounded-2xl border border-border bg-surface overflow-hidden flex flex-col shadow-sm"
>
    {{-- IDE Window Chrome & Action Toolbar --}}
    <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-border bg-surface-elevated px-3.5 sm:px-4 py-2.5">
        <div class="flex items-center gap-2.5">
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

        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            {{-- Editor Helper Tools --}}
            <button type="button"
                    x-on:click="showClauses = !showClauses"
                    :aria-expanded="showClauses.toString()"
                    :class="showClauses ? 'border-secondary bg-secondary/12 text-secondary' : 'border-border bg-bg text-text-muted hover:text-text'"
                    class="inline-flex min-h-[36px] items-center gap-1 rounded-xl border px-2.5 py-1 text-xs font-semibold transition-colors duration-150 cursor-pointer">
                <span>{{ __('playground.clauses_toggle') }}</span>
            </button>

            <button type="button"
                    x-on:click="formatSql()"
                    title="{{ __('playground.format_sql') }}"
                    class="inline-flex min-h-[36px] items-center gap-1 rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-secondary hover:text-secondary transition-colors duration-150 cursor-pointer">
                <span>{{ __('playground.format_sql') }}</span>
            </button>

            <div class="relative" x-on:click.outside="showHistory = false">
                <button type="button"
                        x-on:click="showHistory = !showHistory"
                        :aria-expanded="showHistory.toString()"
                        class="inline-flex min-h-[36px] items-center gap-1 rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-primary hover:text-text transition-colors duration-150 cursor-pointer">
                    <span>{{ __('playground.history_label') }}</span>
                    <span x-show="queryHistory.length > 0" class="rounded bg-surface-elevated px-1 font-mono text-xs tabular-nums" x-text="queryHistory.length"></span>
                </button>

                <div x-show="showHistory"
                     x-cloak
                     class="absolute right-0 top-full mt-1.5 z-30 w-72 sm:w-80 rounded-xl border border-border bg-bg p-2 shadow-xl space-y-1">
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

            <button
                type="button"
                x-on:click="resetDatabase()"
                :disabled="!ready || running"
                title="{{ __('playground.reset_db') }}"
                aria-label="{{ __('playground.reset_db') }}"
                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text hover:border-primary disabled:opacity-50 transition-colors duration-150 cursor-pointer"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                <span class="hidden xl:inline">{{ __('playground.reset_db') }}</span>
            </button>

            <button
                type="button"
                x-on:click="runQuery()"
                :disabled="!ready || running"
                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 disabled:opacity-50 transition-[transform,background-color] duration-150 cursor-pointer"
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
                    class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl bg-success px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:opacity-90 disabled:opacity-50 transition-opacity duration-150 cursor-pointer"
                >
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span x-text="checking ? @js(__('playground.checking')) : @js(__('playground.check_answer'))"></span>
                </button>
            @endif
        </div>
    </div>

    {{-- Toggleable SQL Clause Helper Strip --}}
    <div x-show="showClauses" x-cloak class="flex flex-wrap items-center gap-1.5 border-b border-border bg-surface px-3.5 py-2" translate="no">
        @foreach (['SELECT ', 'FROM ', 'WHERE ', 'AND ', 'ORDER BY ', 'GROUP BY ', 'JOIN ', 'LIMIT '] as $clause)
            <button type="button"
                    x-on:click="insertSnippet(@js($clause))"
                    class="rounded-md border border-border bg-bg px-2 py-0.5 font-mono text-xs font-semibold text-primary hover:border-primary active:scale-95 transition-[transform,border-color] duration-100 cursor-pointer">
                {{ trim($clause) }}
            </button>
        @endforeach
        <button type="button"
                x-on:click="restoreStarterSql()"
                class="ml-auto rounded-md border border-border bg-bg px-2 py-0.5 text-xs font-semibold text-text-muted hover:border-secondary hover:text-secondary cursor-pointer">
            {{ __('playground.starter_sql') }}
        </button>
    </div>

    {{-- CodeMirror 6 Mount Container --}}
    <div wire:ignore x-ref="editorHost" class="sql-editor-host bg-bg"></div>

    {{-- Execution Scan Beam --}}
    <div class="playground-beam-track" aria-hidden="true">
        <div class="playground-beam-bar" :class="isBeaming ? 'is-active' : ''"></div>
    </div>

    {{-- Live Interactive SVG Query Execution Pipeline --}}
    <div class="border-b border-border bg-surface/70 px-3.5 py-2 space-y-1.5">
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <span class="font-semibold text-text-muted">{{ __('playground.pipeline_label') }}</span>
            <span class="font-medium transition-colors duration-150"
                  :class="pipelineStageTip ? 'text-primary' : 'text-text-muted'"
                  x-text="pipelineStageTip ? ({
                      from: @js(__('playground.stage_tip_from')),
                      join: @js(__('playground.stage_tip_join')),
                      where: @js(__('playground.stage_tip_where')),
                      group: @js(__('playground.stage_tip_group')),
                      select: @js(__('playground.stage_tip_select')),
                      output: @js(__('playground.stage_tip_output'))
                  }[pipelineStageTip] || @js(__('playground.pipeline_ready'))) : @js(__('playground.pipeline_ready'))"></span>
        </div>

        <svg viewBox="0 0 760 66" class="w-full h-[58px] select-none overflow-visible" role="group" aria-label="{{ __('playground.pipeline_label') }}">
            <defs>
                <marker id="pg-pipe-arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                    <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-border)" />
                </marker>
                <marker id="pg-pipe-arrow-active" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                    <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-primary)" />
                </marker>
            </defs>

            {{-- Connectors between the 6 execution stages --}}
            <path d="M 110 33 L 136 33" fill="none" stroke-width="2"
                  :stroke="(pipelineState === 'running' || activeClauses.join) ? 'var(--color-primary)' : 'var(--color-border)'"
                  :marker-end="(pipelineState === 'running' || activeClauses.join) ? 'url(#pg-pipe-arrow-active)' : 'url(#pg-pipe-arrow)'"
                  :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.from ? 'svg-pipe-flow-slow' : '')" />
            <path d="M 234 33 L 260 33" fill="none" stroke-width="2"
                  :stroke="(pipelineState === 'running' || activeClauses.where) ? 'var(--color-primary)' : 'var(--color-border)'"
                  :marker-end="(pipelineState === 'running' || activeClauses.where) ? 'url(#pg-pipe-arrow-active)' : 'url(#pg-pipe-arrow)'"
                  :class="pipelineState === 'running' ? 'svg-pipe-flow' : ((activeClauses.join || activeClauses.where) ? 'svg-pipe-flow-slow' : '')" />
            <path d="M 358 33 L 384 33" fill="none" stroke-width="2"
                  :stroke="(pipelineState === 'running' || activeClauses.group) ? 'var(--color-primary)' : 'var(--color-border)'"
                  :marker-end="(pipelineState === 'running' || activeClauses.group) ? 'url(#pg-pipe-arrow-active)' : 'url(#pg-pipe-arrow)'"
                  :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.group ? 'svg-pipe-flow-slow' : '')" />
            <path d="M 482 33 L 508 33" fill="none" stroke-width="2"
                  :stroke="(pipelineState === 'running' || activeClauses.select) ? 'var(--color-primary)' : 'var(--color-border)'"
                  :marker-end="(pipelineState === 'running' || activeClauses.select) ? 'url(#pg-pipe-arrow-active)' : 'url(#pg-pipe-arrow)'"
                  :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.select ? 'svg-pipe-flow-slow' : '')" />
            <path d="M 606 33 L 632 33" fill="none" stroke-width="2"
                  :stroke="(pipelineState === 'running' || pipelineState === 'success') ? 'var(--color-primary)' : 'var(--color-border)'"
                  :marker-end="(pipelineState === 'running' || pipelineState === 'success') ? 'url(#pg-pipe-arrow-active)' : 'url(#pg-pipe-arrow)'"
                  :class="pipelineState === 'running' ? 'svg-pipe-flow' : (activeClauses.output ? 'svg-pipe-flow-slow' : '')" />

            {{-- Animated data packets gliding through pipeline while executing --}}
            <template x-if="pipelineState === 'running'">
                <g aria-hidden="true">
                    <circle r="4" fill="var(--color-xp)">
                        <animateMotion dur="0.8s" repeatCount="indefinite" path="M 60 33 L 688 33" />
                    </circle>
                    <circle r="3.5" fill="var(--color-secondary)">
                        <animateMotion dur="0.8s" begin="0.4s" repeatCount="indefinite" path="M 60 33 L 688 33" />
                    </circle>
                </g>
            </template>

            {{-- Stage 1: FROM --}}
            <g class="cursor-pointer"
               :class="pipelineState === 'success' && activeClauses.from ? 'svg-node-pop' : ''"
               role="button"
               tabindex="0"
               aria-label="FROM"
               x-on:click="selectPipelineStage('from')"
               x-on:keydown.enter.prevent="selectPipelineStage('from')"
               x-on:keydown.space.prevent="selectPipelineStage('from')">
                <rect x="12" y="11" width="98" height="44" rx="11"
                      :fill="activeClauses.from ? 'var(--color-surface-elevated)' : 'var(--color-bg)'"
                      :stroke="pipelineStageTip === 'from' ? 'var(--color-secondary)' : (activeClauses.from ? 'var(--color-primary)' : 'var(--color-border)')"
                      :stroke-width="pipelineStageTip === 'from' || activeClauses.from ? '2' : '1.4'" />
                <text x="61" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                      :fill="activeClauses.from ? 'var(--color-primary)' : 'var(--color-text-muted)'" translate="no">FROM</text>
                <text x="61" y="45" text-anchor="middle" font-size="10"
                      :fill="activeClauses.from ? 'var(--color-text)' : 'var(--color-text-muted)'"
                      x-text="referencedTables[0] ? referencedTables[0].slice(0, 12) : 'source'"></text>
            </g>

            {{-- Stage 2: JOIN --}}
            <g class="cursor-pointer"
               :class="pipelineState === 'success' && activeClauses.join ? 'svg-node-pop' : ''"
               role="button"
               tabindex="0"
               aria-label="JOIN"
               x-on:click="selectPipelineStage('join')"
               x-on:keydown.enter.prevent="selectPipelineStage('join')"
               x-on:keydown.space.prevent="selectPipelineStage('join')">
                <rect x="136" y="11" width="98" height="44" rx="11"
                      :fill="activeClauses.join ? 'var(--color-surface-elevated)' : 'var(--color-bg)'"
                      :stroke="pipelineStageTip === 'join' ? 'var(--color-secondary)' : (activeClauses.join ? 'var(--color-primary)' : 'var(--color-border)')"
                      :stroke-width="pipelineStageTip === 'join' || activeClauses.join ? '2' : '1.4'" />
                <text x="185" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                      :fill="activeClauses.join ? 'var(--color-primary)' : 'var(--color-text-muted)'" translate="no">JOIN</text>
                <text x="185" y="45" text-anchor="middle" font-size="10"
                      :fill="activeClauses.join ? 'var(--color-text)' : 'var(--color-text-muted)'"
                      x-text="activeClauses.join ? (referencedTables.length + ' tbl') : '—'"></text>
            </g>

            {{-- Stage 3: WHERE --}}
            <g class="cursor-pointer"
               :class="pipelineState === 'success' && activeClauses.where ? 'svg-node-pop' : ''"
               role="button"
               tabindex="0"
               aria-label="WHERE"
               x-on:click="selectPipelineStage('where')"
               x-on:keydown.enter.prevent="selectPipelineStage('where')"
               x-on:keydown.space.prevent="selectPipelineStage('where')">
                <rect x="260" y="11" width="98" height="44" rx="11"
                      :fill="activeClauses.where ? 'var(--color-surface-elevated)' : 'var(--color-bg)'"
                      :stroke="pipelineStageTip === 'where' ? 'var(--color-secondary)' : (activeClauses.where ? 'var(--color-primary)' : 'var(--color-border)')"
                      :stroke-width="pipelineStageTip === 'where' || activeClauses.where ? '2' : '1.4'" />
                <text x="309" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                      :fill="activeClauses.where ? 'var(--color-primary)' : 'var(--color-text-muted)'" translate="no">WHERE</text>
                <text x="309" y="45" text-anchor="middle" font-size="10"
                      :fill="activeClauses.where ? 'var(--color-text)' : 'var(--color-text-muted)'"
                      x-text="activeClauses.where ? 'filter' : 'all rows'"></text>
            </g>

            {{-- Stage 4: GROUP --}}
            <g class="cursor-pointer"
               :class="pipelineState === 'success' && activeClauses.group ? 'svg-node-pop' : ''"
               role="button"
               tabindex="0"
               aria-label="GROUP BY"
               x-on:click="selectPipelineStage('group')"
               x-on:keydown.enter.prevent="selectPipelineStage('group')"
               x-on:keydown.space.prevent="selectPipelineStage('group')">
                <rect x="384" y="11" width="98" height="44" rx="11"
                      :fill="activeClauses.group ? 'var(--color-surface-elevated)' : 'var(--color-bg)'"
                      :stroke="pipelineStageTip === 'group' ? 'var(--color-secondary)' : (activeClauses.group ? 'var(--color-primary)' : 'var(--color-border)')"
                      :stroke-width="pipelineStageTip === 'group' || activeClauses.group ? '2' : '1.4'" />
                <text x="433" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                      :fill="activeClauses.group ? 'var(--color-primary)' : 'var(--color-text-muted)'" translate="no">GROUP</text>
                <text x="433" y="45" text-anchor="middle" font-size="10"
                      :fill="activeClauses.group ? 'var(--color-text)' : 'var(--color-text-muted)'"
                      x-text="activeClauses.group ? 'bucket' : '—'"></text>
            </g>

            {{-- Stage 5: SELECT --}}
            <g class="cursor-pointer"
               :class="pipelineState === 'success' && activeClauses.select ? 'svg-node-pop' : ''"
               role="button"
               tabindex="0"
               aria-label="SELECT"
               x-on:click="selectPipelineStage('select')"
               x-on:keydown.enter.prevent="selectPipelineStage('select')"
               x-on:keydown.space.prevent="selectPipelineStage('select')">
                <rect x="508" y="11" width="98" height="44" rx="11"
                      :fill="activeClauses.select ? 'var(--color-surface-elevated)' : 'var(--color-bg)'"
                      :stroke="pipelineStageTip === 'select' ? 'var(--color-secondary)' : (activeClauses.select ? 'var(--color-primary)' : 'var(--color-border)')"
                      :stroke-width="pipelineStageTip === 'select' || activeClauses.select ? '2' : '1.4'" />
                <text x="557" y="29" text-anchor="middle" font-size="11" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                      :fill="activeClauses.select ? 'var(--color-primary)' : 'var(--color-text-muted)'" translate="no">SELECT</text>
                <text x="557" y="45" text-anchor="middle" font-size="10"
                      :fill="activeClauses.select ? 'var(--color-text)' : 'var(--color-text-muted)'"
                      x-text="columns.length > 0 ? (columns.length + ' cols') : 'project'"></text>
            </g>

            {{-- Stage 6: OUTPUT --}}
            <g class="cursor-pointer"
               :class="pipelineState === 'success' ? 'svg-node-pop' : ''"
               role="button"
               tabindex="0"
               aria-label="OUTPUT"
               x-on:click="selectPipelineStage('output')"
               x-on:keydown.enter.prevent="selectPipelineStage('output')"
               x-on:keydown.space.prevent="selectPipelineStage('output')">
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
                <span class="ml-1 rounded bg-bg px-1.5 py-0.5 font-mono text-xs text-text-muted" x-text="schemaTables.length">{{ count($schemaTables) }}</span>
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

        <div class="flex items-center gap-2">
            <span x-show="insertedNotice" x-cloak class="rounded-md bg-secondary/15 px-2 py-0.5 font-mono text-xs font-semibold text-secondary" x-text="insertedNotice"></span>
            <span x-show="durationMs !== null" class="rounded-md bg-bg px-2 py-0.5 font-mono text-xs font-semibold text-secondary tabular-nums" x-text="durationMs + ' ms'"></span>
        </div>
    </div>

    {{-- Output & Error Drawer --}}
    <div x-show="activeTab === 'output'" aria-live="polite" class="tab-panel-enter p-4 min-h-[220px] max-h-[min(460px,54vh)] overflow-auto bg-bg space-y-3">
        <template x-if="graderMessage">
            <div class="rounded-xl border p-3.5 space-y-2"
                 :class="graderPassed ? 'border-success/40 bg-success/[0.07] celebrate' : 'border-danger/40 bg-danger/[0.07]'">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <template x-if="graderPassed">
                            <svg class="h-4 w-4 shrink-0 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                                <polyline class="pg-check-draw" points="20 6 9 17 4 12"/>
                            </svg>
                        </template>
                        <p class="text-xs font-bold" :class="graderPassed ? 'text-success' : 'text-danger'" x-text="graderMessage"></p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <template x-if="!graderPassed && expectedColumns.length > 0">
                            <button type="button"
                                    x-on:click="showCompare = !showCompare"
                                    :aria-expanded="showCompare.toString()"
                                    class="inline-flex min-h-[32px] items-center rounded-lg border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text hover:border-primary transition-colors cursor-pointer">
                                <span x-text="showCompare ? @js(__('playground.hide_compare')) : @js(__('playground.compare_expected'))"></span>
                            </button>
                        </template>

                        @if ($exercise && $nextExerciseOrder)
                            <button type="button"
                                    x-show="graderPassed"
                                    x-on:click="$dispatch('select-lesson-exercise', { order: {{ $nextExerciseOrder }} })"
                                    class="inline-flex min-h-[32px] items-center gap-1 rounded-lg bg-primary px-3 py-1 text-xs font-semibold text-on-primary hover:bg-primary-hover transition-colors cursor-pointer">
                                <span>{{ __('playground.next_exercise') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        @endif

                        @if ($exercise)
                            <button type="button"
                                    x-show="graderPassed"
                                    x-on:click="$dispatch('go-to-lesson-stage', { stage: 'quiz' })"
                                    class="inline-flex min-h-[32px] items-center gap-1 rounded-lg border border-secondary/40 bg-bg px-2.5 py-1 text-xs font-semibold text-secondary hover:bg-secondary hover:text-on-secondary transition-colors cursor-pointer">
                                <span>{{ __('playground.continue_to_quiz') }}</span>
                            </button>
                        @endif

                        @if ($nextLessonSlug)
                            <a x-show="graderPassed" href="{{ route('lessons.show', $nextLessonSlug) }}"
                               class="inline-flex min-h-[32px] items-center gap-1 rounded-lg bg-primary px-3 py-1 text-xs font-semibold text-on-primary hover:bg-primary-hover transition-colors duration-150">
                                <span>{{ __('playground.next_lesson') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
                <p x-show="xpNotice" class="font-mono text-xs font-bold text-xp tabular-nums" x-text="xpNotice"></p>
                <p x-show="badgeNotice" class="font-mono text-xs font-bold text-secondary" x-text="badgeNotice"></p>
            </div>
        </template>

        {{-- Side-by-Side Comparison Panel on Mismatch --}}
        <template x-if="showCompare && graderPassed === false && expectedColumns.length > 0">
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-3 rounded-xl border border-border bg-surface p-3">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-danger">{{ __('playground.your_output') }}</span>
                        <span class="font-mono text-text-muted tabular-nums" x-text="rows.length + ' x ' + columns.length"></span>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-border bg-bg max-h-48">
                        <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                            <thead class="bg-surface-elevated border-b border-border text-text-muted">
                                <tr>
                                    <template x-for="col in columns" :key="'cmp-y-' + col">
                                        <th class="px-2.5 py-1.5 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                <template x-for="(row, rIdx) in rows.slice(0, 8)" :key="'cmp-yr-' + rIdx">
                                    <tr>
                                        <template x-for="(cell, cIdx) in row" :key="'cmp-yc-' + cIdx">
                                            <td class="px-2.5 py-1.5 whitespace-nowrap text-text" translate="no" x-text="cell === null ? 'NULL' : cell"></td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="space-y-1.5 min-w-0">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-success">{{ __('playground.tab_expected') }}</span>
                        <span class="font-mono text-text-muted tabular-nums" x-text="expectedRows.length + ' x ' + expectedColumns.length"></span>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-border bg-bg max-h-48">
                        <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                            <thead class="bg-surface-elevated border-b border-border text-text-muted">
                                <tr>
                                    <template x-for="col in expectedColumns" :key="'cmp-e-' + col">
                                        <th class="px-2.5 py-1.5 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                <template x-for="(row, rIdx) in expectedRows.slice(0, 8)" :key="'cmp-er-' + rIdx">
                                    <tr>
                                        <template x-for="(cell, cIdx) in row" :key="'cmp-ec-' + cIdx">
                                            <td class="px-2.5 py-1.5 whitespace-nowrap text-text" translate="no" x-text="cell === null ? 'NULL' : cell"></td>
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
                <div class="rounded-xl border border-warning/35 bg-warning/[0.07] p-3 text-xs text-text leading-relaxed">
                    <span class="font-bold text-warning uppercase text-xs block mb-0.5">{{ __('playground.friendly_hint') }}</span>
                    <span x-text="errorHint"></span>
                </div>
            </div>
        </template>

        <template x-if="!errorRaw && columns.length > 0">
            <div class="space-y-2">
                {{-- Interactive Filter & Copy Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="relative flex-1 min-w-[160px] max-w-xs">
                        <svg class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search"
                               x-model="resultFilter"
                               placeholder="{{ __('playground.filter_results') }}"
                               aria-label="{{ __('playground.filter_results') }}"
                               class="w-full min-h-[32px] rounded-lg border border-border bg-surface pl-8 pr-2.5 py-1 text-xs text-text placeholder:text-text-muted focus:border-primary focus:outline-none" />
                    </div>

                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-mono text-text-muted tabular-nums"
                              x-text="@js(__('playground.showing_rows', ['shown' => '__S__', 'total' => '__T__'])).replace('__S__', displayedRows.length).replace('__T__', rows.length)"></span>
                        <button type="button"
                                x-on:click="copySql()"
                                class="inline-flex min-h-[30px] items-center rounded-lg border border-border bg-surface px-2 py-1 text-xs font-semibold text-text-muted hover:border-primary hover:text-text transition-colors cursor-pointer">
                            <span x-text="copiedSql ? @js(__('playground.copied')) : @js(__('playground.copy_sql'))"></span>
                        </button>
                    </div>
                </div>

                <div class="overflow-auto max-h-[min(360px,42vh)] rounded-xl border border-border" role="region" aria-label="{{ __('playground.tab_output') }}" tabindex="0">
                    <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                        <thead class="sticky top-0 z-10 bg-surface-elevated border-b border-border text-text-muted">
                            <tr>
                                <th scope="col" class="w-10 px-3 py-2 font-semibold text-right border-r border-border">#</th>
                                <template x-for="(col, cIdx) in columns" :key="col + '-' + cIdx">
                                    <th scope="col" :aria-sort="getAriaSort(cIdx)" class="p-0 whitespace-nowrap">
                                        <button type="button"
                                                aria-description="{{ __('playground.sortable_column') }}"
                                                x-on:click="toggleSort(cIdx)"
                                                class="w-full min-h-[34px] px-3 py-2 inline-flex items-center justify-between gap-1.5 font-semibold text-left hover:text-text focus-visible:outline-2 focus-visible:outline-primary cursor-pointer">
                                            <span translate="no" x-text="col"></span>
                                            <span class="inline-flex flex-col leading-none opacity-45" aria-hidden="true">
                                                <svg class="sort-ind-asc h-2.5 w-2.5 -mb-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 6l6 8H6z"/></svg>
                                                <svg class="sort-ind-desc h-2.5 w-2.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 18l-6-8h12z"/></svg>
                                            </span>
                                        </button>
                                    </th>
                                </template>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <template x-for="(row, rIdx) in displayedRows" :key="resultRev + '-' + row._idx">
                                <tr class="pg-row-reveal odd:bg-surface/45 even:bg-bg hover:bg-primary/[0.06] transition-colors duration-100"
                                    :style="'--row-i:' + Math.min(rIdx, 14)">
                                    <td class="px-3 py-2 text-right text-text-muted border-r border-border select-none" x-text="row._idx + 1"></td>
                                    <template x-for="(cell, cIdx) in row.cells" :key="cIdx">
                                        <td class="px-3 py-2 whitespace-nowrap text-text cursor-pointer"
                                            x-on:click="copyCell(cell, resultRev + '-' + row._idx + '-' + cIdx)"
                                            translate="no">
                                            <template x-if="copiedCellKey === (resultRev + '-' + row._idx + '-' + cIdx)">
                                                <span class="rounded bg-success/15 px-1.5 py-0.5 font-sans text-xs font-semibold text-success">{{ __('playground.copied') }}</span>
                                            </template>
                                            <template x-if="copiedCellKey !== (resultRev + '-' + row._idx + '-' + cIdx) && cell === null">
                                                <span class="rounded border border-border/60 bg-surface-elevated px-1.5 py-0.5 italic text-xs font-semibold text-xp">NULL</span>
                                            </template>
                                            <template x-if="copiedCellKey !== (resultRev + '-' + row._idx + '-' + cIdx) && cell !== null">
                                                <span x-text="cell"></span>
                                            </template>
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
                    <circle cx="16" cy="42" r="5" fill="var(--color-surface)" stroke="var(--color-secondary)" stroke-width="1.6" />
                    <circle cx="112" cy="42" r="5" fill="var(--color-surface)" stroke="var(--color-primary)" stroke-width="1.6" />
                    <circle cx="64" cy="42" r="28" fill="none"
                            :stroke="ready ? 'var(--color-primary)' : 'var(--color-secondary)'"
                            stroke-width="1.8"
                            stroke-dasharray="6 5"
                            :class="ready ? 'opacity-65' : 'svg-engine-orbit'" />
                    <circle cx="64" cy="42" r="20" fill="var(--color-surface)" stroke="var(--color-border)" stroke-width="1.5" />
                    <polygon points="64,28 76,35 76,49 64,56 52,49 52,35" fill="color-mix(in srgb, var(--color-primary) 16%, transparent)" stroke="var(--color-primary)" stroke-width="1.7" />
                    <text x="64" y="45" text-anchor="middle" font-size="9" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace" fill="var(--color-text)" translate="no">PG17</text>
                </svg>

                <div class="space-y-1">
                    <p class="text-xs font-semibold text-text" x-text="ready ? @js(__('playground.empty_prompt')) : @js(__('playground.booting_banner'))"></p>
                    <p class="text-xs text-text-muted max-w-[44ch]">{{ __('playground.boot_status_subtitle') }}</p>
                </div>

                <button type="button"
                        x-on:click="runQuery()"
                        :disabled="!ready || running"
                        class="btn-game inline-flex min-h-[38px] items-center gap-2 rounded-xl border border-primary bg-primary px-4 py-1.5 text-xs font-bold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] disabled:opacity-50 cursor-pointer">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                    <span>{{ __('playground.run_starter_query') }}</span>
                </button>
            </div>
        </template>
    </div>

    {{-- Interactive Click-to-Insert Schema Explorer Tab (Reacts to live PGlite DDL changes) --}}
    <div x-show="activeTab === 'schema'" class="tab-panel-enter p-4 bg-bg space-y-3">
        <template x-if="schemaTables.length === 0">
            <p class="text-xs text-text-muted">{{ __('playground.schema_empty') }}</p>
        </template>

        <template x-if="schemaTables.length > 0">
            <div class="space-y-3">
                <p class="text-xs text-text-muted">{{ __('playground.click_to_insert') }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <template x-for="table in schemaTables" :key="table.table">
                        <div class="rounded-xl border border-border bg-surface overflow-hidden">
                            <div class="flex items-center justify-between gap-2 border-b border-border bg-secondary/[0.08] px-3.5 py-2.5">
                                <button type="button"
                                        x-on:click="insertSnippet(table.table, table.table)"
                                        class="font-mono text-xs font-bold text-secondary hover:underline truncate cursor-pointer"
                                        translate="no"
                                        x-text="table.table"></button>
                                <button type="button"
                                        x-on:click="loadAndRun('SELECT * FROM ' + table.table + ' LIMIT 10;')"
                                        class="shrink-0 rounded-lg border border-secondary/30 bg-bg px-2.5 py-1 font-mono text-xs font-bold text-secondary hover:bg-secondary hover:text-on-secondary transition-colors duration-150 cursor-pointer">
                                    {{ __('playground.preview_table') }}
                                </button>
                            </div>
                            <ul class="divide-y divide-border/60 px-3.5 py-1 font-mono text-xs text-text-muted">
                                <template x-for="col in (table.columns || [])" :key="table.table + '-' + col.name">
                                    <li class="flex items-center justify-between gap-2 py-1.5">
                                        <button type="button"
                                                x-on:click="insertSnippet(col.name, col.name)"
                                                class="text-text hover:text-primary truncate text-left cursor-pointer"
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
        </template>
    </div>

    {{-- Expected Output Tab --}}
    <div x-show="activeTab === 'expected'" class="tab-panel-enter p-4 bg-bg overflow-auto max-h-[min(420px,50vh)]">
        <template x-if="expectedColumns.length > 0">
            <div class="overflow-x-auto rounded-xl border border-border">
                <table class="w-full text-left border-collapse font-mono text-xs tabular-nums">
                    <thead class="sticky top-0 z-10 bg-surface-elevated border-b border-border text-text-muted">
                        <tr>
                            <th scope="col" class="w-10 px-3 py-2 font-semibold text-right border-r border-border">#</th>
                            <template x-for="col in expectedColumns" :key="col">
                                <th scope="col" class="px-3 py-2 font-semibold whitespace-nowrap" translate="no" x-text="col"></th>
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
