<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-border pb-5">
        <div class="space-y-1.5 max-w-[68ch]">
            <p class="section-label text-secondary">01 &mdash; 05 / {{ __('nav.journey') }}</p>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-text">{{ __('curriculum.roadmap_title') }}</h1>
            <p class="text-sm sm:text-base text-text-muted">{{ __('curriculum.roadmap_subtitle') }}</p>
        </div>

        <div class="inline-flex shrink-0 rounded-xl border border-border bg-surface p-1 self-start"
             role="group"
             aria-label="{{ __('curriculum.view_mode_label') }}">
            <button type="button"
                    wire:click="setViewMode('winding')"
                    aria-pressed="{{ $viewMode === 'winding' ? 'true' : 'false' }}"
                    class="inline-flex min-h-[40px] items-center gap-1.5 whitespace-nowrap rounded-lg px-3.5 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $viewMode === 'winding' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19c4 0 4-6 8-6s4-6 8-6"/><circle cx="4" cy="19" r="2"/><circle cx="20" cy="7" r="2"/></svg>
                <span>{{ __('curriculum.view_winding') }}</span>
            </button>
            <button type="button"
                    wire:click="setViewMode('list')"
                    aria-pressed="{{ $viewMode === 'list' ? 'true' : 'false' }}"
                    class="inline-flex min-h-[40px] items-center gap-1.5 whitespace-nowrap rounded-lg px-3.5 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $viewMode === 'list' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>
                <span>{{ __('curriculum.view_list') }}</span>
            </button>
        </div>
    </div>

    @foreach ($levels as $level)
        @php
            $levelTotal = 0;
            $levelDone = 0;
            foreach ($level['modules'] ?? [] as $mod) {
                foreach ($mod['lessons'] ?? [] as $les) {
                    $levelTotal++;
                    if (($les['state'] ?? '') === 'completed') {
                        $levelDone++;
                    }
                }
            }
            $levelPercent = $levelTotal > 0 ? (int) round(($levelDone / $levelTotal) * 100) : 0;
        @endphp
        <section class="rounded-2xl border overflow-hidden {{ $level['is_published'] ? 'border-border bg-surface' : 'border-border/75 bg-bg/70' }}">
            <div class="p-6 space-y-4 {{ $level['is_published'] ? 'border-b border-border bg-bg/60' : '' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="space-y-1.5">
                        <span class="inline-flex items-center rounded-md border border-border bg-bg px-2.5 py-0.5 font-mono text-xs font-bold tracking-wider {{ $level['is_published'] ? 'text-secondary' : 'text-text-muted' }}">
                            LEVEL {{ $level['order'] }} / 05
                        </span>
                        <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text">{{ $level['title'] }}</h2>
                        <p class="text-sm text-text-muted max-w-[68ch] leading-relaxed">{{ $level['description'] }}</p>
                    </div>

                    @if ($level['is_published'])
                        <div class="text-right space-y-1">
                            <span class="inline-flex rounded-full border border-border bg-bg px-3 py-1 font-mono text-xs font-bold text-text tabular-nums">
                                {{ __('curriculum.lessons_count', ['done' => $levelDone, 'total' => $levelTotal]) }}
                            </span>
                        </div>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface-elevated px-3 py-1 font-mono text-xs font-semibold text-text-muted">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            {{ __('curriculum.coming_soon') }}
                        </span>
                    @endif
                </div>

                @if ($level['is_published'])
                    <div class="progress-bar-track w-full"
                         role="progressbar"
                         aria-label="{{ $level['title'] }}"
                         aria-valuenow="{{ $levelPercent }}"
                         aria-valuemin="0"
                         aria-valuemax="100">
                        <div class="progress-bar-fill bg-primary" style="width: {{ $levelPercent }}%"></div>
                    </div>
                @endif
            </div>

            @if ($level['is_published'])
                <div class="p-6 space-y-8">
                    @foreach ($level['modules'] as $mIdx => $module)
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-border bg-bg px-4 py-3">
                                <div class="space-y-0.5">
                                    <p class="section-label text-secondary">
                                        MODULE {{ str_pad((string) ($mIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <h3 class="font-display text-base font-extrabold text-text">{{ $module['title'] }}</h3>
                                    <p class="text-xs sm:text-sm text-text-muted max-w-[68ch]">{{ $module['description'] }}</p>
                                </div>
                                <span class="font-mono text-xs font-semibold text-text-muted tabular-nums">
                                    {{ count($module['lessons']) }}
                                </span>
                            </div>

                            @if ($viewMode === 'winding')
                                <div wire:key="winding-{{ $level['order'] }}-{{ $mIdx }}" class="tab-panel-enter flex flex-col items-stretch sm:items-center py-2">
                                    @foreach ($module['lessons'] as $idx => $lesson)
                                        @php
                                            $isEven = $idx % 2 === 0;
                                            $connectorDone = ($lesson['state'] ?? '') === 'completed';
                                        @endphp
                                        <div class="w-full sm:w-auto transition-transform duration-150 {{ $isEven ? 'sm:-translate-x-14' : 'sm:translate-x-14' }}">
                                            <x-journey-node
                                                :state="$lesson['state']"
                                                :href="route('lessons.show', $lesson['slug'])"
                                                :title="str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . '. ' . $lesson['title']"
                                                :xp="$lesson['xp_reward']"
                                                :stagger="$idx"
                                            />
                                        </div>

                                        @if (! $loop->last)
                                            {{-- Desktop / Tablet curved path connector --}}
                                            <div class="hidden sm:flex justify-center py-1 {{ $connectorDone ? 'text-success' : 'text-border' }}" aria-hidden="true">
                                                <svg class="h-10 w-36" viewBox="0 0 144 40" fill="none">
                                                    @if ($isEven)
                                                        <path d="M 24 2 C 24 22, 120 18, 120 38" stroke="currentColor" stroke-width="2.2" stroke-dasharray="5 5" stroke-linecap="round"/>
                                                    @else
                                                        <path d="M 120 2 C 120 22, 24 18, 24 38" stroke="currentColor" stroke-width="2.2" stroke-dasharray="5 5" stroke-linecap="round"/>
                                                    @endif
                                                </svg>
                                            </div>
                                            {{-- Mobile dotted vertical connector aligned to circular node center --}}
                                            <div class="sm:hidden flex items-center pl-[2.125rem] {{ $connectorDone ? 'text-success' : 'text-border' }}" aria-hidden="true">
                                                <svg class="h-7 w-4" viewBox="0 0 16 28" fill="none">
                                                    <line x1="8" y1="0" x2="8" y2="28" stroke="currentColor" stroke-width="2.2" stroke-dasharray="4 4" stroke-linecap="round"/>
                                                </svg>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <div wire:key="list-{{ $level['order'] }}-{{ $mIdx }}" class="tab-panel-enter divide-y divide-border rounded-xl border border-border bg-bg overflow-hidden">
                                    @foreach ($module['lessons'] as $idx => $lesson)
                                        <a href="{{ route('lessons.show', $lesson['slug']) }}"
                                           class="flex min-h-[54px] items-center justify-between gap-4 px-4 py-3.5 hover:bg-surface transition-colors duration-150">
                                            <div class="flex items-center gap-3.5 min-w-0">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg font-mono text-xs font-bold tabular-nums
                                                    {{ $lesson['state'] === 'completed' ? 'bg-success text-on-primary' : ($lesson['state'] === 'active' ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface-elevated text-text-muted') }}">
                                                    @if ($lesson['state'] === 'completed')
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                                    @else
                                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                                    @endif
                                                </span>
                                                <span class="font-semibold text-sm text-text truncate">{{ $lesson['title'] }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <span class="rounded-md bg-xp/15 px-2.5 py-0.5 font-mono text-xs text-xp font-bold tabular-nums">+{{ $lesson['xp_reward'] }} XP</span>
                                                @if ($lesson['state'] === 'completed')
                                                    <span class="rounded-full bg-success px-2.5 py-0.5 text-xs font-semibold text-on-primary">{{ __('curriculum.completed') }}</span>
                                                @elseif ($lesson['state'] === 'active')
                                                    <span class="rounded-full bg-primary px-2.5 py-0.5 text-xs font-semibold text-on-primary">{{ __('curriculum.active') }}</span>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endforeach
</div>
