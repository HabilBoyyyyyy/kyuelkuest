<div
    x-data="kyuelkuestPlayground({
        locale: @js(app()->getLocale()),
        setupSql: @js($dataset?->setup_sql ?? ''),
        starterSql: @js($initialSql),
        labels: {
            resetDone: @js(__('playground.reset_done')),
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
        </div>
    </div>

    {{-- CodeMirror 6 Mount Container (wire:ignore prevents Livewire from destroying the editor) --}}
    <div wire:ignore x-ref="editorHost" class="border-b border-border bg-bg"></div>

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
        </div>

        <span x-show="durationMs !== null" class="font-mono text-[11px] text-text-muted tabular-nums" x-text="durationMs + ' ms'"></span>
    </div>

    {{-- Output & Error Drawer --}}
    <div x-show="activeTab === 'output'" aria-live="polite" class="p-4 min-h-[180px] max-h-[340px] overflow-auto bg-bg space-y-3">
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
</div>
