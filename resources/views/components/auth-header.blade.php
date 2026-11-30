@props([
    'title',
    'description' => null,
])

<div class="flex w-full flex-col items-center gap-2 text-center">
    <h1 class="auth-rise font-heading text-2xl font-semibold leading-tight tracking-tight text-text sm:text-3xl" style="--i: 0">
        {{ $title }}
    </h1>
    @if (filled($description))
        <p class="auth-rise max-w-[40ch] text-sm leading-relaxed text-text-muted sm:text-[15px]" style="--i: 1">
            {{ $description }}
        </p>
    @endif
</div>
