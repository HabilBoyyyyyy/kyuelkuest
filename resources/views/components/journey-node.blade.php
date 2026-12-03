@props([
    'state' => 'available', // completed | active | available | locked
    'href' => '#',
    'slug' => '',
    'stepCode' => '1.1',
    'title' => '',
    'moduleTitle' => '',
    'xp' => 50,
    'exercisesCount' => 0,
    'exercisesSolved' => 0,
    'quizCount' => 0,
    'quizPassed' => false,
    'isInProgress' => false,
    'isFallback' => false,
    'iconKey' => 'terminal',
    'progressPercent' => 0,
    'lane' => 'left', // left | right
    'stagger' => 0,
])

@php
    $fillColor = match (true) {
        $state === 'completed' => 'var(--color-success)',
        $state === 'active' => 'var(--color-primary)',
        $state === 'locked' => 'var(--color-surface-elevated)',
        $isInProgress => 'var(--color-secondary)',
        default => 'var(--color-bg)',
    };

    $lipColor = match (true) {
        $state === 'completed' => 'color-mix(in srgb, var(--color-success) 58%, #000000)',
        $state === 'active' => 'color-mix(in srgb, var(--color-primary) 58%, #000000)',
        $state === 'locked' => 'var(--color-border)',
        $isInProgress => 'color-mix(in srgb, var(--color-secondary) 58%, #000000)',
        default => 'var(--color-border)',
    };

    $strokeColor = match (true) {
        $state === 'completed' => 'color-mix(in srgb, var(--color-success) 75%, #000000)',
        $state === 'active' => 'color-mix(in srgb, var(--color-primary) 75%, #000000)',
        $isInProgress => 'color-mix(in srgb, var(--color-secondary) 75%, #000000)',
        default => 'var(--color-border)',
    };

    $innerFacetStroke = match (true) {
        $state === 'completed', $state === 'active', $isInProgress => 'color-mix(in srgb, #ffffff 22%, transparent)',
        default => 'color-mix(in srgb, var(--color-border) 70%, transparent)',
    };

    $iconColor = match (true) {
        $state === 'completed', $state === 'active' => 'var(--color-on-primary)',
        $isInProgress => 'var(--color-on-secondary)',
        default => 'var(--color-text-muted)',
    };

    $stepBadgeClass = match (true) {
        $state === 'completed' => 'border-success/50 bg-bg text-success',
        $state === 'active' => 'border-primary/60 bg-bg text-primary',
        $isInProgress => 'border-secondary/60 bg-bg text-secondary',
        default => 'border-border bg-bg text-text-muted group-hover:border-secondary group-hover:text-secondary',
    };

    $stateLabel = match (true) {
        $state === 'completed' => __('curriculum.completed'),
        $state === 'active' => __('curriculum.active'),
        $state === 'locked' => __('curriculum.locked'),
        $isInProgress => __('curriculum.in_progress'),
        default => __('curriculum.available'),
    };

    $statePillClass = match (true) {
        $state === 'completed' => 'bg-success/15 text-success',
        $state === 'active' => 'bg-primary/15 text-primary',
        $isInProgress => 'bg-secondary/15 text-secondary',
        default => 'bg-surface-elevated text-text-muted',
    };

    // Inside w-[272px] winding track: left hex sits at x=18..102 (center 60), right hex sits at x=170..254 (center 212)
    $laneMargin = $lane === 'right' ? 'ml-[170px]' : 'ml-[18px]';
    $popupPlacement = $lane === 'right'
        ? 'bottom-full pb-3 left-1/2 -translate-x-1/2 sm:bottom-auto sm:left-auto sm:translate-x-0 sm:right-full sm:pr-3.5 sm:top-1/2 sm:-translate-y-1/2'
        : 'bottom-full pb-3 left-1/2 -translate-x-1/2 sm:bottom-auto sm:translate-x-0 sm:left-full sm:pl-3.5 sm:top-1/2 sm:-translate-y-1/2';

    $tipId = 'hex-tip-'.($slug !== '' ? $slug : 'step-'.$stagger);
    $practiceDone = $exercisesCount > 0 && $exercisesSolved >= $exercisesCount;
    $hasPartialRing = $progressPercent > 0 && $progressPercent < 100 && $state !== 'completed';
@endphp

<div
    x-data="{ open: false }"
    x-on:mouseenter="open = true; @if($slug !== '') selectLesson('{{ $slug }}') @endif"
    x-on:mouseleave="open = false"
    x-on:focusin="open = true; @if($slug !== '') selectLesson('{{ $slug }}') @endif"
    x-on:focusout="if (!$el.contains($event.relatedTarget)) open = false"
    x-on:keydown.escape="open = false"
    style="--stagger: {{ (int) $stagger }}"
    class="animate-stagger relative inline-block {{ $laneMargin }}"
>
    <a href="{{ $href }}"
       aria-label="{{ $stepCode }} {{ $title }}"
       aria-describedby="{{ $tipId }}"
       class="journey-hex-link group relative inline-flex flex-col items-center rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-bg">
        @if ($state === 'active')
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 z-20 rounded-full bg-primary px-2.5 py-0.5 font-mono text-xs leading-none font-bold tracking-wider text-on-primary shadow-sm whitespace-nowrap">
                {{ __('curriculum.start_pill') }}
            </span>
        @endif

        <div class="journey-hex relative h-[92px] w-[84px]">
            <svg class="h-[92px] w-[84px] overflow-visible" viewBox="0 0 84 92" fill="none" aria-hidden="true">
                {{-- Soft ground shadow --}}
                <polygon points="42,16 78,34 78,70 42,88 6,70 6,34"
                         fill="color-mix(in srgb, #000000 12%, transparent)" />

                {{-- Calm focal outer frame for the active lesson --}}
                @if ($state === 'active')
                    <polygon points="42,0 82,20 82,60 42,80 2,60 2,20"
                             stroke="var(--color-primary)"
                             stroke-width="2"
                             class="journey-hex-halo" />
                @endif

                {{-- Deep 3D tactile bottom lip --}}
                <polygon points="42,10 78,28 78,64 42,82 6,64 6,28" fill="{{ $lipColor }}" />

                {{-- Top hexagon face --}}
                <polygon points="42,4 78,22 78,58 42,76 6,58 6,22"
                         fill="{{ $fillColor }}"
                         stroke="{{ $strokeColor }}"
                         stroke-width="1.5"
                         class="transition-[stroke] duration-150 {{ $state === 'available' ? 'group-hover:stroke-[var(--color-secondary)]' : '' }}" />

                {{-- Recessed inner facet ring --}}
                <polygon points="42,11 71,25.5 71,54.5 42,69 13,54.5 13,25.5"
                         stroke="{{ $innerFacetStroke }}"
                         stroke-width="1.25" />

                {{-- Top beveled light edge --}}
                <polyline points="11,24.5 42,9 73,24.5"
                          stroke="color-mix(in srgb, #ffffff 30%, transparent)"
                          stroke-width="1.25"
                          stroke-linecap="round"
                          stroke-linejoin="round" />

                {{-- Partial progress perimeter arc --}}
                @if ($hasPartialRing)
                    <polygon points="42,4 78,22 78,58 42,76 6,58 6,22"
                             pathLength="100"
                             stroke="var(--color-secondary)"
                             stroke-width="3"
                             stroke-linecap="round"
                             stroke-dasharray="100"
                             stroke-dashoffset="{{ 100 - $progressPercent }}" />
                @endif
            </svg>

            {{-- Center Icon --}}
            <div class="pointer-events-none absolute inset-0 flex items-center justify-center pb-3" style="color: {{ $iconColor }}">
                @if ($state === 'completed')
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                @elseif ($state === 'active')
                    <svg class="h-6 w-6 translate-x-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                @elseif ($state === 'locked')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                @else
                    @switch($iconKey)
                        @case('table')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="9" x2="9" y2="21"/></svg>
                            @break
                        @case('key')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>
                            @break
                        @case('filter')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                            @break
                        @case('sliders')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="2" y1="14" x2="6" y2="14"/><line x1="10" y1="8" x2="14" y2="8"/><line x1="18" y1="16" x2="22" y2="16"/></svg>
                            @break
                        @case('layers')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            @break
                        @case('git-merge')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M6 21V9a9 9 0 0 0 9 9"/></svg>
                            @break
                        @case('braces')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M8 3H7a2 2 0 0 0-2 2v5a2 2 0 0 1-2 2 2 2 0 0 1 2 2v5c0 1.1.9 2 2 2h1"/><path d="M16 21h1a2 2 0 0 0 2-2v-5c0-1.1.9-2 2-2a2 2 0 0 1-2-2V5a2 2 0 0 0-2-2h-1"/></svg>
                            @break
                        @case('activity')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                            @break
                        @case('bar-chart')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                            @break
                        @default
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>
                    @endswitch
                @endif
            </div>

            {{-- Compact Step Index Chip tucked at bottom rim --}}
            <span class="pointer-events-none absolute -bottom-1.5 left-1/2 -translate-x-1/2 rounded-md border px-1.5 py-0.5 font-mono text-xs leading-none font-bold tabular-nums shadow-xs transition-colors duration-150 {{ $stepBadgeClass }}">
                {{ $stepCode }}
            </span>
        </div>
    </a>

    {{-- Accessible Hover & Focus Pop-up Card with Directional Caret --}}
    <div
        id="{{ $tipId }}"
        role="tooltip"
        x-show="open"
        x-cloak
        class="journey-popup absolute z-30 {{ $popupPlacement }}"
    >
        <div class="relative w-64 rounded-2xl border border-border bg-bg p-3.5 shadow-xl text-left space-y-2">
            {{-- Directional Caret Pointer --}}
            @if ($lane === 'right')
                <span class="hidden sm:block absolute top-1/2 -right-1.5 -translate-y-1/2 h-3 w-3 rotate-45 border-t border-r border-border bg-bg" aria-hidden="true"></span>
            @else
                <span class="hidden sm:block absolute top-1/2 -left-1.5 -translate-y-1/2 h-3 w-3 rotate-45 border-b border-l border-border bg-bg" aria-hidden="true"></span>
            @endif
            <span class="sm:hidden absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-3 w-3 rotate-45 border-b border-r border-border bg-bg" aria-hidden="true"></span>

            @if ($moduleTitle !== '')
                <p class="text-xs text-text-muted truncate">{{ $moduleTitle }}</p>
            @endif

            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5 min-w-0">
                    <span class="font-mono text-xs font-bold text-secondary tabular-nums">{{ $stepCode }}</span>
                    <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $statePillClass }}">{{ $stateLabel }}</span>
                    @if ($isFallback)
                        <span class="rounded border border-border bg-surface-elevated px-1.5 py-0.5 font-mono text-xs font-semibold text-warning">{{ __('curriculum.en_fallback_badge') }}</span>
                    @endif
                </div>
                <span class="rounded bg-xp/15 px-1.5 py-0.5 font-mono text-xs font-bold text-xp tabular-nums shrink-0">+{{ $xp }} XP</span>
            </div>

            <p class="font-display text-sm font-extrabold text-text leading-snug">{{ $title }}</p>

            <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-border text-xs font-mono text-text-muted tabular-nums">
                <div class="flex items-center gap-2.5">
                    @if ($exercisesCount > 0)
                        <span class="{{ $practiceDone ? 'text-success font-semibold' : '' }}">
                            {{ __('curriculum.practice_label') }} {{ $exercisesSolved }}/{{ $exercisesCount }}
                        </span>
                    @endif
                    @if ($quizCount > 0)
                        <span class="{{ $quizPassed ? 'text-success font-semibold' : '' }}">
                            {{ __('curriculum.quiz_label') }}@if($quizPassed) &#10003;@endif
                        </span>
                    @endif
                </div>
                <span class="font-sans font-bold text-primary shrink-0">
                    {{ __('curriculum.open_lesson') }} &rarr;
                </span>
            </div>
        </div>
    </div>
</div>
