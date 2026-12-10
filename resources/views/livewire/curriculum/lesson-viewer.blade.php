<div
    x-data="{
        stage: 'learn',
        readAll: false,
        checkedGoals: {},
        missionRan: false,
        activeExOrder: {{ (int) ($exercise?->order_index ?? 1) }},
        solvedMap: @js($solvedOrders),
        get missionPassed() {
            return !!this.solvedMap[this.activeExOrder];
        },
        get allMissionsPassed() {
            const vals = Object.values(this.solvedMap);
            return vals.length > 0 && vals.every(Boolean);
        },
        quizPassed: @js($quizAlreadyPassed),
        splitPct: 46,
        isDesktop: false,
        dragging: false,
        init() {
            const saved = parseFloat(localStorage.getItem('kyuelkuest-lesson-split') || '46');
            if (Number.isFinite(saved)) {
                this.splitPct = Math.min(66, Math.max(32, saved));
            }
            const mq = window.matchMedia('(min-width: 1024px)');
            this.isDesktop = mq.matches;
            mq.addEventListener('change', (e) => { this.isDesktop = e.matches; });
        },
        setStage(next) {
            this.stage = next;
            this.readAll = false;
            if (this.$refs.lessonPane) this.$refs.lessonPane.scrollTop = 0;
        },
        toggleGoal(idx) {
            this.checkedGoals[idx] = !this.checkedGoals[idx];
        },
        startDrag(ev) {
            if (!this.isDesktop) return;
            this.dragging = true;
            ev.preventDefault();
        },
        onDrag(ev) {
            if (!this.dragging || !this.$refs.studioRoot) return;
            const rect = this.$refs.studioRoot.getBoundingClientRect();
            if (rect.width <= 0) return;
            const pct = ((ev.clientX - rect.left) / rect.width) * 100;
            this.splitPct = Math.round(Math.min(66, Math.max(32, pct)));
        },
        endDrag() {
            if (!this.dragging) return;
            this.dragging = false;
            localStorage.setItem('kyuelkuest-lesson-split', String(this.splitPct));
        },
        resetSplit() {
            this.splitPct = 46;
            localStorage.setItem('kyuelkuest-lesson-split', '46');
        },
        nudgeSplit(delta) {
            this.splitPct = Math.min(66, Math.max(32, this.splitPct + delta));
            localStorage.setItem('kyuelkuest-lesson-split', String(this.splitPct));
        },
        get stageOrder() {
            return ['learn', 'examples', 'practice', 'quiz'];
        },
        get stageIndex() {
            return this.stageOrder.indexOf(this.stage);
        },
        prevStage() {
            if (this.stageIndex > 0) this.setStage(this.stageOrder[this.stageIndex - 1]);
        },
        nextStage() {
            if (this.stageIndex < this.stageOrder.length - 1) this.setStage(this.stageOrder[this.stageIndex + 1]);
        },
        runInWorkbench(sql) {
            this.$dispatch('load-and-run-sql', { sql });
            if (window.innerWidth < 1024) {
                $wire.set('mobileTab', 'playground');
                this.$dispatch('switch-playground-tab', { tab: 'output' });
            }
        }
    }"
    x-on:mousemove.window="onDrag($event)"
    x-on:mouseup.window="endDrag()"
    x-on:go-to-lesson-stage.window="setStage($event.detail.stage)"
    x-on:playground-ran.window="missionRan = true"
    x-on:playground-passed.window="solvedMap[activeExOrder] = true"
    x-on:select-lesson-exercise.window="activeExOrder = $event.detail.order; missionRan = false; $wire.selectExercise($event.detail.order)"
    x-on:quiz-passed.window="quizPassed = true"
    class="w-full"
>
    {{-- Mobile Segmented Tabs --}}
    <div class="lg:hidden grid grid-cols-3 gap-1 border-b border-border bg-surface p-1.5 sticky top-14 z-10 shadow-xs"
         role="tablist"
         aria-label="{{ __('curriculum.sections_nav_label') }}">
        <button type="button"
                role="tab"
                aria-selected="{{ $mobileTab === 'lesson' ? 'true' : 'false' }}"
                wire:click="$set('mobileTab', 'lesson')"
                class="min-h-[40px] rounded-lg px-2 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $mobileTab === 'lesson' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
            {{ __('curriculum.tab_lesson') }}
        </button>
        <button type="button"
                role="tab"
                aria-selected="{{ $mobileTab === 'playground' ? 'true' : 'false' }}"
                x-on:click="$wire.set('mobileTab', 'playground'); $dispatch('switch-playground-tab', { tab: 'output' })"
                class="min-h-[40px] rounded-lg px-2 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $mobileTab === 'playground' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
            {{ __('curriculum.tab_playground') }}
        </button>
        <button type="button"
                role="tab"
                aria-selected="{{ $mobileTab === 'schema' ? 'true' : 'false' }}"
                x-on:click="$wire.set('mobileTab', 'schema'); $dispatch('switch-playground-tab', { tab: 'schema' })"
                class="min-h-[40px] rounded-lg px-2 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $mobileTab === 'schema' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
            {{ __('curriculum.tab_schema') }}
        </button>
    </div>

    {{-- Resizable Desktop Split Studio --}}
    <div x-ref="studioRoot" class="lg:h-[calc(100vh-3.5rem)] lg:flex lg:overflow-hidden">
        {{-- Left Pane: Guided 4-Stage Learning Material --}}
        <article
            x-ref="lessonPane"
            :style="isDesktop ? ('width:' + splitPct + '%') : ''"
            class="lg:h-full lg:overflow-y-auto shrink-0 px-4 sm:px-6 lg:px-7 py-5 space-y-6 {{ $mobileTab === 'lesson' ? 'block tab-panel-enter' : 'hidden lg:block' }}"
        >
            {{-- Stage Switcher & Reading Mode Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-border pb-3.5 max-w-[68ch]">
                <div class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-border bg-surface p-1 text-xs" role="tablist" aria-label="{{ __('curriculum.sections_nav_label') }}">
                    <button type="button"
                            role="tab"
                            :aria-selected="(!readAll && stage === 'learn').toString()"
                            x-on:click="setStage('learn')"
                            :class="(!readAll && stage === 'learn') ? 'bg-primary text-on-primary shadow-xs' : 'text-text-muted hover:text-text'"
                            class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 font-semibold transition-colors cursor-pointer">
                        <span class="font-mono">1</span>
                        <span>{{ __('curriculum.stage_learn') }}</span>
                    </button>

                    <button type="button"
                            role="tab"
                            :aria-selected="(!readAll && stage === 'examples').toString()"
                            x-on:click="setStage('examples')"
                            :class="(!readAll && stage === 'examples') ? 'bg-primary text-on-primary shadow-xs' : 'text-text-muted hover:text-text'"
                            class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 font-semibold transition-colors cursor-pointer">
                        <span class="font-mono">2</span>
                        <span>{{ __('curriculum.stage_examples') }}</span>
                    </button>

                    <button type="button"
                            role="tab"
                            :aria-selected="(!readAll && stage === 'practice').toString()"
                            x-on:click="setStage('practice')"
                            :class="(!readAll && stage === 'practice') ? 'bg-primary text-on-primary shadow-xs' : 'text-text-muted hover:text-text'"
                            class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 font-semibold transition-colors cursor-pointer">
                        <span class="font-mono">3</span>
                        <span>{{ __('curriculum.stage_practice') }}</span>
                        <svg x-show="allMissionsPassed" x-cloak class="h-3.5 w-3.5 text-success" :class="(!readAll && stage === 'practice') ? 'text-on-primary' : 'text-success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    </button>

                    <button type="button"
                            role="tab"
                            :aria-selected="(!readAll && stage === 'quiz').toString()"
                            x-on:click="setStage('quiz')"
                            :class="(!readAll && stage === 'quiz') ? 'bg-primary text-on-primary shadow-xs' : 'text-text-muted hover:text-text'"
                            class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 font-semibold transition-colors cursor-pointer">
                        <span class="font-mono">4</span>
                        <span>{{ __('curriculum.stage_quiz') }}</span>
                        <svg x-show="quizPassed" x-cloak class="h-3.5 w-3.5" :class="(!readAll && stage === 'quiz') ? 'text-on-primary' : 'text-success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button"
                            x-on:click="readAll = !readAll"
                            :aria-pressed="readAll.toString()"
                            class="inline-flex min-h-[34px] items-center rounded-xl border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-secondary hover:text-secondary transition-colors cursor-pointer">
                        <span x-text="readAll ? @js(__('curriculum.guided_view_on')) : @js(__('curriculum.full_view_on'))"></span>
                    </button>

                    <span class="inline-flex items-center rounded-full border border-xp/30 bg-xp/10 px-2.5 py-1 font-mono text-xs font-bold text-xp tabular-nums">
                        +{{ $lesson->xp_reward }} XP
                    </span>
                </div>
            </div>

            @if ($isFallback)
                <div class="rounded-xl border border-warning/40 bg-warning/10 p-3.5 text-xs text-text leading-relaxed max-w-[68ch]" role="status">
                    {{ __('curriculum.fallback_notice') }}
                </div>
            @endif

            {{-- Lesson Title & Module Context --}}
            <header class="space-y-1.5 max-w-[68ch]">
                @if ($levelTitle !== '' || $moduleTitle !== '')
                    <p class="text-xs font-medium text-text-muted">
                        {{ $levelTitle }}@if($levelTitle !== '' && $moduleTitle !== '') &middot; @endif{{ $moduleTitle }}
                    </p>
                @endif
                <h1 class="font-display text-2xl sm:text-[1.85rem] font-extrabold tracking-tight leading-tight text-text">
                    {{ $translation?->title }}
                </h1>
            </header>

            {{-- STAGE 1: Learn (Interactive Goals + Analogy + Technical Syntax + Sources) --}}
            <div x-show="readAll || stage === 'learn'" class="tab-panel-enter space-y-6 max-w-[68ch]">
                {{-- Interactive Learning Objectives Checklist --}}
                <section id="section-01" class="rounded-2xl bg-surface/85 border border-border p-5 space-y-3">
                    <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-text">
                        <svg class="h-4 w-4 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        <span>{{ __('curriculum.section_01') }}</span>
                    </h2>
                    <ul class="space-y-2 text-sm text-text">
                        @foreach (($translation?->objectives_json ?? []) as $gIdx => $objective)
                            <li>
                                <button type="button"
                                        x-on:click="toggleGoal({{ $gIdx }})"
                                        :aria-pressed="(!!checkedGoals[{{ $gIdx }}]).toString()"
                                        class="w-full text-left flex items-start gap-2.5 rounded-xl px-2 py-1.5 hover:bg-bg transition-colors cursor-pointer">
                                    <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded border transition-colors"
                                          :class="checkedGoals[{{ $gIdx }}] ? 'border-success bg-success text-on-primary' : 'border-border bg-bg text-transparent'">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    </span>
                                    <span class="leading-relaxed" :class="checkedGoals[{{ $gIdx }}] ? 'text-text-muted line-through' : 'text-text'">
                                        {{ $objective }}
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- Plain-Language Analogy --}}
                <section id="section-02" class="rounded-r-2xl border-l-4 border-secondary bg-secondary/[0.07] px-5 py-4 space-y-2">
                    <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-text">
                        <svg class="h-4 w-4 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"/></svg>
                        <span>{{ __('curriculum.section_02') }}</span>
                    </h2>
                    <div class="prose-sm text-sm sm:text-[15px] leading-7 text-text space-y-2.5 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1.5 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1.5 [&_blockquote]:border-l-2 [&_blockquote]:border-secondary [&_blockquote]:pl-3.5 [&_blockquote]:text-text-muted">
                        {!! $analogyHtml !!}
                    </div>
                </section>

                {{-- Technical Syntax & Dialect Notes --}}
                <section id="section-03" class="border-t border-border pt-5 space-y-3.5">
                    <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-text">
                        <svg class="h-4 w-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                        <span>{{ __('curriculum.section_03') }}</span>
                    </h2>
                    <div class="text-sm sm:text-[15px] leading-7 text-text space-y-3.5 [&_pre]:rounded-xl [&_pre]:border [&_pre]:border-border [&_pre]:bg-surface [&_pre]:p-4 [&_pre]:overflow-x-auto [&_code]:font-mono [&_code]:text-xs [&_code]:text-primary [&_pre_code]:text-text [&_table]:w-full [&_table]:my-3 [&_table]:border-collapse [&_table]:font-mono [&_table]:text-xs [&_th]:border [&_th]:border-border [&_th]:bg-surface-elevated [&_th]:px-3 [&_th]:py-1.5 [&_th]:text-left [&_td]:border [&_td]:border-border [&_td]:px-3 [&_td]:py-1.5 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1.5 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1.5 [&_blockquote]:border-l-2 [&_blockquote]:border-secondary [&_blockquote]:pl-3.5 [&_blockquote]:text-text-muted">
                        {!! $technicalHtml !!}
                    </div>
                </section>

                @if (! empty($lesson->sources_json))
                    <section class="border-t border-border pt-4 space-y-2.5">
                        <h2 class="text-xs font-bold text-text-muted">{{ __('curriculum.sources_heading') }}</h2>
                        <ul class="flex flex-wrap gap-2 text-xs">
                            @foreach ($lesson->sources_json as $source)
                                <li>
                                    <a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex min-h-[34px] items-center gap-1 rounded-lg border border-border bg-surface px-3 py-1 font-medium text-secondary hover:border-secondary hover:underline transition-colors duration-150">
                                        <span>{{ $source['label'] }}</span>
                                        <span aria-hidden="true">&nearr;</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            {{-- STAGE 2: Runnable Examples & Interactive Spot-and-Fix Bug Lab --}}
            <div x-show="readAll || stage === 'examples'" x-cloak class="tab-panel-enter space-y-6 max-w-[68ch]">
                <section id="section-04" class="space-y-3.5">
                    <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-text">
                        <svg class="h-4 w-4 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                        <span>{{ __('curriculum.section_04') }}</span>
                    </h2>
                    <div class="space-y-3">
                        @foreach (($translation?->examples_json ?? []) as $example)
                            <div x-data="{ justLoaded: false }" class="rounded-xl border border-border bg-surface overflow-hidden">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated/70 px-3.5 py-2">
                                    <span class="text-xs font-bold text-text">{{ $example['title'] }}</span>
                                    <button type="button"
                                            x-on:click="
                                                runInWorkbench(@js($example['sql']));
                                                justLoaded = true;
                                                setTimeout(() => justLoaded = false, 1800);
                                            "
                                            :class="justLoaded ? 'border-success bg-success text-on-primary' : 'border-secondary/35 bg-bg text-secondary hover:bg-secondary hover:text-on-secondary'"
                                            class="inline-flex min-h-[34px] items-center gap-1.5 rounded-lg border px-2.5 py-1 font-mono text-xs font-bold transition-colors duration-150 cursor-pointer">
                                        <svg x-show="justLoaded" x-cloak class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        <span x-show="!justLoaded">{{ __('curriculum.load_and_run') }}</span>
                                        <span x-show="justLoaded" x-cloak>{{ __('curriculum.loaded_toast') }}</span>
                                        <span x-show="!justLoaded" aria-hidden="true">&rarr;</span>
                                    </button>
                                </div>
                                <pre class="overflow-x-auto bg-bg px-4 py-3 font-mono text-xs leading-relaxed text-text" translate="no">{{ $example['sql'] }}</pre>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section id="section-05" class="border-t border-border pt-5 space-y-3.5">
                    <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-text">
                        <svg class="h-4 w-4 text-warning shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span>{{ __('curriculum.section_05') }}</span>
                    </h2>
                    <div class="space-y-3.5">
                        @foreach (($translation?->mistakes_json ?? []) as $mistake)
                            <div x-data="{ revealed: false }" class="rounded-xl border border-border bg-surface p-4 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-xs sm:text-sm font-bold text-text">{{ $mistake['title'] }}</p>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                                x-on:click="runInWorkbench(@js($mistake['wrong']))"
                                                class="inline-flex min-h-[30px] items-center rounded-lg border border-danger/35 bg-bg px-2.5 py-1 text-xs font-semibold text-danger hover:bg-danger hover:text-on-primary transition-colors cursor-pointer">
                                            {{ __('curriculum.run_broken_query') }}
                                        </button>
                                        <button type="button"
                                                x-on:click="revealed = !revealed"
                                                :aria-expanded="revealed.toString()"
                                                class="inline-flex min-h-[30px] items-center rounded-lg border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text hover:border-success hover:text-success transition-colors cursor-pointer">
                                            <span x-text="revealed ? @js(__('curriculum.hide_fix')) : @js(__('curriculum.reveal_fix'))"></span>
                                        </button>
                                    </div>
                                </div>

                                <div class="rounded-lg border border-danger/35 bg-danger/[0.06] p-3 font-mono text-xs">
                                    <span class="inline-flex items-center gap-1 text-danger font-bold uppercase text-xs">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        {{ __('curriculum.wrong_label') }}
                                    </span>
                                    <pre class="mt-1.5 overflow-x-auto text-text" translate="no">{{ $mistake['wrong'] }}</pre>
                                </div>

                                <div x-show="revealed" x-cloak class="space-y-2.5">
                                    <div class="rounded-lg border border-success/35 bg-success/[0.06] p-3 font-mono text-xs space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1 text-success font-bold uppercase text-xs">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                                {{ __('curriculum.right_label') }}
                                            </span>
                                            <button type="button"
                                                    x-on:click="runInWorkbench(@js($mistake['right']))"
                                                    class="inline-flex min-h-[28px] items-center rounded-md border border-success/40 bg-bg px-2 py-0.5 font-sans text-xs font-bold text-success hover:bg-success hover:text-on-primary transition-colors cursor-pointer">
                                                {{ __('curriculum.try_fixed_query') }} &rarr;
                                            </button>
                                        </div>
                                        <pre class="overflow-x-auto text-text" translate="no">{{ $mistake['right'] }}</pre>
                                    </div>
                                    <p class="text-xs text-text-muted leading-relaxed">{{ $mistake['note'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- STAGE 3: Interactive Practice Mission --}}
            <div x-show="readAll || stage === 'practice'" x-cloak class="tab-panel-enter space-y-5 max-w-[68ch]">
                @if ($exercise)
                    <section id="section-06" class="rounded-2xl border-2 border-primary bg-primary/[0.06] p-5 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-primary">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                                <span>{{ __('curriculum.section_06') }}</span>
                            </h2>
                            <button type="button"
                                    x-on:click="$dispatch('restore-starter-sql')"
                                    class="inline-flex min-h-[32px] items-center rounded-lg border border-border bg-bg px-2.5 py-1 text-xs font-semibold text-text-muted hover:border-primary hover:text-primary transition-colors cursor-pointer">
                                {{ __('curriculum.restore_starter') }}
                            </button>
                        </div>

                        @if ($exercises->count() > 1)
                            <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="{{ __('curriculum.section_06') }}">
                                @foreach ($exercises as $exItem)
                                    @php
                                        $exOrder = (int) $exItem->order_index;
                                        $isExSelected = $exercise && (int) $exercise->id === (int) $exItem->id;
                                    @endphp
                                    <button type="button"
                                            role="tab"
                                            aria-selected="{{ $isExSelected ? 'true' : 'false' }}"
                                            x-on:click="activeExOrder = {{ $exOrder }}; missionRan = false; $wire.selectExercise({{ $exOrder }})"
                                            class="inline-flex min-h-[34px] items-center gap-1.5 rounded-xl border px-3 py-1 text-xs font-semibold transition-colors cursor-pointer {{ $isExSelected ? 'border-primary bg-primary text-on-primary shadow-xs' : 'border-border bg-bg text-text hover:border-primary/60' }}">
                                        <span>{{ __('curriculum.exercise_step', ['num' => $exOrder]) }}</span>
                                        <span class="font-mono text-xs tabular-nums {{ $isExSelected ? 'text-on-primary/90' : 'text-xp' }}">+{{ $exItem->xp_reward }} XP</span>
                                        <svg x-show="!!solvedMap[{{ $exOrder }}]" x-cloak class="h-3.5 w-3.5 {{ $isExSelected ? 'text-on-primary' : 'text-success' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <p class="text-sm sm:text-[15px] font-semibold text-text leading-relaxed">{{ $exercisePrompt }}</p>

                        {{-- Live Mission Checklist --}}
                        <ul class="space-y-2 border-t border-border/80 pt-3 text-xs">
                            <li class="flex items-center gap-2.5">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border transition-colors"
                                      :class="(missionRan || missionPassed) ? 'border-success bg-success text-on-primary' : 'border-border bg-bg text-text-muted'">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span :class="(missionRan || missionPassed) ? 'text-text font-semibold' : 'text-text-muted'">
                                    {{ __('curriculum.mission_step_run') }}
                                </span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border transition-colors"
                                      :class="missionPassed ? 'border-success bg-success text-on-primary' : 'border-border bg-bg text-text-muted'">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span :class="missionPassed ? 'text-success font-semibold' : 'text-text-muted'">
                                    {{ __('curriculum.mission_step_pass') }}
                                </span>
                            </li>
                        </ul>

                        <button type="button"
                                x-on:click="$wire.set('mobileTab', 'playground'); $dispatch('switch-playground-tab', { tab: 'output' })"
                                class="lg:hidden inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-xs font-semibold text-on-primary cursor-pointer">
                            <span>{{ __('curriculum.tab_playground') }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </section>
                @endif
            </div>

            {{-- STAGE 4: Concept Quiz Deck --}}
            <div x-show="readAll || stage === 'quiz'" x-cloak class="tab-panel-enter space-y-4 max-w-[68ch]">
                <section id="section-07" class="space-y-4">
                    <h2 class="inline-flex items-center gap-2 font-display text-base font-extrabold text-text">
                        <svg class="h-4 w-4 text-xp shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span>{{ __('curriculum.section_07') }}</span>
                    </h2>
                    <livewire:curriculum.quiz-panel :lesson-id="$lesson->id" :next-lesson-slug="$nextLessonSlug" />
                </section>
            </div>

            {{-- Guided Stage Footer Navigation --}}
            <div x-show="!readAll" class="flex items-center justify-between gap-3 border-t border-border pt-4 max-w-[68ch]">
                <button type="button"
                        x-on:click="prevStage()"
                        x-show="stageIndex > 0"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-border bg-surface px-4 py-2 text-xs font-semibold text-text hover:border-primary transition-colors cursor-pointer">
                    <span aria-hidden="true">&larr;</span>
                    <span>{{ __('curriculum.prev_stage') }}</span>
                </button>
                <span x-show="stageIndex === 0"></span>

                <button type="button"
                        x-on:click="nextStage()"
                        x-show="stageIndex < stageOrder.length - 1"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover transition-colors cursor-pointer">
                    <span>{{ __('curriculum.next_stage') }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </article>

        {{-- Draggable Desktop Split Handle --}}
        <div
            role="separator"
            aria-orientation="vertical"
            aria-label="{{ __('curriculum.resize_pane_label') }}"
            aria-valuemin="32"
            aria-valuemax="66"
            :aria-valuenow="splitPct"
            tabindex="0"
            x-on:mousedown="startDrag($event)"
            x-on:dblclick="resetSplit()"
            x-on:keydown.arrow-left.prevent="nudgeSplit(-2)"
            x-on:keydown.arrow-right.prevent="nudgeSplit(2)"
            :class="dragging ? 'is-dragging' : ''"
            class="hidden lg:flex split-resizer focus:outline-none"
        ></div>

        {{-- Right Pane: Live Browser PostgreSQL Studio --}}
        <section class="lg:flex-1 lg:min-w-0 lg:h-full lg:overflow-y-auto px-4 sm:px-6 lg:px-7 py-5 {{ in_array($mobileTab, ['playground', 'schema'], true) ? 'block tab-panel-enter' : 'hidden lg:block' }}">
            <livewire:playground.sql-playground
                :exercise-id="$exercise?->id"
                :next-exercise-order="$nextExerciseOrder"
                :key="'lesson-pg-' . $lesson->id . '-ex-' . ($exercise?->id ?? 0)"
            />
        </section>
    </div>
</div>
