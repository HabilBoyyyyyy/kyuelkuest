@props([
    'title',
    'description' => null,
])

<div {{ $attributes->class('flex flex-col gap-2') }}>
    <h1 class="font-display text-2xl font-semibold leading-snug text-balance text-text">
        {{ $title }}
    </h1>

    @if ($description)
        <p class="text-base leading-relaxed text-pretty text-text-muted">
            {{ $description }}
        </p>
    @endif
</div>
