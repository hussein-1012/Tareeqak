@props([
    'user',
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'h-8 w-8 text-xs',
        'md' => 'h-9 w-9 text-xs',
        'lg' => 'h-14 w-14 text-base',
        'xl' => 'h-20 w-20 text-xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $avatarUrl = $user?->avatarUrl();
@endphp

@if($avatarUrl)
    <img
        src="{{ $avatarUrl }}"
        alt="{{ $user->name }}"
        loading="lazy"
        width="80"
        height="80"
        {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-cover ring-2 ring-violet-500/30"]) }}
    >
@else
    <span {{ $attributes->merge(['class' => "{$sizeClass} inline-flex shrink-0 items-center justify-center rounded-full tareeqak-gradient-bg font-bold text-white ring-2 ring-violet-500/20"]) }}>
        {{ $user?->initials() ?? 'U' }}
    </span>
@endif
