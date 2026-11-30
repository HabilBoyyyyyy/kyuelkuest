@props([
    'testId' => null,
])

<button
    type="submit"
    @if ($testId) data-test="{{ $testId }}" @endif
    {{ $attributes->merge([
        'class' => 'inline-flex h-12 w-full cursor-pointer items-center justify-center rounded-md bg-primary px-5 text-[15px] font-semibold text-on-primary shadow-[0_3px_0_var(--color-primary-hover)] transition-[background-color,transform,box-shadow] duration-100 hover:bg-primary-hover active:translate-y-[3px] active:shadow-none disabled:cursor-not-allowed disabled:opacity-55',
    ]) }}
>
    {{ $slot }}
</button>
