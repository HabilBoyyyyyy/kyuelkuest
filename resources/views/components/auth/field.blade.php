@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'autocomplete' => null,
    'required' => false,
    'autofocus' => false,
    'viewable' => false,
    'hint' => null,
    'id' => null,
])

@php
    $inputId = $id ?? 'auth-' . str_replace(['.', '[', ']'], '-', $name);
    $resolvedValue = $value ?? old($name);
    $hasError = $errors->has($name);
    $isPasswordToggle = $viewable && $type === 'password';
    $baseInputClass = 'h-12 w-full rounded-md border bg-bg px-4 text-[15px] text-text placeholder:text-text-muted/70 transition-colors duration-100 hover:border-text-muted focus:border-primary ' . ($hasError ? 'border-danger' : 'border-border') . ($isPasswordToggle ? ' pr-11' : '');
@endphp

<div class="space-y-1.5 text-left">
    <div class="flex items-baseline justify-between gap-3">
        <label for="{{ $inputId }}" class="text-sm font-medium text-text">
            {{ $label }}
        </label>
        @isset($labelAction)
            {{ $labelAction }}
        @endisset
    </div>

    @if ($isPasswordToggle)
        <div class="relative" x-data="{ show: false }">
            <input
                id="{{ $inputId }}"
                name="{{ $name }}"
                x-bind:type="show ? 'text' : 'password'"
                @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
                @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                @if ($required) required @endif
                @if ($autofocus) autofocus @endif
                @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif
                {{ $attributes->merge(['class' => $baseInputClass]) }}
            />

            <button
                type="button"
                x-on:click="show = !show"
                x-bind:aria-label="show ? @js(__('auth.hide_password')) : @js(__('auth.show_password'))"
                class="absolute inset-y-0 right-0 flex w-10 items-center justify-center rounded-r-md text-text-muted transition-colors duration-100 hover:text-text cursor-pointer"
            >
                <svg x-show="!show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <svg x-show="show" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.4 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                    <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.6 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                    <line x1="2" y1="2" x2="22" y2="22" />
                </svg>
            </button>
        </div>
    @else
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if (! is_null($resolvedValue) && $type !== 'password') value="{{ $resolvedValue }}" @endif
            @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($required) required @endif
            @if ($autofocus) autofocus @endif
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif
            {{ $attributes->merge(['class' => $baseInputClass]) }}
        />
    @endif

    @error($name)
        <p id="{{ $inputId }}-error" class="text-xs font-medium text-danger" role="alert">
            {{ $message }}
        </p>
    @else
        @if ($hint)
            <p id="{{ $inputId }}-hint" class="text-xs text-text-muted">
                {{ $hint }}
            </p>
        @endif
    @enderror
</div>
