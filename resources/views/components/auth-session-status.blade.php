@props([
    'status',
])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-md border-l-4 border-success bg-surface px-3.5 py-2.5 text-center text-sm font-medium text-success']) }} role="status">
        {{ $status }}
    </div>
@endif
