@props([
    'hover' => false,
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'glass-card '.($hover ? 'glass-card-hover ' : '').$padding]) }}>
    {{ $slot }}
</div>
