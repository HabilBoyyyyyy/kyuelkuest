<div class="space-y-5"
     x-data="kyuelkuestPlaygroundCompanion({
         locale: @js($locale),
         erdNodes: @js($erdNodes),
         erdEdges: @js($erdEdges),
         erdHeight: @js($erdHeight),
         recipes: @js($recipes),
         tablesCountLabel: @js(__('playground.erd_tables_count', ['count' => '__N__']))
     })"
     x-on:playground-sql-context.window="handleSqlContext($event.detail)"
     x-on:playground-schema-updated.window="handleSchemaUpdated($event.detail)">

    {{-- Clean Header & Dataset Switcher --}}
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-4 border-b border-border pb-5">
        <div class="space-y-1.5 max-w-[66ch]">
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-text">{{ __('playground.title') }}</h1>
            <p class="text-sm sm:text-base text-text-muted">{{ __('playground.subtitle') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="flex flex-wrap items-center gap-2"
                 role="group"
                 aria-label="{{ __('playground.choose_dataset') }}">
                @foreach ($datasets as $ds)
                    @php
                        $isSelected = $activeDataset && $activeDataset->id === $ds->id;
                        $cleanName = str_replace(' (Original Synthetic)', '', $ds->name);
                        $tableTotal = $datasetTableCounts[$ds->id] ?? 0;
                    @endphp
                    <button
                        type="button"
                        wire:click="selectDataset({{ $ds->id }})"
                        aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                        class="inline-flex min-h-[38px] items-center gap-2 rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $isSelected ? 'border-primary bg-primary text-on-primary shadow-[0_2px_0_var(--color-primary-hover)]' : 'border-border bg-surface text-text-muted hover:border-primary hover:text-text' }}"
                    >
                        @if ($isSelected)
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        @endif
                        <span>{{ $cleanName }}</span>
                        <span class="rounded-md px-1.5 py-0.5 font-mono text-xs tabular-nums {{ $isSelected ? 'bg-bg/20 text-on-primary' : 'bg-bg text-text-muted' }}">{{ $tableTotal }}</span>
                    </button>
                @endforeach
            </div>

            <button
                type="button"
                x-on:click="erdExpanded = !erdExpanded"
                :aria-expanded="erdExpanded.toString()"
                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer"
                :class="erdExpanded ? 'border-secondary bg-secondary/12 text-secondary' : 'border-border bg-surface text-text-muted hover:border-secondary hover:text-text'"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="5" rx="1"/>
                    <rect x="14" y="3" width="7" height="5" rx="1"/>
                    <rect x="8.5" y="16" width="7" height="5" rx="1"/>
                    <path d="M6.5 8v3a1 1 0 0 0 1 1h9a1 1 0 0 0 1-1V8"/>
                    <line x1="12" y1="12" x2="12" y2="16"/>
                </svg>
                <span x-text="erdExpanded ? @js(__('playground.erd_collapse')) : @js(__('playground.erd_expand'))"></span>
            </button>
        </div>
    </div>

    {{-- Optional Full-Width Expanded Interactive SVG ERD --}}
    <div x-show="erdExpanded" x-cloak class="rounded-2xl border border-border bg-surface p-4 space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-display text-sm font-bold text-text">{{ __('playground.erd_heading') }}</h2>
                <p class="text-xs text-text-muted">{{ __('playground.erd_hint') }}</p>
            </div>
            <span class="rounded-lg border border-border bg-bg px-2.5 py-1 font-mono text-xs text-text-muted tabular-nums"
                  x-text="tablesCountLabel.replace('__N__', erdNodes.length)"></span>
        </div>

        <svg x-show="!schemaDirty" viewBox="0 0 560 {{ $erdHeight }}" class="w-full max-h-[340px] select-none" role="img" aria-label="{{ __('playground.erd_heading') }}">
            <defs>
                <marker id="erd-fk-arrow-wide" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                    <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-border)" />
                </marker>
                <marker id="erd-fk-arrow-wide-active" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                    <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-secondary)" />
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
                   x-on:click="$dispatch('load-and-run-sql', { sql: @js($edge['joinSql']) })"
                   x-on:keydown.enter.prevent="$dispatch('load-and-run-sql', { sql: @js($edge['joinSql']) })">
                    <path d="{{ $edge['path'] }}"
                          fill="none"
                          stroke-width="2"
                          :stroke="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-secondary)' : 'var(--color-border)'"
                          :marker-end="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'url(#erd-fk-arrow-wide-active)' : 'url(#erd-fk-arrow-wide)'"
                          :class="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'svg-pipe-flow-slow' : ''" />
                    <rect x="{{ $edge['midX'] - 20 }}" y="{{ $edge['midY'] - 10 }}" width="40" height="20" rx="6"
                          fill="var(--color-surface)"
                          :stroke="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-secondary)' : 'var(--color-border)'"
                          stroke-width="1.2" />
                    <text x="{{ $edge['midX'] }}" y="{{ $edge['midY'] + 3.5 }}" text-anchor="middle" font-size="9.5" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                          :fill="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-secondary)' : 'var(--color-text-muted)'" translate="no">JOIN</text>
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
                   x-on:click="$dispatch('load-and-run-sql', { sql: @js($previewSql) })"
                   x-on:keydown.enter.prevent="$dispatch('load-and-run-sql', { sql: @js($previewSql) })">
                    <rect x="{{ $node['x'] }}" y="{{ $node['y'] }}" width="{{ $node['w'] }}" height="{{ $node['h'] }}" rx="12"
                          :fill="activeTables.includes(@js($tbl)) ? 'color-mix(in srgb, var(--color-primary) 10%, var(--color-bg))' : 'var(--color-bg)'"
                          :stroke="activeTables.includes(@js($tbl)) ? 'var(--color-primary)' : 'var(--color-border)'"
                          :stroke-width="activeTables.includes(@js($tbl)) ? '2.2' : '1.4'" />
                    <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 22 }}" text-anchor="middle" font-size="11.5" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace"
                          :fill="activeTables.includes(@js($tbl)) ? 'var(--color-primary)' : 'var(--color-text)'" translate="no">{{ \Illuminate\Support\Str::limit($tbl, 15, '...') }}</text>
                    <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 40 }}" text-anchor="middle" font-size="9.5"
                          fill="var(--color-text-muted)" translate="no">{{ implode(', ', array_slice($node['previewCols'], 0, 2)) }}</text>
                </g>
            @endforeach
        </svg>

        <div x-show="schemaDirty"
             x-html="schemaDirty ? renderErdSvg('wide') : ''"
             x-on:click="handleErdAction($event)"
             x-on:keydown.enter.prevent="handleErdAction($event)"></div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_320px] gap-6 items-start">
        <div class="min-w-0">
            @if ($activeDataset)
                <livewire:playground.sql-playground
                    :dataset-id="$activeDataset->id"
                    :key="'standalone-ds-' . $activeDataset->id"
                />
            @endif
        </div>

        {{-- Interactive Companion Rail: Live ERD, Starter SQL Recipes & Shortcuts --}}
        <aside class="space-y-4">
            {{-- Card 1: Live Dataset SVG ERD --}}
            <section class="rounded-2xl border border-border bg-surface p-4 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-display text-sm font-bold text-text">{{ __('playground.erd_heading') }}</h2>
                    <span class="rounded-md bg-bg px-2 py-0.5 font-mono text-xs text-text-muted tabular-nums"
                          x-text="tablesCountLabel.replace('__N__', erdNodes.length)"></span>
                </div>
                <p class="text-xs text-text-muted leading-relaxed">{{ __('playground.erd_hint') }}</p>

                <svg x-show="!schemaDirty" viewBox="0 0 560 {{ $erdHeight }}" class="w-full h-auto select-none" role="img" aria-label="{{ __('playground.erd_heading') }}">
                    <defs>
                        <marker id="erd-fk-arrow-rail" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-border)" />
                        </marker>
                        <marker id="erd-fk-arrow-rail-active" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-secondary)" />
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
                           x-on:click="$dispatch('load-and-run-sql', { sql: @js($edge['joinSql']) })"
                           x-on:keydown.enter.prevent="$dispatch('load-and-run-sql', { sql: @js($edge['joinSql']) })">
                            <path d="{{ $edge['path'] }}"
                                  fill="none"
                                  stroke-width="2"
                                  :stroke="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-secondary)' : 'var(--color-border)'"
                                  :marker-end="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'url(#erd-fk-arrow-rail-active)' : 'url(#erd-fk-arrow-rail)'"
                                  :class="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'svg-pipe-flow-slow' : ''" />
                            <rect x="{{ $edge['midX'] - 20 }}" y="{{ $edge['midY'] - 10 }}" width="40" height="20" rx="6"
                                  fill="var(--color-surface)"
                                  :stroke="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-secondary)' : 'var(--color-border)'"
                                  stroke-width="1.2" />
                            <text x="{{ $edge['midX'] }}" y="{{ $edge['midY'] + 3.5 }}" text-anchor="middle" font-size="9.5" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace"
                                  :fill="(activeTables.includes(@js($fromT)) || activeTables.includes(@js($toT))) ? 'var(--color-secondary)' : 'var(--color-text-muted)'" translate="no">JOIN</text>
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
                           x-on:click="$dispatch('load-and-run-sql', { sql: @js($previewSql) })"
                           x-on:keydown.enter.prevent="$dispatch('load-and-run-sql', { sql: @js($previewSql) })">
                            <rect x="{{ $node['x'] }}" y="{{ $node['y'] }}" width="{{ $node['w'] }}" height="{{ $node['h'] }}" rx="12"
                                  :fill="activeTables.includes(@js($tbl)) ? 'color-mix(in srgb, var(--color-primary) 10%, var(--color-bg))' : 'var(--color-bg)'"
                                  :stroke="activeTables.includes(@js($tbl)) ? 'var(--color-primary)' : 'var(--color-border)'"
                                  :stroke-width="activeTables.includes(@js($tbl)) ? '2.2' : '1.4'" />
                            <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 22 }}" text-anchor="middle" font-size="11.5" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace"
                                  :fill="activeTables.includes(@js($tbl)) ? 'var(--color-primary)' : 'var(--color-text)'" translate="no">{{ \Illuminate\Support\Str::limit($tbl, 15, '...') }}</text>
                            <text x="{{ $node['cx'] }}" y="{{ $node['y'] + 40 }}" text-anchor="middle" font-size="9.5"
                                  fill="var(--color-text-muted)" translate="no">{{ $node['colCount'] }} cols</text>
                        </g>
                    @endforeach
                </svg>

                <div x-show="schemaDirty"
                     x-html="schemaDirty ? renderErdSvg('rail') : ''"
                     x-on:click="handleErdAction($event)"
                     x-on:keydown.enter.prevent="handleErdAction($event)"></div>
            </section>

            {{-- Card 2: Starter SQL Recipes (Auto-generated from live schema) --}}
            <section class="rounded-2xl border border-border bg-surface p-4 space-y-2.5">
                <h2 class="font-display text-sm font-bold text-text">{{ __('playground.recipes_heading') }}</h2>
                <div class="space-y-2">
                    <template x-for="(recipe, rIdx) in recipes" :key="rIdx + '-' + recipe.title">
                        <button type="button"
                                x-on:click="$dispatch('load-and-run-sql', { sql: recipe.sql })"
                                class="w-full text-left rounded-xl border border-border bg-bg p-3 hover:border-primary transition-colors duration-150 cursor-pointer space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-text" x-text="recipe.title"></span>
                                <span class="rounded-md bg-secondary/12 px-2 py-0.5 font-mono text-xs font-bold text-secondary shrink-0" translate="no" x-text="recipe.badge"></span>
                            </div>
                            <pre class="font-mono text-xs text-text-muted truncate" translate="no" x-text="firstLine(recipe.sql)"></pre>
                        </button>
                    </template>
                </div>
            </section>

            {{-- Card 3: Dataset Info & Keyboard Shortcuts --}}
            @if ($activeDataset)
                <section class="rounded-2xl border border-border bg-surface p-4 space-y-3">
                    <h2 class="font-display text-sm font-bold text-text">{{ __('playground.shortcuts_heading') }}</h2>
                    @if ($activeDataset->attribution_text)
                        <p class="text-xs text-text-muted leading-relaxed">{{ $activeDataset->attribution_text }}</p>
                    @endif
                    <div class="space-y-1.5 border-t border-border pt-2.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-text-muted">{{ __('playground.shortcut_run') }}</span>
                            <kbd class="rounded-md border border-border bg-bg px-2 py-0.5 font-mono text-xs text-text" translate="no">Ctrl / Cmd + Enter</kbd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-text-muted">{{ __('playground.shortcut_complete') }}</span>
                            <kbd class="rounded-md border border-border bg-bg px-2 py-0.5 font-mono text-xs text-text" translate="no">Ctrl + Space</kbd>
                        </div>
                    </div>
                </section>
            @endif
        </aside>
    </div>
</div>
