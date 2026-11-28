<div class="space-y-4">
    {{-- Top Lesson Breadcrumb Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-3">
        <a href="{{ auth()->check() ? route('roadmap') : route('home') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted hover:text-primary">
            &larr; {{ __('curriculum.back_to_journey') }}
        </a>

        <span class="font-mono text-xs font-semibold text-xp">+{{ $lesson->xp_reward }} XP</span>
    </div>

    {{-- Mobile Segmented Tabs --}}
    <div class="lg:hidden grid grid-cols-3 gap-1 rounded-lg border border-border bg-surface p-1 sticky top-14 z-10">
        <button type="button" wire:click="$set('mobileTab', 'lesson')" class="rounded-md py-1.5 text-xs font-semibold {{ $mobileTab === 'lesson' ? 'bg-primary text-on-primary' : 'text-text-muted' }}">{{ __('curriculum.tab_lesson') }}</button>
        <button type="button" wire:click="$set('mobileTab', 'playground')" class="rounded-md py-1.5 text-xs font-semibold {{ $mobileTab === 'playground' ? 'bg-primary text-on-primary' : 'text-text-muted' }}">{{ __('curriculum.tab_playground') }}</button>
        <button type="button" wire:click="$set('mobileTab', 'schema')" class="rounded-md py-1.5 text-xs font-semibold {{ $mobileTab === 'schema' ? 'bg-primary text-on-primary' : 'text-text-muted' }}">{{ __('curriculum.tab_schema') }}</button>
    </div>

    {{-- Split-Pane Workspace (44% Lesson / 56% Playground on Desktop) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Pane: 7-Part Lesson --}}
        <article class="lg:col-span-5 space-y-6 {{ $mobileTab === 'lesson' ? 'block' : 'hidden lg:block' }}">
            @if ($isFallback)
                <div class="rounded-lg border-l-4 border-warning bg-surface p-3.5 text-xs text-text">
                    {{ __('curriculum.fallback_notice') }}
                </div>
            @endif

            <header class="space-y-2 max-w-[68ch]">
                <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-text">{{ $translation?->title }}</h1>
            </header>

            {{-- 01 Learning Objectives --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-3 max-w-[68ch]">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">01 / {{ __('curriculum.section_01') }}</p>
                <ul class="list-disc pl-5 space-y-1.5 text-sm text-text">
                    @foreach (($translation?->objectives_json ?? []) as $objective)
                        <li>{{ $objective }}</li>
                    @endforeach
                </ul>
            </section>

            {{-- 02 Plain-Language Analogy (Teal Accent) --}}
            <section class="rounded-xl border-l-4 border-secondary bg-surface p-5 space-y-2 max-w-[68ch]">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-secondary">02 / {{ __('curriculum.section_02') }}</p>
                <div class="prose-sm text-sm leading-7 text-text space-y-2">
                    {!! $analogyHtml !!}
                </div>
            </section>

            {{-- 03 Technical Syntax & Dialect Notes --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-3 max-w-[68ch]">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">03 / {{ __('curriculum.section_03') }}</p>
                <div class="text-sm leading-7 text-text space-y-3 [&_pre]:rounded-lg [&_pre]:bg-surface-elevated [&_pre]:p-3 [&_pre]:overflow-x-auto [&_code]:font-mono [&_code]:text-xs">
                    {!! $technicalHtml !!}
                </div>
            </section>

            {{-- 04 Runnable Query Examples --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-3 max-w-[68ch]">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">04 / {{ __('curriculum.section_04') }}</p>
                @foreach (($translation?->examples_json ?? []) as $example)
                    <div class="rounded-lg border border-border bg-bg p-3.5 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-text">{{ $example['title'] }}</span>
                            <button type="button"
                                    x-on:click="$dispatch('load-sql-example', { sql: @js($example['sql']) })"
                                    class="rounded-md bg-surface-elevated px-2.5 py-1 font-mono text-[11px] font-semibold text-secondary hover:bg-secondary hover:text-on-secondary transition cursor-pointer">
                                {{ __('curriculum.load_in_editor') }} &rarr;
                            </button>
                        </div>
                        <pre class="overflow-x-auto font-mono text-xs text-text">{{ $example['sql'] }}</pre>
                    </div>
                @endforeach
            </section>

            {{-- 05 Common Mistakes (Wrong vs. Right) --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-3 max-w-[68ch]">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">05 / {{ __('curriculum.section_05') }}</p>
                @foreach (($translation?->mistakes_json ?? []) as $mistake)
                    <div class="rounded-lg border border-border bg-bg p-4 space-y-2.5">
                        <p class="text-xs font-bold text-text">{{ $mistake['title'] }}</p>
                        <div class="grid grid-cols-1 gap-2 font-mono text-xs">
                            <div class="rounded border-l-4 border-danger bg-surface p-2.5">
                                <span class="text-danger font-bold uppercase text-[10px]">{{ __('curriculum.wrong_label') }}</span>
                                <pre class="mt-1 overflow-x-auto text-text">{{ $mistake['wrong'] }}</pre>
                            </div>
                            <div class="rounded border-l-4 border-success bg-surface p-2.5">
                                <span class="text-success font-bold uppercase text-[10px]">{{ __('curriculum.right_label') }}</span>
                                <pre class="mt-1 overflow-x-auto text-text">{{ $mistake['right'] }}</pre>
                            </div>
                        </div>
                        <p class="text-xs text-text-muted">{{ $mistake['note'] }}</p>
                    </div>
                @endforeach
            </section>

            {{-- 06 Practice Exercise Prompt --}}
            @if ($exercise)
                <section class="rounded-xl border border-primary/40 bg-surface p-5 space-y-2 max-w-[68ch]">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-primary">06 / {{ __('curriculum.section_06') }}</p>
                    <p class="text-sm font-medium text-text">{{ $exercisePrompt }}</p>
                </section>
            @endif

            {{-- 07 Short Quiz --}}
            <section class="rounded-xl border border-border bg-surface p-5 space-y-4 max-w-[68ch]">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">07 / {{ __('curriculum.section_07') }}</p>
                <livewire:curriculum.quiz-panel :lesson-id="$lesson->id" />
            </section>

            {{-- Official Documentation Sources --}}
            @if (! empty($lesson->sources_json))
                <section class="rounded-xl border border-border bg-surface p-4 space-y-2 max-w-[68ch]">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-text-muted">{{ __('curriculum.sources_heading') }}</p>
                    <ul class="space-y-1 text-xs">
                        @foreach ($lesson->sources_json as $source)
                            <li>
                                <a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer" class="text-secondary hover:underline">
                                    {{ $source['label'] }} &nearr;
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </article>

        {{-- Right Pane: Schema Preview + SQL Playground Mount (Wired Live in Phase 6) --}}
        <section class="lg:col-span-7 lg:sticky lg:top-16 space-y-4 {{ in_array($mobileTab, ['playground', 'schema'], true) ? 'block' : 'hidden lg:block' }}">
            <div class="rounded-xl border border-border bg-surface p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs font-semibold text-text">query.sql</span>
                    <span class="rounded-full bg-surface-elevated px-2.5 py-0.5 font-mono text-[11px] text-secondary">PostgreSQL (PGlite)</span>
                </div>

                <div class="rounded-lg border border-dashed border-border bg-surface-elevated p-6 text-center space-y-2">
                    <p class="font-display text-sm font-bold text-text">{{ __('curriculum.playground_placeholder_title') }}</p>
                    <p class="text-xs text-text-muted max-w-md mx-auto">{{ __('curriculum.playground_placeholder_body') }}</p>
                </div>

                @if (! empty($schemaTables))
                    <div class="space-y-2">
                        <p class="font-mono text-xs uppercase tracking-widest text-text-muted">{{ __('curriculum.tab_schema') }}</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($schemaTables as $table)
                                <div class="rounded-lg border border-border bg-bg p-3 space-y-1.5">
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
                @endif
            </div>
        </section>
    </div>
</div>
