@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-xl transition-all duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-500 disabled:opacity-50 disabled:pointer-events-none cursor-pointer';
    $sizes = [
        'sm' => 'px-3.5 py-2 text-xs',
        'md' => 'px-4 py-2.5 text-sm',
        'lg' => 'px-6 py-3.5 text-base',
    ];
    $variants = [
        'primary' => 'tareeqak-gradient-bg text-white shadow-md shadow-violet-600/20 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-violet-600/30',
        'secondary' => 'border border-slate-300 bg-white/80 text-slate-800 hover:bg-slate-100 dark:border-white/15 dark:bg-white/[0.06] dark:text-slate-100 dark:hover:bg-white/10',
        'ghost' => 'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-500 shadow-sm shadow-rose-600/20',
        'success' => 'bg-emerald-600 text-white hover:bg-emerald-500 shadow-sm shadow-emerald-600/20',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
