<div
    x-data="{
        step: 0,
        total: {{ count($questions) }}
    }"
    class="space-y-5"
>
    @if (! $submitted && count($questions) > 0)
        {{-- Interactive Step Progress Header --}}
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-border bg-surface px-3.5 py-2.5">
            <span class="font-mono text-xs font-semibold text-text-muted tabular-nums"
                  x-text="@js(__('curriculum.quiz_question_of', ['current' => '__C__', 'total' => count($questions)])).replace('__C__', step + 1)"></span>

            <div class="flex items-center gap-1.5">
                @foreach ($questions as $qIdx => $qItem)
                    @php $hasPicked = isset($selectedAnswers[$qItem['id']]); @endphp
                    <button type="button"
                            x-on:click="step = {{ $qIdx }}"
                            aria-label="Q{{ $qIdx + 1 }}"
                            :aria-current="step === {{ $qIdx }} ? 'step' : 'false'"
                            :class="step === {{ $qIdx }} ? 'bg-primary text-on-primary border-primary' : ({{ $hasPicked ? 'true' : 'false' }} ? 'bg-secondary/15 text-secondary border-secondary/40' : 'bg-bg text-text-muted border-border')"
                            class="h-6 min-w-[24px] rounded-md border px-1.5 font-mono text-xs font-bold tabular-nums transition-colors cursor-pointer">
                        {{ $qIdx + 1 }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @foreach ($questions as $qIndex => $q)
        <fieldset
            x-show="{{ $submitted ? 'true' : 'step === ' . $qIndex }}"
            class="rounded-2xl border border-border bg-surface p-4 sm:p-5 space-y-3"
        >
            <legend class="px-1.5 text-sm font-extrabold text-text leading-snug">
                <span class="font-mono text-xs text-secondary mr-1.5 tabular-nums">Q{{ $qIndex + 1 }}.</span>
                {{ $q['question'] }}
            </legend>

            <div class="space-y-2">
                @foreach ($q['options'] as $optIndex => $optionLabel)
                    @php
                        $isPicked = isset($selectedAnswers[$q['id']]) && (int) $selectedAnswers[$q['id']] === $optIndex;
                        $isCorrect = $optIndex === $q['correct_index'];
                        $ringClass = 'border-border bg-bg hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary/[0.06]';
                        if ($submitted) {
                            if ($isCorrect) {
                                $ringClass = 'border-success bg-success/[0.08]';
                            } elseif ($isPicked) {
                                $ringClass = 'border-danger bg-danger/[0.08]';
                            } else {
                                $ringClass = 'border-border bg-bg opacity-75';
                            }
                        }
                        $letter = chr(65 + $optIndex);
                    @endphp
                    <label class="group flex min-h-[48px] items-center justify-between gap-3 rounded-xl border px-3.5 py-2.5 text-sm cursor-pointer active:scale-[0.99] transition-[transform,border-color,background-color] duration-150 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary has-[:focus-visible]:ring-offset-2 has-[:focus-visible]:ring-offset-bg has-[:focus-visible]:border-primary {{ $ringClass }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <input
                                type="radio"
                                name="quiz_{{ $q['id'] }}"
                                value="{{ $optIndex }}"
                                wire:model.live="selectedAnswers.{{ $q['id'] }}"
                                @disabled($submitted)
                                class="sr-only"
                            >
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md border border-border bg-surface font-mono text-xs font-bold text-text-muted group-has-[:checked]:border-primary group-has-[:checked]:bg-primary group-has-[:checked]:text-on-primary group-has-[:checked]:scale-105 transition-[transform,colors] duration-150">
                                {{ $letter }}
                            </span>
                            <span class="text-text font-medium leading-snug">{{ $optionLabel }}</span>
                        </span>

                        @if ($submitted && $isCorrect)
                            <svg class="h-4 w-4 shrink-0 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        @elseif ($submitted && $isPicked && ! $isCorrect)
                            <svg class="h-4 w-4 shrink-0 text-danger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        @endif
                    </label>
                @endforeach
            </div>

            @if ($submitted)
                <p class="text-xs text-text-muted border-t border-border pt-2.5 leading-relaxed">
                    {{ $q['explanation'] }}
                </p>
            @endif
        </fieldset>
    @endforeach

    <div class="flex flex-wrap items-center justify-between gap-3" aria-live="polite">
        @if (! $submitted)
            @php $allAnswered = count($selectedAnswers) >= count($questions) && count($questions) > 0; @endphp

            <div class="flex items-center gap-2">
                <button type="button"
                        x-show="step > 0"
                        x-on:click="step--"
                        class="min-h-[40px] rounded-xl border border-border bg-bg px-3.5 py-2 text-xs font-semibold text-text hover:border-primary transition-colors cursor-pointer">
                    &larr; {{ __('curriculum.quiz_prev_q') }}
                </button>

                <button type="button"
                        x-show="step < total - 1"
                        x-on:click="step++"
                        class="min-h-[40px] rounded-xl border border-border bg-surface px-3.5 py-2 text-xs font-semibold text-text hover:border-secondary hover:text-secondary transition-colors cursor-pointer">
                    {{ __('curriculum.quiz_next_q') }} &rarr;
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (! $allAnswered)
                    <span class="text-xs text-text-muted">{{ __('curriculum.quiz_answer_all_hint') }}</span>
                @endif

                <button type="button"
                        wire:click="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex min-h-[42px] items-center gap-2 rounded-xl bg-primary px-5 py-2 text-sm font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] hover:bg-primary-hover active:translate-y-0.5 disabled:opacity-60 transition-[transform,background-color] duration-150 cursor-pointer">
                    <span wire:loading.remove wire:target="submit">{{ __('curriculum.quiz_submit') }}</span>
                    <span wire:loading wire:target="submit">{{ __('curriculum.quiz_checking') }}</span>
                </button>
            </div>
        @else
            <div class="w-full rounded-2xl border border-border border-l-4 p-4 sm:p-5 bg-surface flex flex-wrap items-center justify-between gap-3.5 {{ $passed ? 'border-l-success celebrate' : 'border-l-danger' }}"
                 @if($passed) x-init="$dispatch('quiz-passed')" @endif>
                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $passed ? 'bg-success/15 text-success' : 'bg-danger/15 text-danger' }}" aria-hidden="true">
                        @if ($passed)
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline class="pg-check-draw" points="20 6 9 17 4 12"/></svg>
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        @endif
                    </span>

                    <div class="space-y-1.5 min-w-0 flex-1">
                        <p class="font-display text-base font-extrabold {{ $passed ? 'text-success' : 'text-danger' }}">
                            {{ $passed ? __('curriculum.quiz_passed', ['score' => $scorePercent]) : __('curriculum.quiz_failed', ['score' => $scorePercent]) }}
                        </p>

                        @if ($xpAwarded > 0)
                            <p class="font-mono text-xs font-bold text-xp tabular-nums">
                                {{ __('curriculum.quiz_xp_awarded', ['xp' => $xpAwarded]) }}
                            </p>
                        @endif

                        @guest
                            <p class="text-xs text-text-muted">{{ __('curriculum.quiz_guest_note') }}</p>
                        @endguest
                    </div>
                </div>

                @if ($passed && $nextLessonSlug)
                    <a href="{{ route('lessons.show', $nextLessonSlug) }}"
                       class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-primary px-4 py-2 text-xs font-semibold text-on-primary shadow-[0_2px_0_var(--color-primary-hover)] hover:bg-primary-hover transition-colors">
                        <span>{{ __('curriculum.next_lesson') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @elseif (! $passed)
                    <button type="button"
                            wire:click="retry"
                            x-on:click="step = 0"
                            class="min-h-[40px] rounded-xl border border-border bg-bg px-4 py-2 text-xs font-semibold text-text hover:border-primary transition-colors duration-150 cursor-pointer">
                        {{ __('curriculum.quiz_retry') }}
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
