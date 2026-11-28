<div class="space-y-5">
    @foreach ($questions as $qIndex => $q)
        <div class="rounded-lg border border-border bg-surface p-4 space-y-3">
            <p class="text-sm font-semibold text-text">
                <span class="font-mono text-xs text-text-muted mr-1.5">Q{{ $qIndex + 1 }}.</span>
                {{ $q['question'] }}
            </p>

            <div class="space-y-2">
                @foreach ($q['options'] as $optIndex => $optionLabel)
                    @php
                        $isPicked = isset($selectedAnswers[$q['id']]) && (int) $selectedAnswers[$q['id']] === $optIndex;
                        $isCorrect = $optIndex === $q['correct_index'];
                        $ringClass = 'border-border bg-bg hover:border-primary';
                        if ($submitted) {
                            if ($isCorrect) {
                                $ringClass = 'border-success bg-surface-elevated';
                            } elseif ($isPicked) {
                                $ringClass = 'border-danger bg-surface-elevated';
                            }
                        }
                    @endphp
                    <label class="flex items-center gap-3 rounded-md border px-3.5 py-2.5 text-sm cursor-pointer transition {{ $ringClass }}">
                        <input
                            type="radio"
                            name="quiz_{{ $q['id'] }}"
                            value="{{ $optIndex }}"
                            wire:model="selectedAnswers.{{ $q['id'] }}"
                            @disabled($submitted)
                            class="accent-primary"
                        >
                        <span class="text-text">{{ $optionLabel }}</span>
                    </label>
                @endforeach
            </div>

            @if ($submitted)
                <p class="text-xs text-text-muted border-t border-border pt-2">
                    {{ $q['explanation'] }}
                </p>
            @endif
        </div>
    @endforeach

    <div class="flex flex-wrap items-center gap-3">
        @if (! $submitted)
            <button type="button" wire:click="submit"
                    class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-hover cursor-pointer">
                {{ __('curriculum.quiz_submit') }}
            </button>
        @else
            <div class="w-full rounded-lg border-l-4 p-4 space-y-1 {{ $passed ? 'border-success bg-surface' : 'border-danger bg-surface' }}">
                <p class="text-sm font-bold {{ $passed ? 'text-success' : 'text-danger' }}">
                    {{ $passed ? __('curriculum.quiz_passed', ['score' => $scorePercent]) : __('curriculum.quiz_failed', ['score' => $scorePercent]) }}
                </p>

                @if ($xpAwarded > 0)
                    <p class="font-mono text-xs font-semibold text-xp">
                        {{ __('curriculum.quiz_xp_awarded', ['xp' => $xpAwarded]) }}
                    </p>
                @endif

                @guest
                    <p class="text-xs text-text-muted">{{ __('curriculum.quiz_guest_note') }}</p>
                @endguest
            </div>

            @if (! $passed)
                <button type="button" wire:click="retry"
                        class="rounded-lg border border-border bg-surface-elevated px-4 py-2 text-xs font-semibold text-text hover:border-primary cursor-pointer">
                    {{ __('curriculum.quiz_retry') }}
                </button>
            @endif
        @endif
    </div>
</div>
