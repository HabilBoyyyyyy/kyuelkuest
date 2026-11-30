@props([
    'title' => null,
    'stage' => 'login',
])

<x-layouts::auth.split :title="$title" :stage="$stage">
    {{ $slot }}
</x-layouts::auth.split>
