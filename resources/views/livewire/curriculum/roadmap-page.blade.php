<div
    x-data="{
        previewSlug: {{ \Illuminate\Support\Js::from($activeLesson['slug'] ?? '') }},
        lessons: {{ \Illuminate\Support\Js::from($allLessonsFlat) }},
        get current() {
            return this.lessons[this.previewSlug] || Object.values(this.lessons)[0] || null;
        },
        selectLesson(slug) {
            if (this.lessons[slug]) {
                this.previewSlug = slug;
            }
        }
    }"
    class="space-y-6"
>
    {{-- Page Header & Layout Toggle (no stacked uppercase eyebrow) --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-border pb-5">
        <div class="space-y-1 max-w-[68ch]">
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

    {{-- Interactive Filter Bar: Level Scope Strip + Search + Status --}}
    <div class="space-y-3">
        <div class="roadmap-level-strip pb-1" role="group" aria-label="{{ __('curriculum.level_map_heading') }}">
            <button type="button"
                    wire:click="selectLevel('all')"
                    aria-pressed="{{ $selectedLevel === 'all' ? 'true' : 'false' }}"
                    class="inline-flex min-h-[36px] items-center gap-2 rounded-xl border px-3 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $selectedLevel === 'all' ? 'border-primary bg-primary text-on-primary shadow-xs' : 'border-border bg-surface text-text hover:border-primary/60' }}">
                <span>{{ __('curriculum.all_levels') }}</span>
                <span class="font-mono tabular-nums opacity-85">({{ $completedLessons }}/{{ $totalLessons }})</span>
            </button>

            @foreach ($levelSummaries as $summary)
                @if ($summary['is_published'])
                    @php $isSel = $selectedLevel === $summary['slug']; @endphp
                    <button type="button"
                            wire:click="selectLevel('{{ $summary['slug'] }}')"
                            aria-pressed="{{ $isSel ? 'true' : 'false' }}"
                            class="inline-flex min-h-[36px] items-center gap-2 rounded-xl border px-3 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $isSel ? 'border-primary bg-primary text-on-primary shadow-xs' : 'border-border bg-surface text-text hover:border-primary/60' }}">
                        <span class="font-mono font-bold tabular-nums {{ $isSel ? 'text-on-primary' : 'text-secondary' }}">{{ $summary['order'] }}</span>
                        <span class="max-w-[160px] truncate">{{ $summary['title'] }}</span>
                        <span class="font-mono tabular-nums opacity-80">{{ $summary['done'] }}/{{ $summary['total'] }}</span>
                    </button>
                @endif
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div class="relative flex-1 max-w-md">
                <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search"
                       wire:model.live.debounce.200ms="search"
                       placeholder="{{ __('curriculum.search_placeholder') }}"
                       aria-label="{{ __('curriculum.search_placeholder') }}"
                       class="w-full min-h-[38px] rounded-xl border border-border bg-bg pl-9 pr-3 py-1.5 text-xs sm:text-sm text-text placeholder:text-text-muted focus:border-primary focus:outline-none" />
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                <div class="inline-flex rounded-xl border border-border bg-surface p-0.5 text-xs" role="group" aria-label="{{ __('curriculum.view_mode_label') }}">
                    @foreach (['all' => __('curriculum.filter_all'), 'todo' => __('curriculum.filter_todo'), 'completed' => __('curriculum.filter_completed')] as $key => $label)
                        <button type="button"
                                wire:click="setStatusFilter('{{ $key }}')"
                                aria-pressed="{{ $statusFilter === $key ? 'true' : 'false' }}"
                                class="rounded-lg px-2.5 py-1.5 font-semibold transition-colors cursor-pointer {{ $statusFilter === $key ? 'bg-secondary text-on-secondary' : 'text-text-muted hover:text-text' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                @if ($hasActiveFilter)
                    <button type="button"
                            wire:click="resetFilters"
                            class="inline-flex min-h-[34px] items-center rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-primary hover:text-primary transition-colors cursor-pointer">
                        {{ __('curriculum.reset_filters') }}
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Level Sections --}}
    <div class="space-y-10">
        @forelse ($levels as $level)
            @if ($viewMode === 'winding')
                {{-- Winding Path: Open Chapter Banner + Drafted Blueprint Map Stage --}}
                <section id="level-{{ $level['slug'] }}"
                         wire:key="roadmap-level-{{ $level['slug'] }}"
                         class="space-y-4 overflow-visible">
                    {{-- Chapter Banner (integrated editorial numeral + title + SQL concept chips) --}}
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0 max-w-[68ch]">
                                <span class="font-mono text-2xl sm:text-3xl font-extrabold leading-none tabular-nums pt-0.5 {{ $level['is_published'] ? 'text-primary' : 'text-text-muted' }}">
                                    {{ $level['order'] }}
                                </span>
                                <div class="space-y-1.5 min-w-0">
                                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text leading-tight">{{ $level['title'] }}</h2>
                                    <p class="text-sm text-text-muted leading-relaxed">{{ $level['description'] }}</p>
                                    @if (! empty($level['concepts']))
                                        <div class="flex flex-wrap items-center gap-1.5 pt-0.5" translate="no">
                                            @foreach ($level['concepts'] as $concept)
                                                <span class="rounded-md border border-border bg-surface px-2 py-0.5 font-mono text-xs font-semibold text-text-muted">
                                                    {{ $concept }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if ($level['is_published'])
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="inline-flex rounded-full border border-border bg-surface px-3 py-1 font-mono text-xs font-bold text-text tabular-nums">
                                        {{ __('curriculum.lessons_count', ['done' => $level['done'], 'total' => $level['total']]) }}
                                    </span>
                                    <span class="font-mono text-xs font-bold tabular-nums {{ $level['percent'] >= 100 ? 'text-success' : 'text-primary' }}">
                                        {{ $level['percent'] }}%
                                    </span>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface-elevated px-3 py-1 font-mono text-xs font-semibold text-text-muted shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    {{ __('curriculum.coming_soon') }}
                                </span>
                            @endif
                        </div>

                        @if ($level['is_published'])
                            <progress class="kk-progress w-full"
                                      max="100"
                                      value="{{ $level['percent'] }}"
                                      style="--progress-fill: {{ $level['percent'] >= 100 ? 'var(--color-success)' : 'var(--color-primary)' }}"
                                      aria-label="{{ $level['title'] }}">
                            </progress>
                        @endif
                    </div>

                    @if ($level['is_published'])
                        {{-- Crafted Expedition Blueprint Map Stage --}}
                        <div class="roadmap-map-stage rounded-2xl border border-border/80 px-3 sm:px-8 py-6 sm:py-8 overflow-visible">
                            <div wire:key="winding-{{ $level['order'] }}" class="tab-panel-enter w-[272px] mx-auto">
                                @php $globalIdx = 0; @endphp
                                @foreach ($level['modules'] as $mIdx => $module)
                                    @php
                                        $modAllDone = $module['total'] > 0 && $module['done'] >= $module['total'];
                                        $firstLane = ($globalIdx % 2 === 0) ? 'left' : 'right';
                                        $firstTargetX = $firstLane === 'left' ? 60 : 212;
                                        $firstLessonState = $module['lessons'][0]['state'] ?? 'available';
                                    @endphp

                                    @if ($mIdx > 0)
                                        @php
                                            $prevLane = (($globalIdx - 1) % 2 === 0) ? 'left' : 'right';
                                            $prevX = $prevLane === 'left' ? 60 : 212;
                                            $bridgeTopD = "M {$prevX} 0 C {$prevX} 18, 136 16, 136 34";
                                            $prevCompleted = ($prevLessonState ?? '') === 'completed';
                                        @endphp
                                        <div class="w-[272px]" aria-hidden="true">
                                            <svg class="h-9 w-[272px] block" viewBox="0 0 272 36" fill="none">
                                                <path d="{{ $bridgeTopD }}" stroke="var(--color-border)" stroke-width="10" stroke-linecap="round" opacity="0.4" />
                                                <path d="{{ $bridgeTopD }}" stroke="var(--color-bg)" stroke-width="7" stroke-linecap="round" />
                                                <path d="{{ $bridgeTopD }}"
                                                      stroke="{{ $prevCompleted ? 'var(--color-success)' : 'var(--color-border)' }}"
                                                      stroke-width="{{ $prevCompleted ? '3' : '2.4' }}"
                                                      @if(! $prevCompleted) stroke-dasharray="5 5" @endif
                                                      stroke-linecap="round" />
                                            </svg>
                                        </div>
                                    @endif

                                    {{-- Centered Module Checkpoint Bridge along the winding spine --}}
                                    <div class="flex justify-center">
                                        <div class="inline-flex items-center gap-2.5 rounded-full border {{ $modAllDone ? 'border-success/50' : 'border-border' }} bg-bg px-3.5 py-1.5 shadow-xs max-w-[268px]">
                                            <span class="font-mono text-xs font-bold tabular-nums {{ $modAllDone ? 'text-success' : 'text-secondary' }}">
                                                {{ str_pad((string) ($mIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="text-xs font-bold text-text truncate">{{ $module['title'] }}</span>
                                            <span class="font-mono text-xs text-text-muted tabular-nums shrink-0">{{ $module['done'] }}/{{ $module['total'] }}</span>
                                        </div>
                                    </div>

                                    {{-- Bridge-to-first-hexagon pipeline entry --}}
                                    @php
                                        $bridgeBotD = "M 136 2 C 136 18, {$firstTargetX} 16, {$firstTargetX} 34";
                                        $entryActive = $firstLessonState === 'active';
                                        $entryDone = $firstLessonState === 'completed';
                                    @endphp
                                    <div class="w-[272px]" aria-hidden="true">
                                        <svg class="h-9 w-[272px] block" viewBox="0 0 272 36" fill="none">
                                            <path d="{{ $bridgeBotD }}" stroke="var(--color-border)" stroke-width="10" stroke-linecap="round" opacity="0.4" />
                                            <path d="{{ $bridgeBotD }}" stroke="var(--color-bg)" stroke-width="7" stroke-linecap="round" />
                                            <path d="{{ $bridgeBotD }}"
                                                  stroke="{{ $entryDone ? 'var(--color-success)' : ($entryActive ? 'var(--color-primary)' : 'var(--color-border)') }}"
                                                  stroke-width="{{ ($entryDone || $entryActive) ? '3' : '2.4' }}"
                                                  @if(! $entryDone) stroke-dasharray="5 5" @endif
                                                  stroke-linecap="round" />
                                            <circle cx="{{ $firstTargetX }}" cy="33" r="3.5" fill="{{ $entryDone ? 'var(--color-success)' : ($entryActive ? 'var(--color-primary)' : 'var(--color-border)') }}" />
                                        </svg>
                                    </div>

                                    @foreach ($module['lessons'] as $idx => $lesson)
                                        @php
                                            $isEven = $globalIdx % 2 === 0;
                                            $lane = $isEven ? 'left' : 'right';
                                            $connectorDone = $lesson['state'] === 'completed';
                                            $nextLessonItem = $module['lessons'][$idx + 1] ?? null;
                                            $nextIsActive = ($nextLessonItem['state'] ?? '') === 'active';
                                            $prevLessonState = $lesson['state'];
                                        @endphp
                                        <x-journey-node
                                            :state="$lesson['state']"
                                            :href="route('lessons.show', $lesson['slug'])"
                                            :slug="$lesson['slug']"
                                            :stepCode="$lesson['step_code']"
                                            :title="$lesson['title']"
                                            :moduleTitle="$module['title']"
                                            :xp="$lesson['xp_reward']"
                                            :exercisesCount="$lesson['exercises_count']"
                                            :exercisesSolved="$lesson['exercises_solved']"
                                            :quizCount="$lesson['quiz_count']"
                                            :quizPassed="$lesson['quiz_passed']"
                                            :isInProgress="$lesson['is_in_progress']"
                                            :isFallback="$lesson['is_fallback']"
                                            :iconKey="$lesson['icon_key']"
                                            :progressPercent="$lesson['progress_percent']"
                                            :lane="$lane"
                                            :stagger="$idx"
                                        />

                                        @if (! $loop->last)
                                            @php
                                                $startX = $isEven ? 60 : 212;
                                                $endX = $isEven ? 212 : 60;
                                                $curveD = "M {$startX} 4 C {$startX} 28, {$endX} 28, {$endX} 52";
                                                $pipeColor = $connectorDone
                                                    ? 'var(--color-success)'
                                                    : ($nextIsActive ? 'var(--color-primary)' : 'var(--color-border)');
                                            @endphp
                                            {{-- Dual-Layer Database Pipeline Track (exact 60 <-> 212 centers) --}}
                                            <div class="w-[272px]" aria-hidden="true">
                                                <svg class="h-14 w-[272px] block" viewBox="0 0 272 56" fill="none">
                                                    {{-- Outer recessed channel --}}
                                                    <path d="{{ $curveD }}" stroke="var(--color-border)" stroke-width="11" stroke-linecap="round" opacity="0.45" />
                                                    <path d="{{ $curveD }}" stroke="var(--color-bg)" stroke-width="8" stroke-linecap="round" />

                                                    {{-- Active / completed / upcoming pipeline core --}}
                                                    <path d="{{ $curveD }}"
                                                          stroke="{{ $pipeColor }}"
                                                          stroke-width="{{ $connectorDone ? '3.4' : ($nextIsActive ? '3' : '2.4') }}"
                                                          @if(! $connectorDone) stroke-dasharray="6 5" @endif
                                                          stroke-linecap="round" />

                                                    {{-- Socket pins at hexagon entry & exit --}}
                                                    <circle cx="{{ $startX }}" cy="4" r="3.5" fill="{{ $pipeColor }}" />
                                                    <circle cx="{{ $endX }}" cy="52" r="3.5" fill="{{ $pipeColor }}" />

                                                    {{-- Midpoint directional chevron on completed or active-approach links --}}
                                                    @if ($connectorDone || $nextIsActive)
                                                        <path d="{{ $isEven ? 'M 132 24 L 139 28 L 132 32' : 'M 140 24 L 133 28 L 140 32' }}"
                                                              stroke="{{ $pipeColor }}"
                                                              stroke-width="2.2"
                                                              stroke-linecap="round"
                                                              stroke-linejoin="round" />
                                                    @endif
                                                </svg>
                                            </div>
                                        @endif

                                        @php $globalIdx++; @endphp
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>
            @else
                {{-- Structured List View: Clean Flat Editorial Syllabus (no eye icon, hover-synced preview) --}}
                <section id="level-{{ $level['slug'] }}"
                         wire:key="roadmap-level-{{ $level['slug'] }}"
                         class="rounded-2xl border overflow-hidden {{ $level['is_published'] ? 'border-border bg-surface' : 'border-border/75 bg-bg/70' }}">
                    <div class="p-5 sm:p-6 space-y-4 {{ $level['is_published'] ? 'border-b border-border bg-bg/70' : '' }}">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0 max-w-[68ch]">
                                <span class="font-mono text-2xl sm:text-3xl font-extrabold leading-none tabular-nums pt-0.5 {{ $level['is_published'] ? 'text-primary' : 'text-text-muted' }}">
                                    {{ $level['order'] }}
                                </span>
                                <div class="space-y-1.5 min-w-0">
                                    <h2 class="font-display text-xl sm:text-2xl font-extrabold text-text leading-tight">{{ $level['title'] }}</h2>
                                    <p class="text-sm text-text-muted leading-relaxed">{{ $level['description'] }}</p>
                                    @if (! empty($level['concepts']))
                                        <div class="flex flex-wrap items-center gap-1.5 pt-0.5" translate="no">
                                            @foreach ($level['concepts'] as $concept)
                                                <span class="rounded-md border border-border bg-surface px-2 py-0.5 font-mono text-xs font-semibold text-text-muted">
                                                    {{ $concept }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if ($level['is_published'])
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="inline-flex rounded-full border border-border bg-bg px-3 py-1 font-mono text-xs font-bold text-text tabular-nums">
                                        {{ __('curriculum.lessons_count', ['done' => $level['done'], 'total' => $level['total']]) }}
                                    </span>
                                    <span class="font-mono text-xs font-bold tabular-nums {{ $level['percent'] >= 100 ? 'text-success' : 'text-primary' }}">
                                        {{ $level['percent'] }}%
                                    </span>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface-elevated px-3 py-1 font-mono text-xs font-semibold text-text-muted shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    {{ __('curriculum.coming_soon') }}
                                </span>
                            @endif
                        </div>

                        @if ($level['is_published'])
                            <progress class="kk-progress w-full"
                                      max="100"
                                      value="{{ $level['percent'] }}"
                                      style="--progress-fill: {{ $level['percent'] >= 100 ? 'var(--color-success)' : 'var(--color-primary)' }}"
                                      aria-label="{{ $level['title'] }}">
                            </progress>
                        @endif
                    </div>

                    @if ($level['is_published'])
                        <div class="tab-panel-enter">
                            @foreach ($level['modules'] as $mIdx => $module)
                                <div wire:key="list-{{ $level['order'] }}-{{ $mIdx }}">
                                    <div class="flex flex-wrap items-center justify-between gap-2 bg-surface-elevated/60 px-5 sm:px-6 py-2.5 border-y border-border first:border-t-0">
                                        <div class="flex items-baseline gap-2.5 min-w-0">
                                            <span class="font-mono text-xs font-bold text-secondary tabular-nums shrink-0">
                                                {{ str_pad((string) ($mIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <h3 class="font-display text-sm sm:text-base font-extrabold text-text truncate">{{ $module['title'] }}</h3>
                                        </div>
                                        <span class="font-mono text-xs font-semibold text-text-muted tabular-nums shrink-0">
                                            {{ __('curriculum.module_progress', ['done' => $module['done'], 'total' => $module['total']]) }}
                                        </span>
                                    </div>

                                    <ul class="divide-y divide-border bg-bg">
                                        @foreach ($module['lessons'] as $lesson)
                                            @php
                                                $isActive = $lesson['state'] === 'active';
                                                $isDone = $lesson['state'] === 'completed';
                                                $practiceDone = $lesson['exercises_count'] > 0 && $lesson['exercises_solved'] >= $lesson['exercises_count'];
                                            @endphp
                                            <li x-on:mouseenter="selectLesson('{{ $lesson['slug'] }}')"
                                                x-on:focusin="selectLesson('{{ $lesson['slug'] }}')"
                                                :class="previewSlug === '{{ $lesson['slug'] }}' ? 'bg-surface/90' : ''"
                                                class="transition-colors duration-150 {{ $isActive ? 'border-l-4 border-l-primary bg-primary/[0.05]' : 'hover:bg-surface/80' }}">
                                                <a href="{{ route('lessons.show', $lesson['slug']) }}"
                                                   class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5">
                                                    <div class="flex items-center gap-3.5 min-w-0 flex-1">
                                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg font-mono text-xs font-bold tabular-nums
                                                            {{ $isDone ? 'bg-success text-on-primary' : ($isActive ? 'bg-primary text-on-primary shadow-xs' : ($lesson['is_in_progress'] ? 'bg-secondary/15 text-secondary border border-secondary/40' : 'bg-surface-elevated text-text-muted')) }}">
                                                            @if ($isDone)
                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                                            @elseif ($isActive)
                                                                <svg class="h-3.5 w-3.5 translate-x-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                                            @else
                                                                {{ $lesson['step_code'] }}
                                                            @endif
                                                        </span>

                                                        <div class="min-w-0 flex-1 space-y-0.5">
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <span class="font-semibold text-sm text-text truncate">{{ $lesson['title'] }}</span>
                                                                @if ($isActive)
                                                                    <span class="rounded-full bg-primary px-2 py-0.5 text-xs font-semibold text-on-primary">{{ __('curriculum.active') }}</span>
                                                                @elseif ($lesson['is_in_progress'])
                                                                    <span class="rounded-full bg-secondary/15 px-2 py-0.5 text-xs font-semibold text-secondary">{{ __('curriculum.in_progress') }}</span>
                                                                @endif
                                                                @if ($lesson['is_fallback'])
                                                                    <span class="rounded border border-border bg-surface-elevated px-1.5 py-0.5 font-mono text-xs font-semibold text-warning">{{ __('curriculum.en_fallback_badge') }}</span>
                                                                @endif
                                                            </div>
                                                            <p class="md:hidden font-mono text-xs text-text-muted tabular-nums">
                                                                @if ($lesson['exercises_count'] > 0)
                                                                    {{ __('curriculum.practice_label') }} {{ $lesson['exercises_solved'] }}/{{ $lesson['exercises_count'] }}
                                                                @endif
                                                                @if ($lesson['exercises_count'] > 0 && $lesson['quiz_count'] > 0)
                                                                    &middot;
                                                                @endif
                                                                @if ($lesson['quiz_count'] > 0)
                                                                    {{ $lesson['quiz_passed'] ? __('curriculum.quiz_passed_short') : __('curriculum.quiz_pending_short') }}
                                                                @endif
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center gap-2 shrink-0">
                                                        <div class="hidden md:flex items-center gap-2 font-mono text-xs text-text-muted tabular-nums mr-1">
                                                            @if ($lesson['exercises_count'] > 0)
                                                                <span class="inline-flex items-center gap-1 rounded-md border border-border bg-surface px-2 py-0.5 {{ $practiceDone ? 'border-success/40 text-success font-semibold' : '' }}">
                                                                    {{ __('curriculum.practice_label') }} {{ $lesson['exercises_solved'] }}/{{ $lesson['exercises_count'] }}
                                                                </span>
                                                            @endif
                                                            @if ($lesson['quiz_count'] > 0)
                                                                <span class="inline-flex items-center gap-1 rounded-md border border-border bg-surface px-2 py-0.5 {{ $lesson['quiz_passed'] ? 'border-success/40 text-success font-semibold' : '' }}">
                                                                    @if ($lesson['quiz_passed'])
                                                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                                                    @endif
                                                                    {{ __('curriculum.quiz_label') }}
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <span class="rounded-md bg-xp/15 px-2 py-0.5 font-mono text-xs text-xp font-bold tabular-nums">+{{ $lesson['xp_reward'] }} XP</span>

                                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-text-muted" aria-hidden="true">
                                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                                        </span>
                                                    </div>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif
        @empty
            <div class="rounded-2xl border border-border bg-surface p-8 text-center space-y-3">
                <p class="text-sm font-semibold text-text">{{ __('curriculum.no_matching_lessons') }}</p>
                <button type="button"
                        wire:click="resetFilters"
                        class="inline-flex min-h-[38px] items-center rounded-xl bg-primary px-4 py-2 text-xs font-bold text-on-primary hover:bg-primary-hover transition-colors cursor-pointer">
                    {{ __('curriculum.reset_filters') }}
                </button>
            </div>
        @endforelse
    </div>

    {{-- Right Companion Rail (Design System Layout B 3-Zone Shell) --}}
    <x-slot:aside>
        {{-- Card 1: Overall Journey Progress & Resume CTA --}}
        <section class="rounded-2xl border border-border bg-bg p-4 space-y-3.5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text">{{ __('curriculum.journey_summary') }}</h2>
                <span class="font-mono text-xs font-bold text-primary tabular-nums">{{ $overallPercent }}%</span>
            </div>

            <progress class="kk-progress w-full"
                      max="100"
                      value="{{ $overallPercent }}"
                      style="--progress-fill: {{ $overallPercent >= 100 ? 'var(--color-success)' : 'var(--color-primary)' }}"
                      aria-label="{{ __('curriculum.journey_summary') }}">
            </progress>

            <p class="font-mono text-xs text-text-muted tabular-nums">
                {{ __('curriculum.lessons_count', ['done' => $completedLessons, 'total' => $totalLessons]) }}
            </p>

            <div class="grid grid-cols-2 gap-2">
                <div class="rounded-xl border border-border bg-surface p-2.5 space-y-0.5">
                    <span class="text-xs text-text-muted">{{ __('curriculum.exercises_progress') }}</span>
                    <p class="font-mono text-sm font-bold text-text tabular-nums">{{ $solvedExercises }} / {{ $totalExercises }}</p>
                </div>
                <div class="rounded-xl border border-border bg-surface p-2.5 space-y-0.5">
                    <span class="text-xs text-text-muted">{{ __('curriculum.quizzes_progress') }}</span>
                    <p class="font-mono text-sm font-bold text-text tabular-nums">{{ $passedQuizzes }} / {{ $totalQuizzes }}</p>
                </div>
            </div>

            @if ($activeLesson)
                <a href="{{ route('lessons.show', $activeLesson['slug']) }}"
                   class="inline-flex w-full min-h-[40px] items-center justify-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-xs font-bold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 transition-[transform,background-color] duration-150">
                    <span>{{ __('curriculum.resume_active') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @endif
        </section>

        {{-- Card 2: Interactive Lesson Brief Preview --}}
        <section class="rounded-2xl border border-border bg-bg p-4 space-y-3" aria-live="polite">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-text">{{ __('curriculum.lesson_brief_heading') }}</h2>
                <template x-if="current">
                    <span class="rounded-md bg-xp/15 px-2 py-0.5 font-mono text-xs font-bold text-xp tabular-nums"
                          x-text="'+' + current.xp_reward + ' XP'"></span>
                </template>
            </div>

            <template x-if="current">
                <div class="space-y-3">
                    <div class="space-y-1">
                        <p class="font-mono text-xs text-secondary truncate"
                           x-text="current.level_order + ' · ' + current.module_title"></p>
                        <h3 class="font-display text-base font-extrabold text-text leading-snug"
                            x-text="current.step_code + ' ' + current.title"></h3>
                    </div>

                    <div class="space-y-1.5 rounded-xl border border-border bg-surface p-3 text-xs font-mono tabular-nums">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-text-muted">{{ __('curriculum.practice_label') }}</span>
                            <span class="font-bold"
                                  :class="(current.exercises_count > 0 && current.exercises_solved >= current.exercises_count) ? 'text-success' : 'text-text'"
                                  x-text="current.exercises_solved + ' / ' + current.exercises_count"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-text-muted">{{ __('curriculum.quiz_label') }}</span>
                            <span class="font-bold"
                                  :class="current.quiz_passed ? 'text-success' : 'text-text-muted'"
                                  x-text="current.quiz_passed ? '{{ __('curriculum.quiz_passed_short') }}' : '{{ __('curriculum.quiz_pending_short') }}'"></span>
                        </div>
                    </div>

                    <template x-if="current.is_fallback">
                        <p class="rounded-lg border-l-4 border-warning bg-warning/10 px-2.5 py-2 text-xs text-text-muted leading-snug">
                            {{ __('curriculum.fallback_notice') }}
                        </p>
                    </template>

                    <a :href="'{{ url('/lessons') }}/' + current.slug"
                       class="inline-flex w-full min-h-[38px] items-center justify-center gap-1.5 rounded-xl border border-secondary/40 bg-secondary/10 px-3 py-2 text-xs font-bold text-secondary hover:bg-secondary hover:text-on-secondary transition-colors duration-150">
                        <span>{{ __('curriculum.open_lesson') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </template>
        </section>

        {{-- Card 3: Level Map Quick-Jump --}}
        <section class="rounded-2xl border border-border bg-bg p-4 space-y-3">
            <h2 class="text-sm font-bold text-text">{{ __('curriculum.level_map_heading') }}</h2>
            <div class="space-y-2">
                @foreach ($levelSummaries as $summary)
                    @if ($summary['is_published'])
                        @php $isCur = $selectedLevel === $summary['slug']; @endphp
                        <button type="button"
                                wire:click="selectLevel('{{ $summary['slug'] }}')"
                                aria-pressed="{{ $isCur ? 'true' : 'false' }}"
                                class="w-full text-left rounded-xl border p-2.5 space-y-1.5 transition-colors duration-150 cursor-pointer {{ $isCur ? 'border-primary bg-primary/[0.06]' : 'border-border bg-surface hover:border-primary/50' }}">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-text truncate">
                                    <span class="font-mono font-bold text-secondary mr-1">{{ $summary['order'] }}</span>
                                    {{ $summary['title'] }}
                                </span>
                                <span class="font-mono font-bold text-text-muted tabular-nums shrink-0">{{ $summary['done'] }}/{{ $summary['total'] }}</span>
                            </div>
                            <progress class="kk-progress w-full"
                                      max="100"
                                      value="{{ $summary['percent'] }}"
                                      style="--progress-fill: {{ $summary['percent'] >= 100 ? 'var(--color-success)' : 'var(--color-primary)' }}"
                                      aria-label="{{ $summary['title'] }}">
                            </progress>
                        </button>
                    @endif
                @endforeach
            </div>
        </section>
    </x-slot:aside>
</div>
