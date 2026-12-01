<div
    class="space-y-6"
    x-data="{
        activeSection: '01',
        observer: null,
        init() {
            const sections = this.$el.querySelectorAll('[data-lesson-section]');
            if (!('IntersectionObserver' in window) || sections.length === 0) return;
            this.observer = new IntersectionObserver((entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                if (visible.length > 0) {
                    this.activeSection = visible[0].target.getAttribute('data-lesson-section');
                }
            }, { rootMargin: '-18% 0px -65% 0px', threshold: 0.01 });
            sections.forEach((el) => this.observer.observe(el));
        },
        destroy() {
            if (this.observer) this.observer.disconnect();
        }
    }"
>
    {{-- Top Lesson Breadcrumb & Scroll-Spy Section Jump Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-3.5">
        <a href="{{ auth()->check() ? route('roadmap') : route('home') }}"
           class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2 -ml-2 text-xs font-semibold text-text-muted hover:text-primary transition-colors duration-150">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>{{ __('curriculum.back_to_journey') }}</span>
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <nav aria-label="{{ __('curriculum.sections_nav_label') }}" class="hidden sm:flex items-center gap-1 rounded-xl border border-border bg-surface p-1 overflow-x-auto max-w-full">
                @foreach (['01', '02', '03', '04', '05', '06', '07'] as $secNum)
                    @php
                        $fullLabel = __('curriculum.section_' . $secNum);
                        $shortLabel = __('curriculum.section_' . $secNum . '_short');
                    @endphp
                    <a href="#section-{{ $secNum }}"
                       aria-label="{{ $secNum }} — {{ $fullLabel }}"
                       title="{{ $secNum }} — {{ $fullLabel }}"
                       x-on:click="activeSection = '{{ $secNum }}'"
                       :aria-current="activeSection === '{{ $secNum }}' ? 'location' : 'false'"
                       :class="activeSection === '{{ $secNum }}' ? 'bg-primary text-on-primary shadow-xs' : 'text-text-muted hover:bg-bg hover:text-primary'"
                       class="inline-flex items-center gap-1 rounded-lg px-2 py-1 font-mono text-xs font-semibold transition-colors duration-150 tabular-nums whitespace-nowrap">
                        <span>{{ $secNum }}</span>
                        <span class="hidden xl:inline font-sans">{{ $shortLabel }}</span>
                    </a>
                @endforeach
            </nav>
            <span class="inline-flex items-center gap-1 rounded-full border border-xp/30 bg-xp/10 px-3 py-1 font-mono text-xs font-bold text-xp tabular-nums">
                +{{ $lesson->xp_reward }} XP
            </span>
        </div>
    </div>

    {{-- Mobile Segmented Tabs --}}
    <div class="lg:hidden grid grid-cols-3 gap-1 rounded-xl border border-border bg-surface p-1 sticky top-14 z-10 shadow-sm"
         role="tablist"
         aria-label="{{ __('curriculum.sections_nav_label') }}">
        <button type="button"
                role="tab"
                aria-selected="{{ $mobileTab === 'lesson' ? 'true' : 'false' }}"
                wire:click="$set('mobileTab', 'lesson')"
                class="min-h-[42px] rounded-lg px-2 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $mobileTab === 'lesson' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
            {{ __('curriculum.tab_lesson') }}
        </button>
        <button type="button"
                role="tab"
                aria-selected="{{ $mobileTab === 'playground' ? 'true' : 'false' }}"
                x-on:click="$wire.set('mobileTab', 'playground'); $dispatch('switch-playground-tab', { tab: 'output' })"
                class="min-h-[42px] rounded-lg px-2 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $mobileTab === 'playground' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
            {{ __('curriculum.tab_playground') }}
        </button>
        <button type="button"
                role="tab"
                aria-selected="{{ $mobileTab === 'schema' ? 'true' : 'false' }}"
                x-on:click="$wire.set('mobileTab', 'schema'); $dispatch('switch-playground-tab', { tab: 'schema' })"
                class="min-h-[42px] rounded-lg px-2 py-2 text-xs font-semibold transition-colors duration-150 cursor-pointer {{ $mobileTab === 'schema' ? 'bg-primary text-on-primary shadow-sm' : 'text-text-muted hover:text-text' }}">
            {{ __('curriculum.tab_schema') }}
        </button>
    </div>

    {{-- Split-Pane Workspace (Balanced 6/6 Split: Editorial Handbook Left / IDE Workbench Right) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        {{-- Left Pane: Editorial 7-Part Lesson --}}
        <article class="lg:col-span-6 space-y-7 {{ $mobileTab === 'lesson' ? 'block tab-panel-enter' : 'hidden lg:block' }}">
            @if ($isFallback)
                <div class="rounded-xl border border-warning/40 bg-warning/10 p-3.5 text-xs text-text leading-relaxed" role="status">
                    {{ __('curriculum.fallback_notice') }}
                </div>
            @endif

            <header class="space-y-2 max-w-[68ch]">
                <h1 class="font-display text-2xl sm:text-[2rem] font-extrabold tracking-tight leading-tight text-text">
                    {{ $translation?->title }}
                </h1>
            </header>

            {{-- 01 Learning Objectives --}}
            <section id="section-01" data-lesson-section="01" class="rounded-2xl bg-surface/85 border border-border p-5 space-y-3 max-w-[68ch]">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    <h2 class="section-label text-secondary">01 / {{ __('curriculum.section_01') }}</h2>
                </div>
                <ul class="space-y-2 text-sm text-text">
                    @foreach (($translation?->objectives_json ?? []) as $objective)
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            <span class="leading-relaxed">{{ $objective }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- 02 Plain-Language Analogy (Warm Teal Callout) --}}
            <section id="section-02" data-lesson-section="02" class="rounded-r-2xl border-l-4 border-secondary bg-secondary/[0.07] px-5 py-4 space-y-2 max-w-[68ch]">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"/></svg>
                    <h2 class="section-label text-secondary">02 / {{ __('curriculum.section_02') }}</h2>
                </div>
                <div class="prose-sm text-sm sm:text-[15px] leading-7 text-text space-y-2.5">
                    {!! $analogyHtml !!}
                </div>
            </section>

            {{-- 03 Technical Syntax & Dialect Notes (Open Editorial Canvas) --}}
            <section id="section-03" data-lesson-section="03" class="border-t border-border pt-6 space-y-3.5 max-w-[68ch]">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                    <h2 class="section-label text-primary">03 / {{ __('curriculum.section_03') }}</h2>
                </div>
                <div class="text-sm sm:text-[15px] leading-7 text-text space-y-3.5 [&_pre]:rounded-xl [&_pre]:border [&_pre]:border-border [&_pre]:bg-surface [&_pre]:p-4 [&_pre]:overflow-x-auto [&_code]:font-mono [&_code]:text-xs [&_code]:text-primary [&_pre_code]:text-text">
                    {!! $technicalHtml !!}
                </div>
            </section>

            {{-- 04 Runnable Query Examples --}}
            <section id="section-04" data-lesson-section="04" class="border-t border-border pt-6 space-y-3.5 max-w-[68ch]">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                    <h2 class="section-label text-secondary">04 / {{ __('curriculum.section_04') }}</h2>
                </div>
                <div class="space-y-3">
                    @foreach (($translation?->examples_json ?? []) as $exIdx => $example)
                        <div x-data="{ justLoaded: false }" class="rounded-xl border border-border bg-surface overflow-hidden">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border bg-surface-elevated/70 px-3.5 py-2">
                                <span class="text-xs font-bold text-text">{{ $example['title'] }}</span>
                                <button type="button"
                                        x-on:click="
                                            $dispatch('load-sql-example', { sql: @js($example['sql']) });
                                            justLoaded = true;
                                            setTimeout(() => justLoaded = false, 1800);
                                            if (window.innerWidth < 1024) {
                                                $wire.set('mobileTab', 'playground');
                                                $dispatch('switch-playground-tab', { tab: 'output' });
                                            }
                                        "
                                        :class="justLoaded ? 'border-success bg-success text-on-primary' : 'border-secondary/30 bg-bg text-secondary hover:bg-secondary hover:text-on-secondary'"
                                        class="inline-flex min-h-[34px] items-center gap-1.5 rounded-lg border px-2.5 py-1 font-mono text-xs font-bold transition-colors duration-150 cursor-pointer">
                                    <svg x-show="justLoaded" x-cloak class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span x-text="justLoaded ? @js(__('curriculum.loaded_toast')) : @js(__('curriculum.load_in_editor'))"></span>
                                    <span x-show="!justLoaded" aria-hidden="true">&rarr;</span>
                                </button>
                            </div>
                            <pre class="overflow-x-auto bg-bg px-4 py-3 font-mono text-xs leading-relaxed text-text" translate="no">{{ $example['sql'] }}</pre>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 05 Common Mistakes (Side-by-Side Diff Cards) --}}
            <section id="section-05" data-lesson-section="05" class="border-t border-border pt-6 space-y-3.5 max-w-[68ch]">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-warning shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <h2 class="section-label text-text-muted">05 / {{ __('curriculum.section_05') }}</h2>
                </div>
                <div class="space-y-3.5">
                    @foreach (($translation?->mistakes_json ?? []) as $mistake)
                        <div class="rounded-xl border border-border bg-surface p-4 space-y-3">
                            <p class="text-xs font-bold text-text">{{ $mistake['title'] }}</p>
                            <div class="grid grid-cols-1 xl:grid-cols-2 gap-2.5 font-mono text-xs">
                                <div class="rounded-lg border border-danger/35 bg-danger/[0.06] p-3">
                                    <span class="inline-flex items-center gap-1 text-danger font-bold uppercase text-xs">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        {{ __('curriculum.wrong_label') }}
                                    </span>
                                    <pre class="mt-1.5 overflow-x-auto text-text" translate="no">{{ $mistake['wrong'] }}</pre>
                                </div>
                                <div class="rounded-lg border border-success/35 bg-success/[0.06] p-3">
                                    <span class="inline-flex items-center gap-1 text-success font-bold uppercase text-xs">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ __('curriculum.right_label') }}
                                    </span>
                                    <pre class="mt-1.5 overflow-x-auto text-text" translate="no">{{ $mistake['right'] }}</pre>
                                </div>
                            </div>
                            <p class="text-xs text-text-muted leading-relaxed">{{ $mistake['note'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 06 Practice Exercise Mission Callout --}}
            @if ($exercise)
                <section id="section-06" data-lesson-section="06" class="rounded-2xl border-2 border-primary bg-primary/[0.06] p-5 space-y-3 max-w-[68ch]">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="inline-flex items-center gap-2 section-label text-primary">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                            06 / {{ __('curriculum.section_06') }}
                        </h2>
                        <button type="button"
                                x-on:click="$wire.set('mobileTab', 'playground'); $dispatch('switch-playground-tab', { tab: 'output' })"
                                class="lg:hidden rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-on-primary cursor-pointer">
                            {{ __('curriculum.tab_playground') }} &rarr;
                        </button>
                    </div>
                    <p class="text-sm sm:text-[15px] font-semibold text-text leading-relaxed">{{ $exercisePrompt }}</p>
                </section>
            @endif

            {{-- 07 Short Concept Quiz --}}
            <section id="section-07" data-lesson-section="07" class="border-t border-border pt-6 space-y-4 max-w-[68ch]">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-xp shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <h2 class="section-label text-text-muted">07 / {{ __('curriculum.section_07') }}</h2>
                </div>
                <livewire:curriculum.quiz-panel :lesson-id="$lesson->id" />
            </section>

            {{-- Official Documentation Sources --}}
            @if (! empty($lesson->sources_json))
                <section class="border-t border-border pt-5 space-y-2.5 max-w-[68ch]">
                    <h2 class="section-label text-text-muted">{{ __('curriculum.sources_heading') }}</h2>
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
        </article>

        {{-- Right Pane: Live Browser PostgreSQL Workbench --}}
        <section class="lg:col-span-6 lg:sticky lg:top-[4.5rem] space-y-4 {{ in_array($mobileTab, ['playground', 'schema'], true) ? 'block tab-panel-enter' : 'hidden lg:block' }}">
            <livewire:playground.sql-playground
                :exercise-id="$exercise?->id"
                :key="'lesson-pg-' . $lesson->id"
            />
        </section>
    </div>
</div>
